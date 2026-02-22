import MetricCard from '../../../modules/molecules/metricCard';
import { useState } from 'react';
import { useGetAdminBookingStatsQuery } from '../../../store/api/admin/bookingApi';
import { useTableQuery } from '../../../modules/molecules/table';
import { BookingsTable } from '../../../components/admin/bookingOversight/bookingsTable';
import { getColSpanClass } from '../../../utils/gridUtils';
import Loader from '../../../modules/atoms/loader';
export default function BookingOversight() {
  const [activeTab, setActiveTab] = useState('monthly');
  const { data: bookingStats, isLoading: isBookingStatsLoading } = useGetAdminBookingStatsQuery();
  if (isBookingStatsLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <>
      <div className="grid grid-cols-12 gap-4 lg:gap-6">
        <MetricCard
          key={1}
          title={'Monthly Bookings'}
          value={bookingStats?.data?.monthlyBookings || 0}
          subtitle={'Total Monthly Bookings'}
          iconClassName="hidden! text-black"
          variant="primary"
          onClick={() => setActiveTab('monthly')}
          className={` ${getColSpanClass(3)}`}
        />
        <MetricCard
          key={2}
          title={"Today's Bookings"}
          value={bookingStats?.data?.todayBookings || 0}
          subtitle={"Total Today's Bookings"}
          iconClassName="hidden! text-black"
          variant="light"
          onClick={() => setActiveTab('today')}
          className={` ${getColSpanClass(3)}`}
        />
        <MetricCard
          key={3}
          title={'Weekly Bookings'}
          value={bookingStats?.data?.weeklyBookings || 0}
          subtitle={'Total Weekly Bookings'}
          iconClassName="hidden! text-black"
          variant="light"
          onClick={() => setActiveTab('weekly')}
          className={`${getColSpanClass(6)}`}
        />
      </div>
      <div className="mt-6">
        <BookingsTable activeTab={activeTab} />
      </div>
    </>
  );
}
