import React, { useState } from 'react';
import ClientProfileCard from '../../modules/molecules/clientProfileCard';
import MetricCard from '../../modules/molecules/metricCard';
import { useParams } from 'react-router-dom';
import Loader from '../../modules/atoms/loader';
import { useGetClientByIdQuery } from '../../store/api/admin/clientApi';
import LocationMap from '../../components/admin/professionalDetail/locationMap';
import { getColSpanClass } from '../../utils/gridUtils';
export default function ClientDetails() {
  const { id } = useParams();
  const { data: client, isFetching } = useGetClientByIdQuery({ id });
  if (isFetching)
    return (
      <div className="flex justify-center items-center h-full">
        <Loader fullPage size={48} color="#004C4C" />
      </div>
    );

  return (
    <div className="space-y-6">
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="col-span-1 lg:col-span-8">
          <ClientProfileCard data={client?.data} />
        </div>

        <div className="col-span-1 lg:col-span-4">
          <MetricCard
            key={1}
            title="Active Bookings"
            value="0"
            subtitle="Currently active"
            iconClassName="hidden! text-black"
            variant="primary"
            link="/admin/bookings"
            className={`min-h-auto! h-full ${getColSpanClass(6)} cursor-default!`}
          />
        </div>
      </div>
      <div></div>
      <div>
        <LocationMap
          location={client?.data?.profile?.workAddress}
          professionalName={client?.data?.name}
        />
      </div>
    </div>
  );
}
