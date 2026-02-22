import MetricCard from '../../modules/molecules/metricCard';
import { useNavigate } from 'react-router-dom';
import { useMemo } from 'react';
import { NameCell, CategoryCell, NumberCell, ActionMenu } from '../../modules/molecules/tableCells';
import Table, { useTableQuery } from '../../modules/molecules/table';
import { useGetReviewStatsQuery } from '../../store/api/admin/reviewsApi';
import { useGetDisputedReviewsByProfessionalQuery } from '../../store/api/admin/reviewsApi';
import Loader from '../../modules/atoms/loader';
const COLUMN_TEMPLATE =
  'minmax(220px,0.4fr) minmax(220px,0.8fr) minmax(110px,0.2fr) minmax(110px,0.2fr) 60px';
export default function Reviews() {
  const navigate = useNavigate();
  const query = useTableQuery({});
  const { data: reviewStats, isFetching: isFetchingReviewStats } = useGetReviewStatsQuery();
  const {
    data: disputedReviewsByProfessional,
    isFetching: isFetchingDisputedReviewsByProfessional,
  } = useGetDisputedReviewsByProfessionalQuery(query);
  const reviews = useMemo(
    () => disputedReviewsByProfessional?.data?.professionals,
    [disputedReviewsByProfessional?.data?.professionals]
  );
  const pagination = useMemo(
    () => disputedReviewsByProfessional?.data?.pagination || {},
    [disputedReviewsByProfessional?.data?.pagination]
  );
  const REVIEW_COLUMNS = [
    {
      id: 'name',
      label: 'NAME',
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
      id: 'category',
      label: 'CATEGORY',
      key: 'categories',
      render: row => (
        <CategoryCell categories={row.categories.map(category => category.name || category)} />
      ),
    },
    {
      id: 'overallRating',
      label: 'OVERALL RATING',
      key: 'overallRating',
      render: row => <NumberCell number={row.overallRating} />,
    },
    {
      id: 'disputedReviews',
      label: 'DISPUTED REVIEWS',
      key: 'disputedReviews',
      render: row => <NumberCell number={row.totalDisputedReviews} />,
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
              label: 'View Disputed Review',
              onClick: () => navigate(`/admin/reviews/professional/${row._id}/disputed-reviews`),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];
  if (isFetchingReviewStats) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="space-y-6">
      <div className="grid grid-cols-1">
        <MetricCard
          title="Total Displayed Reviews"
          value={reviewStats?.data?.totalDisputedReviews || 0}
          subtitle="Number of reviews displayed on the platform"
          variant="primary"
          iconClassName="hidden! text-black"
          className="w-full col-span-1 cursor-default!"
        />
      </div>

      <Table
        title="Professional"
        columns={REVIEW_COLUMNS}
        data={reviews}
        columnTemplate={COLUMN_TEMPLATE}
        pagination={pagination}
        isLoading={isFetchingDisputedReviewsByProfessional}
        onRowClick={row => navigate(`/admin/reviews/professional/${row._id}/disputed-reviews`)}
      />
    </div>
  );
}
