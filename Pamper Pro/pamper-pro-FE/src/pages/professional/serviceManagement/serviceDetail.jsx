import React, { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import Button from '../../../modules/atoms/button';
import Select from '../../../modules/atoms/select';
import DraggableSubservices from '../../../components/professional/serviceManagement/dragableSubservices';
import { CategoryCell } from '../../../modules/molecules/tableCells';
import { useGetServiceQuery } from '../../../store/api/professional/servicesApi';
import { currencyOptions, getServicePrice } from '../../../utils/currencyUtils';
import { formatPrice } from '../../../utils/currencyUtils';
import Loader from '../../../modules/atoms/loader';
import { useUpdateStatusMutation } from '../../../store/api/professional/servicesApi';

export default function ServiceDetail() {
  const navigate = useNavigate();
  const { serviceId } = useParams();
  const { data: serviceData, isLoading: isServiceLoading } = useGetServiceQuery(serviceId);
  const service = useMemo(() => serviceData?.data, [serviceId, serviceData]);
  const [updateStatus, { isLoading: isUpdatingStatus }] = useUpdateStatusMutation();

  const handleUpdateStatus = async status => {
    console.log(status);
    try {
      await updateStatus({ id: serviceId, status }).unwrap();
    } catch (error) {
      console.error('Error updating status:', error);
    }
  };
  if (isServiceLoading) {
    return (
      <div className="flex items-center justify-center py-10">
        <Loader size={40} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="space-y-6 w-full max-w-full min-w-0">
      <div className="bg-[#E6EDED] rounded-[20px] p-6 lg:p-8 shadow-sm">
        <div className="flex flex-wrap items-start justify-between gap-4 border-b border-gray-300 pb-8">
          <div className="flex items-center justify-start gap-4">
            <img
              src={service?.featureImage}
              alt={service?.title}
              className="h-20 w-20 rounded-md object-cover"
            />
            <div className="space-y-1">
              <h2 className="text-2xl font-medium text-black">{service?.title}</h2>
            </div>
          </div>
          <div className="flex items-center gap-3 ">
            <Select
              value={service?.status || 'active'}
              onChange={value => handleUpdateStatus(value)}
              options={[
                { label: 'Active', value: 'active' },
                { label: 'Inactive', value: 'inactive' },
              ]}
              size="sm"
              className="w-[140px]! bg-transparent! ring-1! ring-[#004D4D]! text-black! hover:bg-[#004D4D]/10! hover:text-black!"
              disabled={isUpdatingStatus}
            />
            <Button
              variant="secondary"
              size="sm"
              className="rounded-lg min-w-[130px]!"
              onClick={() =>
                navigate(`/professional/service-management/service/${service?._id}/edit`)
              }
            >
              Edit
            </Button>
          </div>
        </div>

        <div className="mt-6 space-y-4 font-outfit">
          <h1 className="text-lg font-medium text-black">Details</h1>
          <div className="grid grid-cols-12 gap-6">
            <p className="text-base font-light text-[#6F6F6F] col-span-4 md:col-span-2">Title</p>
            <p className="text-base font-light text-black col-span-8 md:col-span-10">
              {service?.title}
            </p>
          </div>
          <div className="grid grid-cols-12 gap-6">
            <p className="text-base font-light text-[#6F6F6F] col-span-4 md:col-span-2">Price</p>
            <p className="text-base font-semibold text-black col-span-8 md:col-span-10">
              {getServicePrice(service)}
            </p>
          </div>
          <div className="grid grid-cols-12 gap-6">
            <p className="text-base font-light text-[#6F6F6F] col-span-4 md:col-span-2">Duration</p>
            <p className="text-base font-light text-black col-span-8 md:col-span-10">
              {service?.duration} minutes
            </p>
          </div>
          <div className="grid grid-cols-12 gap-6">
            <p className="text-base font-light text-[#6F6F6F] col-span-4 md:col-span-2">
              Categories
            </p>
            <div className="col-span-8 md:col-span-10 flex flex-wrap gap-2">
              {service?.category?.map((cat, index) => (
                <span
                  key={cat?._id || cat?.id || (typeof cat === 'string' ? cat : `category-${index}`)}
                  className="text-xs px-3 py-2 rounded-full bg-[#004D4D]/10 text-[#004C4C]"
                >
                  {cat?.name || cat}
                </span>
              ))}
            </div>
          </div>
          <div className="grid grid-cols-12 gap-6">
            <p className="text-base font-light text-[#6F6F6F] col-span-4 md:col-span-2">
              Description
            </p>
            <p className="text-base font-light text-[#3B3B3B] col-span-8 md:col-span-10">
              {service?.description}
            </p>
          </div>
        </div>
      </div>

      {service?.subServices?.length > 0 && (
        <div className="space-y-3 mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div className="col-span-2 w-full space-y-6">
            <h2 className="lg:text-[28px] text-[26px] font-medium text-[#000000] mt-6">
              Sub Services
            </h2>
            <div className="bg-[#E6EDED] rounded-2xl p-6 mt-4">
              <DraggableSubservices
                isReadOnly={true}
                selectedSubservices={
                  service?.subServices?.map((s, index) => s.id || s._id || `subservice-${index}`) ||
                  []
                }
                options={
                  service?.subServices?.map((s, index) => ({
                    value: s.id || s._id || `subservice-${index}`,
                    label: s.title,
                    duration: s.duration,
                    currency: s.currency,
                    price:
                      typeof s.price === 'string'
                        ? parseFloat(s.price.replace(/[₦,]/g, ''))
                        : s.price,
                  })) || []
                }
                onChange={() => {}}
                onEdit={() => {}}
              />
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
