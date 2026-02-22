import React, { useState, useMemo } from 'react';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import ChevronDown from '../../../components/svgIcons/chevronDown';
import ChevronUp from '../../../components/svgIcons/chevronUp';
import { useGetAdminSuspendedProfessionalsQuery } from '../../../store/api/admin/professionalApi';
import {
  NameCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  DateCell,
} from '../../../modules/molecules/tableCells';

const COLUMN_TEMPLATE =
  'minmax(220px,0.4fr) minmax(220px,0.8fr) minmax(170px,0.5fr) minmax(140px,0.3fr) minmax(140px,0.2fr) 60px';

export const SuspendedProfessionalTable = () => {
  const query = useTableQuery({});
  const [expandedRowId, setExpandedRowId] = useState(null);
  const { data, isFetching } = useGetAdminSuspendedProfessionalsQuery(query);

  const suspendedProfessionals = useMemo(
    () => data?.data?.professionals || data?.data || [],
    [data?.data]
  );
  const pagination = useMemo(() => data?.data?.pagination || {}, [data?.data?.pagination]);

  const handleToggleExpand = rowId => {
    setExpandedRowId(prev => (prev === rowId ? null : rowId));
  };

  const SUSPENDED_COLUMNS = [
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
        <CategoryCell
          categories={(row.categories || []).map(category => category.name || category)}
        />
      ),
    },
    {
      id: 'location',
      label: 'LOCATION',
      key: 'location',
      render: row => <LocationCell label={row.profile?.location?.address || null} />,
    },
    {
      id: 'date',
      label: 'SUSPENDED DATE',
      key: 'suspendedDate',
      render: row => <DateCell date={row.suspendedDate || row.createdAt || row.suspendedAt} />,
    },
    {
      id: 'status',
      label: 'SUBSCRIPTION STATUS',
      key: 'status',
      render: row => <SubscriptionBadge label={row?.subscription?.status} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <div onClick={e => e.stopPropagation()}>
          <button
            type="button"
            onClick={e => {
              e.stopPropagation();
              handleToggleExpand(row._id || row.id);
            }}
            className="flex items-center cursor-pointer justify-center rounded-full p-1 hover:bg-gray-100 transition-colors"
            aria-label={expandedRowId === (row._id || row.id) ? 'Collapse reason' : 'Expand reason'}
          >
            {expandedRowId === (row._id || row.id) ? (
              <ChevronUp className="w-5 h-5 text-[#0A2E2E]" />
            ) : (
              <ChevronDown className="w-5 h-5 text-[#0A2E2E]" />
            )}
          </button>
        </div>
      ),
      className: 'justify-end',
    },
  ];

  const renderExpandedRow = row => {
    return (
      <>
        <h4 className="mb-2 text-sm italic font-semibold text-[#C70000]">Reason for Suspension</h4>
        <p className="text-sm font-normal  leading-relaxed text-[#101010]">
          {row.reason || row.suspensionReason || 'No reason provided.'}
        </p>
      </>
    );
  };

  return (
    <Table
      title="Suspended Accounts"
      columns={SUSPENDED_COLUMNS}
      data={suspendedProfessionals}
      columnTemplate={COLUMN_TEMPLATE}
      pagination={pagination}
      isLoading={isFetching}
      renderExpandedRow={renderExpandedRow}
      expandedRowId={expandedRowId}
    />
  );
};
