import { useMemo } from 'react';
import { useSelector } from 'react-redux';
import { useNavigate } from 'react-router-dom';
import { selectCurrentUser } from '../../store/slices/authSlice';
import MetricCard from '../../modules/molecules/metricCard';
import BookingsBarChart from '../../components/admin/bookingsBarChart';
import { getColSpanClass } from '../../utils/gridUtils';
import Button from '../../modules/atoms/button';
import IconButton from '../../modules/molecules/iconButton';
import Arrow from '../../components/svgIcons/arrow';
import { Calender as CalendarIcon } from '../../components/svgIcons/calender';
import useGetGreetings from '../../hooks/useGetGreetings';
import { useGetTodaysBookingsQuery } from '../../store/api/professional/bookingApi';
import TodayBookingItem from '../../components/professional/bookingItems/TodayBookingItem';
import { useGetAnnouncementQuery } from '../../store/api/professional/announcement';

const bookingsData = [
  { month: 'Jun', bookings: 12, revenue: 320 },
  { month: 'Jul', bookings: 11, revenue: 360 },
  { month: 'Aug', bookings: 18, revenue: 420 },
  { month: 'Sep', bookings: 16, revenue: 390 },
  { month: 'Oct', bookings: 20, revenue: 450 },
  { month: 'Nov', bookings: 17, revenue: 410 },
  { month: 'Dec', bookings: 15, revenue: 380 },
  { month: 'Jan', bookings: 19, revenue: 430 },
];

export default function ProfessionalDashboard() {
  const user = useSelector(selectCurrentUser);
  const { greetings } = useGetGreetings();
  const navigate = useNavigate();
  const { data: todayBookings, isLoading: isLoadingTodayBookings } = useGetTodaysBookingsQuery({});
  const { data: announcement } = useGetAnnouncementQuery();
  return (
    <div className="space-y-4 sm:space-y-6">
      <div className="flex lg:flex-row flex-col justify-between gap-3 sm:gap-4">
        <div>
          <p className="text-base sm:text-lg md:text-xl font-medium text-[#0A2E2E]">
            👋 Hello, {user?.name || 'Professional'}!
          </p>
          <h1 className="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-semibold tracking-tight text-[#0A2E2E]">
            {greetings}
          </h1>
        </div>
        <div className="flex items-end justify-end gap-2 sm:gap-3 flex-wrap">
          <IconButton
            icon={<CalendarIcon className="h-4 w-4" />}
            variant="secondary"
            size="sm"
            className="rounded-full! lg:whitespace-nowrap! px-2 sm:px-3!"
            textClassName="hidden md:block"
            text="Availability Calendar"
            onClick={() => {}}
          />
          <Button variant="secondary" className="rounded-full! px-2 sm:px-3! text-xs sm:text-sm" size="sm">
            Contact Admin
          </Button>
        </div>
      </div>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4 lg:gap-6">
        <MetricCard
          key="balance"
          title="Total Balance"
          value="₦ 45,000"
          subtitle="Total earnings from this month's bookings"
          variant="accent"
          className="sm:col-span-2 lg:col-span-5 w-full"
        />
        <div className="sm:col-span-2 lg:col-span-4 w-full flex flex-col gap-3 sm:gap-4">
          <MetricCard
            key="earnings"
            title="Today's Earnings"
            value="₦ 5,000"
            subtitle="Total from today's bookings"
            variant="light"
            className="w-full cursor-default min-h-auto!"
          />
          <div className="bg-[#004D4D] text-white h-full rounded-[20px] sm:rounded-[28px] p-3 sm:p-4 px-0">
            <marquee
              behavior="scroll"
              direction="left"
              scrollamount="10"
              className="text-white text-xl sm:text-2xl md:text-3xl lg:text-5xl font-medium"
            >
              {announcement?.data?.announcementMessage || 'No announcement  from admin'}
            </marquee>
          </div>
        </div>
        <MetricCard
          key="bookings"
          title="Total Bookings"
          value="128"
          subtitle="From this month"
          variant="light"
          className="sm:col-span-1 lg:col-span-3 w-full cursor-default"
        />
      </div>

      <div className="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6">
        <BookingsBarChart data={bookingsData} highlightIndex={4} average={{ percentage: 57 }} />

        <div className="bg-[#004D4D] text-white rounded-[20px] sm:rounded-[28px] p-4 sm:p-5 md:p-6 relative overflow-hidden">
          <div className="flex items-center justify-between mb-4 sm:mb-5 md:mb-[25px]">
            <h2 className="text-lg sm:text-xl md:text-[21.506px] font-medium text-white tracking-[-0.6452px] font-outfit">
              Today's Bookings
            </h2>
            <div
              className="w-10 h-10 sm:w-12 sm:h-12 md:w-[50px] md:h-[50px] bg-white text-[#0A2E2E] rounded-[10px] sm:rounded-[14px] flex items-center justify-center cursor-pointer shrink-0"
              onClick={() => navigate('/professional/booking-management?tab=today')}
            >
              <Arrow className="w-5 h-5 mb-1 mr-1" />
            </div>
          </div>
          <div
            className="flex flex-col gap-2 sm:gap-[10px] pr-1 sm:pr-2 max-h-[300px] sm:max-h-[350px] md:max-h-[400px] overflow-y-auto today-bookings-scroll"
            id="today-bookings-scroll"
          >
            {todayBookings?.data?.length > 0 ? (
              todayBookings?.data?.map(item => <TodayBookingItem key={item._id} booking={item} />)
            ) : (
              <div className="text-center text-black font-medium text-sm sm:text-base bg-white rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-8 sm:py-12 md:py-16">
                No bookings today
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
