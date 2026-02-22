import ProfessionalProfileCard from '../../modules/molecules/professionalProfileCard';
import MetricCard from '../../modules/molecules/metricCard';
import { SubscriptionBadge } from '../../modules/molecules/tableCells';
import Gallery from '../../components/client/professionalDetail/gallery';
import Ratting from '../../components/admin/professionalDetail/ratting';
import Reviews from '../../components/admin/professionalDetail/reviews';
import Services from '../../components/client/professionalDetail/services';
import LocationMap from '../../components/admin/professionalDetail/locationMap';
import { useGetAdminProfessionalByIdQuery } from '../../store/api/admin/professionalApi';
import { useParams } from 'react-router-dom';
import { useState, useEffect } from 'react';
import Loader from '../../modules/atoms/loader';
import { getColSpanClass } from '../../utils/gridUtils';
export default function ProfessionalDetails() {
  const { id } = useParams();
  const [professionalData, setProfessionalData] = useState();
  const { data, isLoading, error } = useGetAdminProfessionalByIdQuery(id);

  useEffect(() => {
    if (data) {
      setProfessionalData(data?.data);
    }
  }, [data]);

  if (isLoading) {
    return (
      <div className="flex justify-center items-center h-screen">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <>
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="col-span-1 lg:col-span-4">
          <ProfessionalProfileCard data={professionalData} />
        </div>

        <div className="col-span-1 lg:col-span-8">
          <div className="grid grid-cols-1 gap-6 lg:grid-cols-12 h-full">
            <MetricCard
              key={1}
              title="Total Earnings"
              value="₦ 4500"
              subtitle={'Total earnings from all bookings'}
              iconClassName="flex! text-black"
              variant="accent"
              link="/admin/bookings"
              className={`min-h-auto! h-full ${getColSpanClass(9)} cursor-default!`}
            />
            <div className={` ${getColSpanClass(3)}`}>
              <div className="h-full bg-[#E6EDED] text-[#0A2E2E] p-4 rounded-[28px] flex flex-col items-center justify-between">
                <p className="text-[22px] font-medium tracking-[-0.03em] mt-2">
                  Subscription Status
                </p>
                <div>
                  {' '}
                  <SubscriptionBadge
                    label={professionalData?.subscription?.status}
                    className="py-3 px-10"
                  />
                </div>
              </div>
            </div>

            <MetricCard
              key={3}
              title="Today's Bookings"
              value={professionalData?.bookingStats?.todaysBookings}
              subtitle={'Booking by clients'}
              iconClassName="hidden! text-black"
              variant="primary"
              link="/admin/bookings"
              className={`min-h-auto! h-full ${getColSpanClass(4)} cursor-default!`}
            />
            <MetricCard
              key={2}
              title="Total Bookings"
              value={professionalData?.bookingStats?.totalBookings}
              subtitle={'Booking by clients'}
              iconClassName="flex! text-black"
              variant="accent"
              link="/admin/bookings"
              className={`min-h-auto! h-full ${getColSpanClass(8)} cursor-default!`}
            />
          </div>
        </div>
      </div>
      <div className="mt-8 space-y-8">
        <Gallery gallery={professionalData?.profile?.portfolio} />
        <Ratting rating={professionalData?.reviewStats} />
        <Services categories={professionalData?.categories} forBooking={false}/>
        <Reviews reviews={professionalData?.reviews} />

        <div>
          <div className="font-outfit">
            <h3 className="text-2xl font-outfit font-bold text-[#2E2E2E]">
              About this professional
            </h3>
            <p className="mt-3 text-sm leading-6 font-light text-[#424242]">
              {professionalData?.profile?.about}
            </p>
          </div>
        </div>
        <LocationMap
          location={professionalData?.profile?.location}
          professionalName={professionalData?.name}
        />
      </div>
    </>
  );
}
