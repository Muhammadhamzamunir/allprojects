import React, { useMemo } from 'react';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import { useGetAdminBookingSummaryQuery } from '../../../store/api/admin/bookingApi';
import {
  NameCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  SimpleBadge,
  ActionMenu,
  ProfessionalStackCell,
} from '../../../modules/molecules/tableCells';
import { useNavigate } from 'react-router-dom';
import { NumberCell } from '../../../modules/molecules/tableCells';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import Loader from '../../../modules/atoms/loader';
import { useDeleteAdminProfessionalMutation } from '../../../store/api/admin/professionalApi';
import { useState } from 'react';
const COLUMN_TEMPLATE = 'minmax(240px,1.3fr) minmax(220px,1fr)  minmax(150px,0.7fr)  60px';

const CLIENT_FILTERS = [
  {
    id: 'personaStatus',
    label: 'KYC Status',
    options: [
      { value: 'approved', label: 'Approved' },
      { value: 'pending', label: 'Pending' },
      { value: 'suspended', label: 'Suspended' },
    ],
  },
];
export const BookingsTable = ({ activeTab }) => {
  const [confirmationModal, setConfirmationModal] = useState(null);
  const [deleteReason, setDeleteReason] = useState('');
  const [hasAttemptedSubmit, setHasAttemptedSubmit] = useState(false);
  const [reasonError, setReasonError] = useState(false);
  const navigate = useNavigate();
  const [suspendAccount, { isLoading: isDeleting }] = useDeleteAdminProfessionalMutation();
  const query = useTableQuery({ filtersConfig: CLIENT_FILTERS, range: activeTab });
  const { data: bookingSummary, isLoading: isFetching } = useGetAdminBookingSummaryQuery({
    ...query,
    range: activeTab,
  });
  const bookings = useMemo(
    () => bookingSummary?.data?.bookingsSummary || [],
    [bookingSummary?.data?.bookingsSummary]
  );
  const pagination = useMemo(
    () => bookingSummary?.data?.pagination,
    [bookingSummary?.data?.pagination]
  );

  const CLIENT_COLUMNS = [
    {
      id: 'client',
      label: 'Client',
      key: 'name',
      render: row => (
        <NameCell
          name={row?.name}
          email={row?.email}
          avatar={row?.profilePicture}
          isClient={true}
        />
      ),
    },
    {
      id: 'location',
      label: 'Location',
      key: 'location',
      render: row => <LocationCell label={row?.homeAddress?.address} />,
    },
    {
      id: 'booking',
      label: 'Bookings',
      key: 'bookings',
      render: row => <NumberCell number={row?.bookingsCount || 0} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              id: 'delete',
              label: 'Delete Account',
              tone: 'danger',
              onClick: () => setConfirmationModal(true),
            },
            {
              id: 'view',
              label: 'View Bookings',
              onClick: () =>
                navigate(
                  `/admin/booking-overview/client/${row?.clientProfileId}/bookings?range=${activeTab}`
                ),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];
  const handleRowClick = row => {
    navigate(`/admin/booking-overview/client/${row.clientProfileId}/bookings?range=${activeTab}`);
  };
  const handleDeleteClient = () => {
    suspendAccount({ uid: clientId, reason: deleteReason })
      .unwrap()
      .then(() => {
        setConfirmationModal(false);
      })
      .catch(() => {
        toast.error('Failed to delete client');
      });
  };
  return (
    <>
      <Table
        title={`Total ${activeTab.charAt(0).toUpperCase() + activeTab.slice(1)} Bookings`}
        columns={CLIENT_COLUMNS}
        data={bookings}
        columnTemplate={COLUMN_TEMPLATE}
        filtersConfig={CLIENT_FILTERS}
        pagination={pagination}
        isLoading={isFetching}
        onRowClick={handleRowClick}
      />
      <Modal
        open={confirmationModal}
        onClose={() => setConfirmationModal(false)}
        title="Delete Client"
        description="Are you sure you want to delete this client?"
      >
        <div className="space-y-4">
          <div>
            <label
              htmlFor="suspend-reason"
              className="block text-sm font-medium text-[#0a2e2e] mb-1.5"
            >
              Reason for Deletion <span className="text-red-500">*</span>
            </label>
            <textarea
              id="delete-reason"
              placeholder="Enter the reason for deleting this client..."
              rows={4}
              className="w-full px-4 py-3 border border-[#A3B8B8] rounded-[6px] text-sm text-[#1C1C1C] placeholder:text-[#A4A4A4] focus:outline-none focus:ring-2 focus:ring-[#0A2E2E] focus:border-transparent resize-none font-outfit"
            />
            {hasAttemptedSubmit && reasonError && (
              <p className="text-sm text-red-500 mt-1">Reason is required</p>
            )}
          </div>
          <div className="flex gap-3 justify-end pt-2">
            <Button
              variant="primary"
              size="sm"
              onClick={() => setConfirmationModal(false)}
              style={{
                backgroundColor: 'transparent',
                color: '#0A2E2E',
                border: '1px solid #0A2E2E',
              }}
              className="rounded-[12px]!"
            >
              Cancel
            </Button>
            <Button
              variant="secondary"
              size="sm"
              onClick={handleDeleteClient}
              disabled={isDeleting}
              className="rounded-[12px]! min-w-[200px]"
            >
              {isDeleting ? <Loader size={20} color="#ffffff" /> : 'Delete Client'}
            </Button>
          </div>
        </div>
      </Modal>
    </>
  );
};
