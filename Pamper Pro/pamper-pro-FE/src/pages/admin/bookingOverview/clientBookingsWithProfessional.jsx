import React, { useMemo } from 'react';
import { useParams, useNavigate, useSearchParams } from 'react-router-dom';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import { StatusBadge, SubscriptionBadge } from '../../../modules/molecules/tableCells';
import Loader from '../../../modules/atoms/loader';
import { useGetClientByIdQuery } from '../../../store/api/admin/clientApi';
import { useGetAdminProfessionalByIdQuery } from '../../../store/api/admin/professionalApi';
import ClientProfileCard from '../../../modules/molecules/clientProfileCard';
import { Link } from 'react-router-dom';
import { useGetAdminProfessionalClientBookingsQuery } from '../../../store/api/admin/bookingApi';
import { DateCell, PriceCell, TimeCell } from '../../../modules/molecules/tableCells';
import MetricCard from '../../../modules/molecules/metricCard';
const COLUMN_TEMPLATE =
  'minmax(200px,1.2fr) minmax(150px,0.8fr) minmax(120px,0.7fr) minmax(100px,0.6fr) minmax(100px,0.7fr) minmax(100px,0.6fr) minmax(120px,0.4fr)';

export default function ClientBookingsWithProfessional() {
  const { clientId, professionalId } = useParams();
  const navigate = useNavigate();
  const query = useTableQuery({});
  const [searchParams] = useSearchParams();
  const range = searchParams.get('range') || 'monthly';
  const bookingId = searchParams.get('bookingId');
  const { data: bookings, isFetching: isFetchingBookings } =
    useGetAdminProfessionalClientBookingsQuery({
      clientProfileId: clientId,
      professionalProfileId: professionalId,
      bookingId: bookingId,
      ...query,
    });
  const pagination = useMemo(() => bookings?.data?.pagination || {}, [bookings?.data]);
  const bookingData = useMemo(() => {
    if(!bookings?.data?.booking) return [];
    const services = bookings?.data?.booking?.services.concat(bookings?.data?.booking?.subServices);
    return services.map((service) => ({...service, ...bookings?.data?.booking}))
  }, [bookings?.data?.booking]);

  const BOOKINGS_COLUMNS = [
    {
      id: 'service',
      label: 'SERVICE',
      key: 'service',
      render: row => (
        <p className="text-base font-medium text-[#4A4A4A]  font-['Outfit'] tracking-tight">
          {row.title}
        </p>
      ),
    },
    {
      id: 'duration',
      label: 'DURATION',
      key: 'duration',
      render: row => (
        <p className="justify-end text-zinc-500 text-sm font-normal font-['Outfit'] leading-5">
          {row.duration} minutes
        </p>
      ),
    },
    {
      id: 'date',
      label: 'DATE',
      key: 'date',
      render: row => (
        <DateCell
          date={row.date}
          className="justify-end text-zinc-500 text-sm font-normal font-['Outfit'] leading-5"
        />
      ),
    },
    {
      id: 'time',
      label: 'TIME',
      key: 'time',
      render: row => <TimeCell time={row.start_time} endTime={row.end_time} />,
    },
    {
      id: 'status',
      label: 'STATUS',
      key: 'status',
      render: row => <StatusBadge status={row.status} />,
    },
    {
      id: 'payment_status',
      label: 'PAYMENT STATUS',
      key: 'payment_status',
      render: row => <StatusBadge status={row.paymentStatus} />,
    },
    {
      id: 'price',
      label: 'PRICE',
      key: 'price',
      render: row => <PriceCell price={row.price} currency={row.currency} />,
    },
    // {
    //   id: 'platformFee',
    //   label: 'PLATFORM FEE',
    //   key: 'platformFee',
    //   render: row => <PriceCell price={row.platformFee} />,
    // },
  ];

  if (isFetchingBookings) {
    return (
      <div className="flex justify-center items-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="space-y-6">
      {/* Professional Detail Section */}
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="col-span-1 lg:col-span-8">
          <ClientProfileCard
            type="professional"
            isShowProfileButton={true}
            data={bookings?.data?.professional || {}}
          />
        </div>

        <div className="col-span-1 lg:col-span-4">
          <MetricCard
            title={`Bookings By ${bookings?.data?.client?.name || ''} ${range === 'monthly' ? 'This Month' : range === 'yearly' ? 'This Year' : 'Today'}`}
            variant="primary"
            iconClassName="hidden!"
            value={bookings?.data?.pagination?.total || 0}
            className="min-h-auto! h-full cursor-default!"
          />
        </div>
      </div>
      {/* Bookings Table */}
      <div>
        <Table
          title={`Bookings of ${bookings?.data?.client?.name || ''}`}
          columns={BOOKINGS_COLUMNS}
          data={bookingData}
          columnTemplate={COLUMN_TEMPLATE}
          pagination={pagination}
          isLoading={isFetchingBookings}
        />
      </div>
    </div>
  );
}
