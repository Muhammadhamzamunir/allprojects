import MetricCard from '../../../modules/molecules/metricCard';
import { getColSpanClass } from '../../../utils/gridUtils';
import Table from '../../../modules/molecules/table';
import AddNewDropdown from '../../../components/admin/contentManagement/addNewDropdown';
import { useNavigate } from 'react-router-dom';
import { useMemo } from 'react';
import {
  NameCell,
  CategoryCell,
  SubServiceCell,
  PriceCell,
  StatusBadge,
  ActionMenu,
} from '../../../modules/molecules/tableCells';
import { useGetServicesQuery } from '../../../store/api/professional/servicesApi';
import { useDeleteServiceMutation } from '../../../store/api/professional/servicesApi';
import { useServiceStatsQuery } from '../../../store/api/professional/servicesApi';
import Loader from '../../../modules/atoms/loader';
import { getServicePrice } from '../../../utils/currencyUtils';

export default function ServiceManagement() {
  const navigate = useNavigate();
  const { data: servicesResponse, isLoading: isServicesLoading } = useGetServicesQuery();
  const services = useMemo(() => servicesResponse?.data || [], [servicesResponse]);
  const pagination = useMemo(() => servicesResponse?.pagination || {}[servicesResponse]);
  const [deleteService, { isLoading: isDeletingService }] = useDeleteServiceMutation();
  const { data: serviceStats, isLoading: isServiceStatsLoading } = useServiceStatsQuery();

  const dropdownItems = [
    {
      id: 'add-service',
      label: 'Add Service',
      onClick: () => navigate('/professional/service-management/service/add'),
    },
    {
      id: 'add-category',
      label: 'Add Category',
      onClick: () => navigate('/professional/service-management/category/add'),
    },
  ];

  const COLUMN_TEMPLATE =
    'minmax(200px,0.2fr) minmax(180px,0.5fr) minmax(240px,0.5fr) minmax(140px,0.3fr) minmax(100px,0.1fr) 60px';

  const SERVICE_COLUMNS = [
    {
      id: 'title',
      label: 'TITLE',
      key: 'title',
      render: row => (
        <NameCell name={row.title} avatar={row.featureImage} subtitle={row.subtitle} />
      ),
    },
    {
      id: 'subservice',
      label: 'SUB SERVICE',
      key: 'subService',
      render: row => <SubServiceCell label={row.subService} subServices={row.subServices || []} />,
    },
    {
      id: 'category',
      label: 'CATEGORY',
      key: 'categories',
      render: row => <CategoryCell categories={row.category.map(category => category.name)} />,
    },
    {
      id: 'price',
      label: 'PRICE',
      key: 'price',
      render: row => <p className="justify-end text-emerald-900 text-lg font-semibold font-['Outfit']">{getServicePrice(row)}</p>,
    },
    {
      id: 'status',
      label: 'STATUS',
      key: 'status',
      render: row => <StatusBadge status={row?.status} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              id: 'edit',
              label: 'Edit',
              onClick: () => navigate(`/professional/service-management/service/${row?._id}/edit`),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];
  if (isServiceStatsLoading) {
    return (
      <div className="w-full flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="space-y-4 sm:space-y-6 w-full max-w-full min-w-0 ">
      <div className="flex items-start justify-between gap-3 sm:gap-4 min-w-0">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4 lg:gap-6 flex-1 min-w-0">
          <MetricCard
            title="Total Services"
            value={String(serviceStats?.data?.services)}
            variant="primary"
            className="sm:col-span-2 lg:col-span-5 cursor-default!"
            iconClassName="hidden"
            isTooltip
            tooltipText="Your total services count including all active and inactive services."
          />
          <MetricCard
            title="Sub Services"
            value={String(serviceStats?.data?.subServices)}
            variant="light"
            className="sm:col-span-1 lg:col-span-4 cursor-default!"
            iconClassName="hidden"
            isTooltip
            tooltipText="Total number of sub services you have created."
          />
          <div className="sm:col-span-1 lg:col-span-3 md:col-span-full flex flex-col gap-4 sm:gap-6">
            <MetricCard
              title="Total Categories"
              value={String(serviceStats?.data?.totalCategories)}
              variant="light"
              className="min-h-auto! w-full! cursor-default!"
              iconClassName="hidden"
              isTooltip
              tooltipText="Categories currently available in your catalog."
            />
            <AddNewDropdown dropdownItems={dropdownItems} variant="accent" />
          </div>
        </div>
      </div>

      <Table
        title="Services"
        columns={SERVICE_COLUMNS}
        data={services}
        columnTemplate={COLUMN_TEMPLATE}
        isLoading={isServicesLoading}
        pagination={pagination}
        onRowClick={row => navigate(`/professional/service-management/service/${row._id}`)}
      />
    </div>
  );
}
