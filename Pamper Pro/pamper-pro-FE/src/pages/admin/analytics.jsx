import React from 'react';
import MetricCard from '../../modules/molecules/metricCard';
import DailyBookingsLineChart from '../../components/admin/analytics/bookingsLineChart';
import RevenueDonutChart from '../../components/admin/subscriptionsPayments/revenueDonutChart';
import PlanPopularityCard from '../../components/admin/subscriptionsPayments/planPopularityCard';
import ChurnRateCard from '../../components/admin/analytics/churnRateCard';
import { getColSpanClass } from '../../utils/gridUtils';
import BookingsBarChart from '../../components/admin/bookingsBarChart';
import { useGetUserAnalyticsQuery } from '../../store/api/admin/clientApi';
import {
  useGetAdminBookingStatsQuery,
  useGetAdminBookingLineChartDataQuery,
} from '../../store/api/admin/bookingApi';
import { useGetAdminProfessionalSubscriptionAnalyticsQuery } from '../../store/api/admin/professionalApi';
import Loader from '../../modules/atoms/loader';
export default function Analytics() {
  const { data: userAnalytics, isLoading: isUserAnalyticsLoading } = useGetUserAnalyticsQuery();
  const { data: bookingStats, isLoading: isBookingStatsLoading } = useGetAdminBookingStatsQuery();
  const {
    data: professionalSubscriptionAnalytics,
    isLoading: isProfessionalSubscriptionAnalyticsLoading,
  } = useGetAdminProfessionalSubscriptionAnalyticsQuery();
  const analytics = {
    bookingAnalytics: {
      totalBookings: 128,
      todayBookings: 2,
      weeklyBookings: 128,
      bookingGraph: [
        { date: 'December 1', bookings: 290, totalBookings: 90 },
        { date: 'December 2', bookings: 291, totalBookings: 91 },
        { date: 'December 3', bookings: 341, totalBookings: 31 },
        { date: 'December 4', bookings: 591, totalBookings: 41 },
        { date: 'December 5', bookings: 191, totalBookings: 1 },
        { date: 'December 6', bookings: 90, totalBookings: 90 },
        { date: 'December 7', bookings: 90, totalBookings: 90 },
        { date: 'December 8', bookings: 90, totalBookings: 90 },
        { date: 'December 9', bookings: 90, totalBookings: 90 },
        { date: 'December 10', bookings: 90, totalBookings: 90 },
        { date: 'December 11', bookings: 30, totalBookings: 90 },
        { date: 'December 12', bookings: 40, totalBookings: 90 },
        { date: 'December 13', bookings: 90, totalBookings: 30 },
        { date: 'December 14', bookings: 60, totalBookings: 90 },
        { date: 'December 15', bookings: 190, totalBookings: 40 },
        { date: 'December 16', bookings: 0, totalBookings: 50 },
        { date: 'December 17', bookings: 330, totalBookings: 60 },
        { date: 'December 18', bookings: 90, totalBookings: 70 },
        { date: 'December 19', bookings: 40, totalBookings: 80 },
        { date: 'December 20', bookings: 30, totalBookings: 90 },
        { date: 'December 21', bookings: 20, totalBookings: 100 },
        { date: 'December 22', bookings: 40, totalBookings: 110 },
        { date: 'December 23', bookings: 40, totalBookings: 120 },
        { date: 'December 24', bookings: 40, totalBookings: 130 },
        { date: 'December 25', bookings: 0, totalBookings: 140 },
        { date: 'December 26', bookings: 90, totalBookings: 150 },
        { date: 'December 27', bookings: 90, totalBookings: 160 },
        { date: 'December 28', bookings: 80, totalBookings: 170 },
        { date: 'December 29', bookings: 200, totalBookings: 180 },
        { date: 'December 30', bookings: 190, totalBookings: 190 },
        { date: 'December 31', bookings: 390, totalBookings: 200 },
      ],
    },

    earningsAnalytics: {
      subscriptionRevenue: 45000,
      platformFeeRevenue: 5000,
      totalReviews: 52,
      totalEarnings: 55000,
    },

    revenueGraph: {
      subscriptionRevenue: 44000,
      platformFeeRevenue: 5500,
      months: [
        { month: 'Jun', bookings: 12, revenue: 320 },
        { month: 'Jul', bookings: 11, revenue: 360 },
        { month: 'Aug', bookings: 18, revenue: 420 },
        { month: 'Sep', bookings: 16, revenue: 390 },
        { month: 'Oct', bookings: 20, revenue: 450 },
        { month: 'Nov', bookings: 17, revenue: 410 },
        { month: 'Dec', bookings: 15, revenue: 380 },
        { month: 'Jan', bookings: 19, revenue: 430 },
      ],
    },

    subscriptionAnalytics: {
      activeSubscriptions: 100,
      planPopularity: [
        { planName: 'Basic Plan Professionals', count: 395, trend: '348.9' },
        { planName: 'Premium Plan Professionals', count: 395, trend: '348.8' },
        { planName: 'Platinum Plan Professionals', count: 395, trend: '348.9' },
      ],
      churnRates: [
        { planName: 'Basic Plan Churn Rate', churnRate: 10, percentage: 10 },
        { planName: 'Premium Plan Churn Rate', churnRate: 5, percentage: 5 },
        { planName: 'Platinum Plan Churn Rate', churnRate: 8, percentage: 8 },
      ],
    },
  };

  if (isUserAnalyticsLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="space-y-20">
      {/* User Analytics Section */}
      <section>
        <h2 className="justify-start text-zinc-900 lg:text-5xl text-4xl font-medium font-['Outfit'] mb-6">
          User Analytics
        </h2>
        <div className="grid grid-cols-12 gap-4 lg:gap-6">
          <MetricCard
            title="Total Professionals"
            value={String(userAnalytics?.data?.totalVerifiedProfessionals)}
            subtitle="Total number Professionals"
            variant="primary"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(3)} cursor-default!`}
          />
          <MetricCard
            title="Clients"
            value={String(userAnalytics?.data?.totalRegisteredClients)}
            subtitle="Total Clients"
            variant="light"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(3)} cursor-default!`}
          />
          <MetricCard
            title="Inactive Users"
            value={String(userAnalytics?.data?.inActiveUsers)}
            variant="light"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(3)} cursor-default!`}
          />
          <MetricCard
            title="Active Users"
            value={String(userAnalytics?.data?.activeUsers)}
            variant="light"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(3)} cursor-default!`}
          />
        </div>
      </section>

      {/* Bookings Analytics Section */}
      <section>
        <h2 className="justify-start text-zinc-900 lg:text-5xl text-4xl font-medium font-['Outfit'] mb-6">
          Bookings Analytics
        </h2>
        <div className="grid lg:grid-cols-12 grid-cols-1 gap-4 lg:gap-6">
          <div className={`${getColSpanClass(4)} flex flex-col lg:gap-6 gap-4`}>
            <MetricCard
              title="Total Bookings"
              value={String(bookingStats?.data?.monthlyBookings)}
              subtitle="Total monthly Bookings"
              variant="accent"
              iconClassName="hidden! text-black"
              className={`${getColSpanClass(4)} min-h-auto! h-full cursor-default!`}
            />
            <MetricCard
              title="Today's Booking"
              value={String(bookingStats?.data?.todayBookings)}
              subtitle="Bookings by clients"
              variant="light"
              iconClassName="hidden! text-black"
              className={`${getColSpanClass(4)} min-h-auto! h-full cursor-default!`}
            />
          </div>
          <div className={`${getColSpanClass(8)} flex flex-col lg:gap-6 gap-4`}>
            <DailyBookingsLineChart data={analytics.bookingAnalytics.bookingGraph} />
            <MetricCard
              title="Weekly Bookings"
              value={String(bookingStats?.data?.weeklyBookings)}
              subtitle="Weekly Bookings"
              variant="light"
              iconClassName="hidden! text-black"
              className={`${getColSpanClass(4)} cursor-default!`}
            />
          </div>
        </div>
      </section>

      {/* Earnings Analytics Section */}
      <section>
        <h2 className="justify-start text-zinc-900 lg:text-5xl text-4xl font-medium font-['Outfit'] mb-6">
          Earnings Analytics
        </h2>
        <div className="grid grid-cols-12 gap-4 lg:gap-6 mb-6">
          <MetricCard
            title="Subscription Revenue"
            value={`₦ ${analytics.earningsAnalytics.subscriptionRevenue.toLocaleString()}`}
            subtitle="Total earnings from monthly bookings"
            variant="accent"
            className={`${getColSpanClass(4)} cursor-default!`}
            iconClassName="hidden! text-black"
          />
          <MetricCard
            title="Platform Fee Revenue"
            value={`₦ ${analytics.earningsAnalytics.platformFeeRevenue.toLocaleString()}`}
            subtitle="Total from daily bookings"
            variant="light"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(4)} cursor-default!`}
          />
          <MetricCard
            title="Reviews"
            value={String(analytics.earningsAnalytics.totalReviews)}
            subtitle="Reviews"
            variant="light"
            iconClassName="hidden! text-black"
            className={`${getColSpanClass(4)} cursor-default!`}
          />
        </div>
        <div className="grid grid-cols-12 gap-4 lg:gap-6">
          <div className={`${getColSpanClass(4)} md:col-span-full lg:col-span-4`}>
            <RevenueDonutChart
              data={{
                subscriptionRevenue: analytics.earningsAnalytics.subscriptionRevenue,
                platformFeeRevenue: analytics.earningsAnalytics.platformFeeRevenue,
              }}
            />
          </div>
          <div className={`${getColSpanClass(8)} md:col-span-full lg:col-span-8`}>
            <BookingsBarChart data={analytics.revenueGraph.months} highlightIndex={4} />
          </div>
        </div>
      </section>

      {/* Subscription Analytics Section */}
      <section>
        <h2 className="justify-start text-zinc-900 lg:text-5xl text-4xl font-medium font-['Outfit'] mb-6">
          Subscription Analytics
        </h2>
        <div className="grid grid-cols-12 gap-4 lg:gap-6 mb-6">
          <MetricCard
            title="Active Subscriptions"
            value={String(professionalSubscriptionAnalytics?.data?.activeProfessionalSubscriptions)}
            subtitle="Number of professionals subscribed"
            variant="accent"
            className={`${getColSpanClass(3)} md:col-span-full lg:min-h-[500px]! min-h-[300px]! h-full cursor-default!`}
          />
          <div
            className={`${getColSpanClass(9)} md:col-span-full bg-[#E6EDED] p-6 rounded-[28px] flex flex-col justify-between`}
          >
            <div className="mb-4">
              <h3 className="text-[22px] font-medium tracking-[-0.03em] mb-2">Plan Popularity</h3>
            </div>
            <div className="">
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4 align-bottom ">
                {professionalSubscriptionAnalytics?.data?.plans.map((plan, index) => (
                  <PlanPopularityCard
                    key={index}
                    planName={plan.planType
                      .split('_')
                      .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                      .join(' ')}
                    count={plan?.currentMonthPurchases}
                    trend={plan?.increase}
                    iconClassName="hidden! text-black"
                  />
                ))}
              </div>
            </div>
          </div>
        </div>
        <div className="grid lg:grid-cols-3 grid-cols-1 gap-4 lg:gap-6">
          {professionalSubscriptionAnalytics?.data?.plans.map((churn, index) => (
            <ChurnRateCard
              key={index}
              planName={churn.planType
                .split('_')
                .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                .join(' ')}
              percentage={churn.churnRate}
            />
          ))}
        </div>
      </section>
    </div>
  );
}
