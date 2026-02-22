import React, { useState, useMemo } from 'react';
import ClientProfileCard from '../../../modules/molecules/clientProfileCard';
import MetricCard from '../../../modules/molecules/metricCard';
import { useParams, useNavigate, useSearchParams } from 'react-router-dom';
import Loader from '../../../modules/atoms/loader';
import { useGetAdminBookingsByClientIdQuery } from '../../../store/api/admin/bookingApi';
import LocationMap from '../../../components/admin/professionalDetail/locationMap';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import {
  ProfessionalStackCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  ActionMenu,
  NameCell,
  DateCell,
} from '../../../modules/molecules/tableCells';

const COLUMN_TEMPLATE =
  'minmax(220px,0.3fr) minmax(200px,0.5fr) minmax(180px,0.3fr) minmax(170px,0.1fr) minmax(170px,0.2fr)  60px';

export default function ClientBookings() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const range = searchParams.get('range') || 'monthly';
  const query = useTableQuery();

  const { data: bookingsData, isFetching } = useGetAdminBookingsByClientIdQuery({
    clientId: id,
    ...query,
    range,
  });
  const bookings = useMemo(
    () => bookingsData?.data?.bookings || [],
    [bookingsData?.data?.bookings]
  );
  const pagination = useMemo(
    () => bookingsData?.data?.pagination,
    [bookingsData?.data?.pagination]
  );

  const BOOKED_PROFESSIONALS_COLUMNS = [
    {
      id: 'professional',
      label: 'Professional',
      key: 'professional',
      render: row => (
        <NameCell
          name={row?.professional?.name}
          avatar={row?.professional?.profile?.profilePicture}
          onAvatarClick={() => {
            const professionalId = row?.professional?._id || row?.professional?.id;
            if (professionalId) {
              navigate(`/admin/user-management/professional/${professionalId}`);
            }
          }}
        />
      ),
    },
    {
      id: 'main_service',
      label: 'Main Service',
      key: 'main_service',
      render: row => <CategoryCell categories={row.professional?.speciality?.map(service => service?.name)} />,
    },
    {
      id: 'location',
      label: 'Location',
      key: 'location',
      render: row => <LocationCell label={row?.professional?.profile?.location?.address} />,
    },
    {
      id: 'subscription',
      label: 'Subscription Status',
      key: 'subscription',
      render: row => <SubscriptionBadge label={row?.professional?.profile?.subscription?.status} />,
    },
    {
      id: 'date',
      label: 'Date',
      key: 'date',
      render: row => <DateCell date={row?.date} />,
    },

    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              id: 'suspend',
              label: 'Suspend Account',
              tone: 'danger',
              onClick: () => console.log('Suspend account', row.uid),
            },
            {
              id: 'view',
              label: 'View Profile',
              onClick: () => {
                const professionalId = row.professional?._id || row.professional?.id;
                if (professionalId) {
                  navigate(`/admin/user-management/professional/${professionalId}`);
                }
              },
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];

  const handleRowClick = row => {
    const professionalId = row.professional?.profileId || row.professional?.id;
    const clientId = id;
    if (professionalId && clientId) {
      navigate(
        `/admin/booking-overview/client/${clientId}/professional/${professionalId}/bookings?range=${range}&bookingId=${row?._id}`
      );
    }
  };
  if (isFetching)
    return (
      <div className="flex justify-center items-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );

  return (
    <div className="space-y-6">
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="col-span-1 lg:col-span-12">
          <ClientProfileCard data={bookingsData?.data?.client} />
        </div>
      </div>
      <div>
        <Table
          title={`Booked Professionals ${range !== 'today' ? `This ${range}` : ''}`}
          columns={BOOKED_PROFESSIONALS_COLUMNS}
          data={bookings}
          columnTemplate={COLUMN_TEMPLATE}
          pagination={pagination}
          isLoading={isFetching}
          onRowClick={handleRowClick}
        />
      </div>
      <div>
        <LocationMap
          location={bookingsData?.data?.client.profile.homeAddress}
          professionalName={bookingsData?.data?.client?.name}
        />
      </div>
    </div>
  );
}
