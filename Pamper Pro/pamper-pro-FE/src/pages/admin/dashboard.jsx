import useGetGreetings from '../../hooks/useGetGreetings';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../store/slices/authSlice';
import MetricCard from '../../modules/molecules/metricCard';
import BookingsBarChart from '../../components/admin/bookingsBarChart';
import { useNavigate } from 'react-router-dom';
import { useGetAdminDashboardDataQuery } from '../../store/api/dashboardApi';
import { useMemo } from 'react';
import { getColSpanClass } from '../../utils/gridUtils';
import Loader from '../../modules/atoms/loader';

const initialBookingsData = [
  { month: 'Jun', bookings: 0, revenue: 0 },
  { month: 'Jul', bookings: 0, revenue: 0 },
  { month: 'Aug', bookings: 0, revenue: 0 },
  { month: 'Sep', bookings: 0, revenue: 0 },
  { month: 'Oct', bookings: 0, revenue: 0 },
  { month: 'Nov', bookings: 0, revenue: 0 },
  { month: 'Dec', bookings: 0, revenue: 0 },
  { month: 'Jan', bookings: 0, revenue: 0 },
];

export default function AdminDashboard() {
  const { greetings } = useGetGreetings();
  const navigate = useNavigate();
  const user = useSelector(selectCurrentUser);

  const { data: adminDashboardData, isLoading } = useGetAdminDashboardDataQuery();

  const metricCards = useMemo(() => {
    const dashboardData = adminDashboardData?.data || {};
    return [
      {
        id: 1,
        title: 'Total Professionals',
        value: String(dashboardData.totalVerifiedProfessionals || 0),
        subtitle: 'Total verified professionals',
        variant: 'primary',
        colSpan: 7,
        link: '/admin/user-management#professionals',
      },
      {
        id: 2,
        title: 'Bookings',
        value: String(dashboardData.allTimeBookings || 0),
        subtitle: 'All time bookings',
        variant: 'light',
        colSpan: 3,
        link: '/admin/booking-overview',
      },
      {
        id: 3,
        title: 'Clients',
        value: String(dashboardData.totalVerifiedClients || 0),
        subtitle: 'Registered clients',
        variant: 'light',
        colSpan: 2,
        link: '/admin/user-management#clients',
      },
      {
        id: 4,
        title: 'Disputed Reviews',
        value: String(dashboardData.totalDisputedReviews || 0),
        subtitle: 'Total Disputed Reviews By Professionals',
        variant: 'light',
        colSpan: 6,
        link: '/admin/reviews',
      },
    ];
  }, [adminDashboardData]);

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div>
      <div className="space-y-2 mb-6">
        <p className="text-lg sm:text-xl font-medium text-[#0A2E2E]">
          👋 Hello, {user?.name || 'Admin'}!
        </p>
        <h1 className="text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-[#0A2E2E]">
          {greetings}
        </h1>
      </div>

      <div className="grid grid-cols-12 gap-4 lg:gap-6">
        {metricCards.map(card => (
          <MetricCard
            key={card.title}
            {...card}
            className={`${getColSpanClass(card.colSpan)} w-full`}
            onClick={() => {
              navigate(card.link, { replace: true });
            }}
          />
        ))}

        <div className="xl:col-span-6 col-span-full">
          <BookingsBarChart
            data={adminDashboardData?.data?.monthlyBookingsRevenue || initialBookingsData}
            highlightIndex={4}
            average={adminDashboardData?.data?.averagePerWeek || { percentage: 0 }}
          />
        </div>
      </div>

      <section className="grid grid-cols-1 xl:grid-cols-2 gap-6"></section>
    </div>
  );
}
