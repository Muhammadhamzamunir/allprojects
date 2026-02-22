import React, { useMemo } from 'react';
import MetricCard from '../../modules/molecules/metricCard';
import RevenueDonutChart from '../../components/admin/subscriptionsPayments/revenueDonutChart';
import PlanPopularityCard from '../../components/admin/subscriptionsPayments/planPopularityCard';
import RevenueBreakdownCard from '../../components/admin/subscriptionsPayments/revenueBreakdownCard';
import Table, { useTableQuery } from '../../modules/molecules/table';
import {
  NameCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  KycBadge,
  ActionMenu,
} from '../../modules/molecules/tableCells';
import { useGetAdminProfessionalsQuery } from '../../store/api/admin/professionalApi';
import { useNavigate } from 'react-router-dom';
import Loader from '../../modules/atoms/loader';
import { getColSpanClass } from '../../utils/gridUtils';

const COLUMN_TEMPLATE =
  'minmax(220px,0.4fr) minmax(220px,0.8fr) minmax(220px,0.3fr)  minmax(110px,0.2fr) minmax(110px,0.1fr) 60px';

const mapProfessionals = items =>
  items.map((item, index) => ({
    uid: item._id || item.id || index,
    name: item.name,
    email: item.email,
    phone: item.phone,
    avatar: item.avatarUrl,
    categories: item.categories || [],
    location: item.profile?.location?.address || null,
    subscription: {
      label:
        item.subscriptionTier ||
        (item.personaStatus === 'approved'
          ? 'Active'
          : item.personaStatus === 'pending'
            ? 'Free Tier'
            : 'Inactive'),
      variant:
        item.subscriptionTier?.toLowerCase().includes('free') || item.personaStatus === 'pending'
          ? 'free'
          : item.subscriptionTier?.toLowerCase().includes('expired') ||
              item.personaStatus === 'suspended'
            ? 'expired'
            : 'active',
    },
    kycStatus: item.kycVerified ? 'Approved' : 'Pending',
  }));

export default function SubscriptionsPayments() {
  const navigate = useNavigate();
  const query = useTableQuery();

  const { data, isFetching } = useGetAdminProfessionalsQuery(query);
  const professionals = useMemo(
    () => mapProfessionals(data?.data?.professionals || []),
    [data?.data?.professionals]
  );
  const pagination = useMemo(() => data?.data?.pagination, [data?.data?.pagination]);

  const PROFESSIONAL_COLUMNS = [
    {
      id: 'name',
      label: 'NAME',
      key: 'name',
      render: row => (
        <NameCell name={row.name} email={row.email} subtitle={row.phone} avatar={row.avatar} />
      ),
    },
    {
      id: 'category',
      label: 'CATEGORY',
      key: 'categories',
      render: row => (
        <CategoryCell categories={row.categories.map(category => category.name || category)} />
      ),
    },
    {
      id: 'location',
      label: 'LOCATION',
      key: 'location',
      render: row => <LocationCell label={row.location} />,
    },
    {
      id: 'subscription',
      label: 'SUBSCRIPTION STATUS',
      key: 'subscription',
      render: row => (
        <SubscriptionBadge label={row.subscription.label} variant={row.subscription.variant} />
      ),
    },
    {
      id: 'kyc',
      label: 'KYC STATUS',
      key: 'kycStatus',
      render: row => <KycBadge label={row.kycStatus} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              label: 'SUSPEND ACCOUNT',
              tone: 'danger',
              onClick: () => console.log('Suspend', row.uid),
            },
            {
              label: 'View Profile',
              onClick: () => navigate(`/admin/user-management/professional/${row.uid}`),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];

  // Mock data - replace with API calls
  const revenueData = {
    subscriptionRevenue: 44000,
    platformFeeRevenue: 5500,
  };

  const planPopularityData = [
    { planName: 'Basic Plan Professionals', count: 395, trend: '348.9' },
    { planName: '5X Premium Plan Professionals', count: 395, trend: '348.9' },
    { planName: '10% Platinum Plan Professionals', count: 395, trend: '348.9' },
  ];

  const revenueBreakdownData = [
    { planName: 'Basic Plan Revenue', amount: 45000, variant: 'primary' },
    { planName: '5X Premium Plan Revenue', amount: 45000, variant: 'accent' },
    { planName: '10% Platinum Plan Revenue', amount: 55000, variant: 'primary' },
  ];

  return (
    <div className="space-y-6">
      {/* Top Row - Key Metrics Cards */}
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <MetricCard
          title="Total Active Subscriptions"
          value="100"
          subtitle="Number of professionals on plans"
          variant="primary"
          iconClassName="hidden! text-black"
          className={`${getColSpanClass(4)} cursor-default!`}
        />
        <MetricCard
          title="New Subscriptions this month"
          value="2"
          subtitle="Number of professionals on plans"
          variant="light"
          iconClassName="hidden! text-black"
          className={`${getColSpanClass(4)} cursor-default!`}
        />
        <MetricCard
          title="Cancelled Subscriptions"
          value="1"
          iconClassName="hidden! text-black"
          subtitle="Number of Unsubscribes"
          variant="light"
          className={`${getColSpanClass(4)} cursor-default!`}
        />
      </div>

      {/* Middle Row - Revenue Graph and Plan Popularity */}
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className={getColSpanClass(4)}>
          <RevenueDonutChart data={revenueData} />
        </div>
        <div
          className={`${getColSpanClass(8)} bg-[#E6EDED] p-6 rounded-[28px] flex flex-col justify-between`}
        >
          <div className="mb-4">
            <h3 className="text-[22px] font-medium tracking-[-0.03em] mb-2">Plan Popularity</h3>
          </div>
          <div className="">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 align-bottom ">
              {planPopularityData.map((plan, index) => (
                <PlanPopularityCard
                  key={index}
                  planName={plan.planName}
                  count={plan.count}
                  trend={plan.trend}
                />
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Revenue Breakdown Cards */}
      <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
        {revenueBreakdownData.map((revenue, index) => (
          <RevenueBreakdownCard
            key={index}
            planName={revenue.planName}
            amount={revenue.amount}
            variant={revenue.variant}
          />
        ))}
      </div>

      <Table
        title="Total Professionals"
        columns={PROFESSIONAL_COLUMNS}
        data={professionals}
        columnTemplate={COLUMN_TEMPLATE}
        pagination={pagination}
        isLoading={isFetching}
        onRowClick={row => navigate(`/admin/user-management/professional/${row.uid}`)}
      />
    </div>
  );
}
