import React, { useMemo, useState } from 'react';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import {
  NameCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  KycBadge,
  ActionMenu,
} from '../../../modules/molecules/tableCells';
import {
  useGetAdminProfessionalsQuery,
  useDeleteAdminProfessionalMutation,
} from '../../../store/api/admin/professionalApi';
import { useNavigate } from 'react-router-dom';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import Loader from '../../../modules/atoms/loader';
const COLUMN_TEMPLATE =
  'minmax(220px,0.3fr) minmax(220px,0.7fr) minmax(150px,0.4fr) minmax(170px,0.1fr) minmax(140px,0.2fr) 60px';

const PROFESSIONAL_FILTERS = [
  {
    id: 'personaStatus',
    label: 'KYC Status',
    options: [
      { value: 'approved', label: 'Approved' },
      { value: 'pending', label: 'Pending' },
      { value: 'suspended', label: 'Suspended' },
    ],
  },
  {
    id: 'speciality',
    label: 'Category',
    options: [
      { value: 'Spa', label: 'Spa' },
      { value: 'Hair', label: 'Hair' },
      { value: 'Grooming', label: 'Grooming' },
      { value: 'Men Grooming', label: 'Men Grooming' },
      { value: 'Massage', label: 'Massage' },
      { value: 'Nails', label: 'Nails' },
    ],
  },
];

export const ProfessionalTable = () => {
  const navigate = useNavigate();
  const query = useTableQuery(PROFESSIONAL_FILTERS);
  const [deleteProfessional, { isLoading: isDeleting }] = useDeleteAdminProfessionalMutation();
  const { data, isFetching } = useGetAdminProfessionalsQuery(query);
  const professionals = useMemo(() => data?.data?.professionals || [], [data?.data?.professionals]);
  const pagination = useMemo(() => data?.data?.pagination, [data?.data?.pagination]);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [selectedProfessional, setSelectedProfessional] = useState(null);
  const [suspendReason, setSuspendReason] = useState('');
  const [hasAttemptedSubmit, setHasAttemptedSubmit] = useState(false);
  const PROFESSIONAL_COLUMNS = [
    {
      id: 'name',
      label: 'Name',
      key: 'name',
      render: row => (
        <NameCell
          name={row.name}
          email={row.email}
          subtitle={row.phone}
          avatar={row.profile?.profilePicture}
        />
      ),
    },
    {
      id: 'main_service',
      label: 'Main Services',
      key: 'Main Service',
      render: row => (
        <CategoryCell
          for="table"
          categories={(row.speciality || []).map(category => category.name || category)}
        />
      ),
    },
    {
      id: 'location',
      label: 'Location',
      key: 'location',
      render: row => <LocationCell label={row.profile?.location?.address || null} />,
    },
    {
      id: 'subscription',
      label: 'Subscription Status',
      key: 'subscription',
      render: row => {
        return <SubscriptionBadge label={row?.subscription?.status || 'incomplete'} />;
      },
    },
    {
      id: 'kyc',
      label: 'KYC Status',
      key: 'kycStatus',
      render: row => <KycBadge label={row.kycVerified ? 'Approved' : 'Pending'} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <div onClick={e => e.stopPropagation()}>
          <ActionMenu
            actions={[
              {
                id: 'suspend',
                label: 'Suspend Account',
                tone: 'danger',
                onClick: () => {
                  setSelectedProfessional(row);
                  setIsModalOpen(true);
                },
              },
              {
                id: 'view',
                label: 'View Profile',
                onClick: () => navigate(`/admin/user-management/professional/${row._id || row.id}`),
              },
            ]}
          />
        </div>
      ),
      className: 'justify-end',
    },
  ];
  const handleRowClick = row => {
    navigate(`/admin/user-management/professional/${row._id || row.id}`);
  };
  const reasonError = useMemo(() => !suspendReason.trim(), [suspendReason]);
  const handleCloseModal = () => {
    setIsModalOpen(false);
    setSelectedProfessional(null);
    setSuspendReason('');
    setHasAttemptedSubmit(false);
  };

  const handleSuspendAccount = async () => {
    setHasAttemptedSubmit(true);
    if (!selectedProfessional || !suspendReason.trim()) {
      return;
    }
    try {
      await deleteProfessional({
        id: selectedProfessional._id || selectedProfessional.id,
        reason: suspendReason.trim(),
      }).unwrap();
      handleCloseModal();
    } catch (error) {
      // Error handling is done by the API slice
    }
  };

  return (
    <>
      <Table
        title="Total Professionals"
        columns={PROFESSIONAL_COLUMNS}
        data={professionals}
        columnTemplate={COLUMN_TEMPLATE}
        filtersConfig={PROFESSIONAL_FILTERS}
        pagination={pagination}
        isLoading={isFetching}
        onRowClick={handleRowClick}
      />
      <Modal
        open={isModalOpen}
        onClose={handleCloseModal}
        title="Suspend Account"
        description="Please provide a reason for suspending this professional's account."
      >
        <div className="space-y-4">
          <div>
            <label
              htmlFor="suspend-reason"
              className="block text-sm font-medium text-[#0a2e2e] mb-1.5"
            >
              Reason for Suspension <span className="text-red-500">*</span>
            </label>
            <textarea
              id="suspend-reason"
              value={suspendReason}
              onChange={e => {
                setSuspendReason(e.target.value);
                if (hasAttemptedSubmit) {
                  setHasAttemptedSubmit(false);
                }
              }}
              placeholder="Enter the reason for suspending this account..."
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
              onClick={handleCloseModal}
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
              onClick={handleSuspendAccount}
              disabled={isDeleting}
              className="rounded-[12px]! min-w-[200px]"
            >
              {isDeleting ? <Loader size={20} color="#ffffff" /> : 'Suspend Account'}
            </Button>
          </div>
        </div>
      </Modal>
    </>
  );
};
