import React from 'react';
import Table from '../../modules/molecules/table';
import {
  StatusBadge,
  ActionMenu,
  PriceCell,
  CategoryCell,
} from '../../modules/molecules/tableCells';

const COLUMN_TEMPLATE =
  'minmax(100px,0.8fr) minmax(120px,1fr) minmax(200px,1.5fr) minmax(120px,1fr) minmax(120px,1fr) minmax(120px,1fr) 60px';

export default function BookingsTable({ bookings = [], onRowClick }) {
  const BOOKINGS_COLUMNS = [
    {
      id: 'id',
      label: 'ID',
      key: 'id',
      render: row => (
        <span className="text-[14px] font-normal text-[#2E2E2E] font-outfit">
          #{row?.id || '12315'}
        </span>
      ),
    },
    {
      id: 'booking',
      label: 'BOOKING',
      key: 'clientName',
      render: row => (
        <span className="text-[14px] font-normal text-[#2E2E2E] font-outfit">
          {row?.clientName || 'Amileo'}
        </span>
      ),
    },
    {
      id: 'services',
      label: 'SERVICES',
      key: 'services',
      render: row => {
        const services = row?.servicesTags || row?.services || ['Beard', 'Cutting', 'Eyebro'];
        return <CategoryCell categories={services} />;
      },
    },
    {
      id: 'totalEarning',
      label: 'TOTAL EARNING',
      key: 'totalEarning',
      render: row => <PriceCell price={row?.totalEarning || '5,000'} />,
    },
    {
      id: 'platformFee',
      label: 'PLATFORM FEE',
      key: 'platformFee',
      render: row => <PriceCell price={row?.platformFee || '0'} />,
    },
    {
      id: 'status',
      label: 'STATUS',
      key: 'status',
      render: row => <StatusBadge status={row?.status || 'Completed'} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              id: 'view',
              label: 'View Details',
              onClick: () => onRowClick && onRowClick(row),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];

  return (
    <Table
      title="Recent Bookings"
      columns={BOOKINGS_COLUMNS}
      columnTemplate={COLUMN_TEMPLATE}
      data={bookings}
      onRowClick={onRowClick}
      rowClassName="cursor-pointer"
    />
  );
}
