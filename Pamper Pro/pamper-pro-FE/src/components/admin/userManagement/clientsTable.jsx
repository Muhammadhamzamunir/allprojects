import React, { useMemo } from 'react';
import Table, { useTableQuery } from '../../../modules/molecules/table';
import {
  NameCell,
  CategoryCell,
  LocationCell,
  SubscriptionBadge,
  SimpleBadge,
  ActionMenu,
  ProfessionalStackCell,
} from '../../../modules/molecules/tableCells';
import { useGetClientsQuery } from '../../../store/api/admin/clientApi';
import { useNavigate } from 'react-router-dom';

const COLUMN_TEMPLATE = 'minmax(240px,1.3fr) minmax(220px,1fr) minmax(160px,0.7fr)   60px';

const CLIENT_FILTERS = [
  {
    id: 'personaStatus',
    label: 'KYC Status',
    options: [
      { value: 'approved', label: 'Approved' },
      { value: 'pending', label: 'Pending' },
      { value: 'suspended', label: 'Suspended' },
    ],
  },
];
export const ClientsTable = () => {
  const navigate = useNavigate();
  const query = useTableQuery({ filtersConfig: CLIENT_FILTERS });
  const { data, isFetching } = useGetClientsQuery(query);

  const clients = useMemo(() => data?.data?.clients || [], [data?.data?.clients]);
  const pagination = useMemo(() => data?.data?.pagination, [data?.data?.pagination]);
  const clients2 = useMemo(
    () => [
      {
        id: '1',
        name: 'Client 1',
        email: 'client1@example.com',
        phone: '+2348123456789',
        profile: {
          profilePicture: '/landingPage/profileCard.jpg',
          location: {
            type: 'Point',
            coordinates: [74.2484, 31.4528],
            address: 'Location 1',
          },
        },
      },
      {
        id: '2',
        name: 'Client 2',
        email: 'client2@example.com',
        services: ['Service 3', 'Service 4'],
        professionals: ['Professional 3', 'Professional 4'],
        location: 'Location 2',
      },
    ],
    []
  );
  const CLIENT_COLUMNS = [
    {
      id: 'client',
      label: 'Client',
      key: 'name',
      render: row => (
        <NameCell
          name={row?.name}
          email={row?.email}
          subtitle={row?.email}
          avatar={row?.profile?.profilePicture}
          isClient={true}
        />
      ),
    },
    {
      id: 'phone',
      label: 'Phone',
      key: 'phone',
      render: row => <p className="text-sm text-[#6F6F6F]">{row?.phone}</p>,
    },
    {
      id: 'location',
      label: 'Location',
      key: 'location',
      render: row => <LocationCell label={row?.profile?.homeAddress?.address} />,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <ActionMenu
          actions={[
            {
              id: 'delete',
              label: 'Delete Client',
              tone: 'danger',
              onClick: () => console.log('Delete account', row.uid),
            },
            {
              id: 'view',
              label: 'View Client',
              onClick: () => navigate(`/admin/user-management/client/${row?._id}`),
            },
          ]}
        />
      ),
      className: 'justify-end',
    },
  ];
  const handleRowClick = row => {
    navigate(`/admin/user-management/client/${row._id}`);
  };
  return (
    <Table
      title="Clients"
      columns={CLIENT_COLUMNS}
      columnTemplate={COLUMN_TEMPLATE}
      data={clients}
      filtersConfig={CLIENT_FILTERS}
      pagination={pagination}
      isLoading={isFetching}
      onRowClick={handleRowClick}
    />
  );
};
