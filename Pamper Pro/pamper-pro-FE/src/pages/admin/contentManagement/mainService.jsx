import React, { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import Table from '../../../modules/molecules/table';
import { ActionMenu } from '../../../modules/molecules/tableCells';
import BackArrow from '../../../components/svgIcons/backArrow';
import Loader from '../../../modules/atoms/loader';
import { useGetMainServicesQuery } from '../../../store/api/admin/mainServiceApi';

const COLUMN_TEMPLATE = 'minmax(60px, 0.3fr) minmax(150px, 1fr) minmax(100px, 0.8fr) 60px';

export default function MainService() {
  const navigate = useNavigate();
  const { data: mainServicesData, isLoading } = useGetMainServicesQuery(
    { withProfessionalCount: true },
  );

  const mainServices = useMemo(() => {
    if (!mainServicesData?.data) return [];
    return mainServicesData.data.map(service => ({
      _id: service._id,
      name: service.name,
      description: service.description,
      icon: service.icon,
      createdAt: service.createdAt ? new Date(service.createdAt).toLocaleDateString('en-US', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      }).toUpperCase() : 'Default',
      professionalCount: service.professionalCount || 0,
      status: service?.isActive ? 'Active' : 'Inactive',
    }));
  }, [mainServicesData]);

  const COLUMNS = [
    {
      id: 'icon',
      label: '',
      key: 'icon',
      render: row => (
        <div className="flex items-center justify-center">
          {row.icon ? (
            <img 
              src={row.icon} 
              alt={row.name}
              className="h-8 w-8 object-contain"
            />
          ) : (
            <div className="h-8 w-8 bg-[#D9D9D9] rounded" />
          )}
        </div>
      ),
    },
    {
      id: 'title',
      label: 'TITLE',
      key: 'name',
      render: row => <span className="text-sm font-medium text-[#0A2E2E]">{row.name}</span>,
    },
    {
      id: 'professionalCount',
      label: 'PROFESSIONALS COUNT',
      key: 'professionalCount',
      render: row => <span className="text-sm font-semibold text-[#0A2E2E]">{row.professionalCount}</span>,
    },
    {
      id: 'actions',
      label: '',
      key: 'actions',
      render: row => (
        <div onClick={e => e.stopPropagation()}>
          <ActionMenu
            actions={[
              {
                id: 'edit',
                label: 'Edit',
                onClick: () => navigate(`/admin/content-management/main-service/edit/${row._id}`),
              },
          
            ]}
          />
        </div>
      ),
      className: 'justify-end',
    },
  ];

  // Mock pagination - replace with actual pagination from API
  const pagination = {
    page: 1,
    totalPages: 10,
    total: mainServices.length,
    limit: 10,
    hasNext: true,
    hasPrev: false,
  };

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="space-y-6 w-full max-w-full min-w-0">
      <div className="flex items-center gap-2 mb-4">
        <button 
          onClick={() => navigate('/admin/content-management')} 
          className="flex items-center gap-2 cursor-pointer"
        >
          <BackArrow className="w-6 h-6 rotate-270" />
          <span className="text-sm text-[#4A4A4A] hover:text-[#0A2E2E]">Back</span>
        </button>
      </div>

      <Table
        title="All Main Services"
        columns={COLUMNS}
        data={mainServices}
        columnTemplate={COLUMN_TEMPLATE}
        isLoading={isLoading}
        pagination={pagination}
        searchPlaceholder="Search"
        sortOptions={[
          { value: 'default', label: 'Default' },
          { value: 'asc', label: 'Name A-Z' },
          { value: 'desc', label: 'Name Z-A' },
        ]}
      />
    </div>
  );
}