import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { useGetClientProfessionalByIdQuery } from '../../store/api/client/professionalApi';
import { resetBookingFlow } from '../../store/slices/clientBookingSlice';
import ProfessionalProfileCard from '../../modules/molecules/professionalProfileCard';
import Gallery from '../../components/client/professionalDetail/gallery';
import Rating from '../../components/client/professionalDetail/rating';
import Services from '../../components/client/professionalDetail/services';
import Reviews from '../../components/client/professionalDetail/reviews';
import LocationMap from '../../components/admin/professionalDetail/locationMap';
import Loader from '../../modules/atoms/loader';
import CartModal from '../../components/client/cart/cartModal';
import {useSelector} from 'react-redux';
import { selectCurrentUser } from '../../store/slices/authSlice';
export default function ClientProfessionalDetail() {
  const { id } = useParams();
  const navigate = useNavigate();
  const dispatch = useDispatch();

  const user = useSelector(selectCurrentUser);
  const [isBookingModalOpen, setIsBookingModalOpen] = useState(false);
  const [initialService, setInitialService] = useState(null);
  const { data: { data: professionalData } = {}, isLoading } =
    useGetClientProfessionalByIdQuery({id,userId: user?._id},{
      skip: !user?._id,
    });

  const breadcrumbs = [
    { id: 1, name: 'Home', path: '/client' },
    { id: 2, name: professionalData?.name || 'Professional', path: null },
  ];

  useEffect(() => {
    return () => {
      dispatch(resetBookingFlow());
    };
  }, [dispatch]);

  if (isLoading) {
    return (
      <div className="flex justify-center items-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="bg-[#FFFFFF] min-h-screen w-full">
      <div>
        {/* Breadcrumbs */}
        <div className="flex items-center gap-2 text-sm text-[#7D7D7D] font-outfit mb-6">
          {breadcrumbs.map((breadcrumb, index) => (
            <React.Fragment key={breadcrumb.id}>
              {breadcrumb.path ? (
                <button
                  onClick={() => navigate(breadcrumb.path)}
                  className="font-normal text-[#1C1C1C] cursor-pointer hover:underline"
                >
                  {breadcrumb.name}
                </button>
              ) : (
                <span className="font-normal text-[#7D7D7D] cursor-default">
                  {breadcrumb.name}
                </span>
              )}
              {index < breadcrumbs.length - 1 && <span>{'>'}</span>}
            </React.Fragment>
          ))}
        </div>
      </div>
      <div className="">
        <div className="flex flex-col-reverse lg:flex-row gap-8">
          <div className="flex-1 min-w-0">
            <div className="space-y-8">
            {professionalData?.profile?.portfolio?.length > 0 && (
              <Gallery gallery={professionalData?.profile?.portfolio} />
            )}

            {professionalData?.reviewStats && <Rating rating={professionalData?.reviewStats} />}

            {professionalData?.categories?.length > 0 && (
              <Services
                categories={professionalData?.categories}
                onBookService={service => {
                  setInitialService(service);
                  setIsBookingModalOpen(true);
                }}
              />
            )}

            {professionalData?.reviews && <Reviews reviews={professionalData?.reviews} />}

            {professionalData?.profile?.about && (
              <div>
                <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-6">
                  About this professional
                </h2>
                <p className="text-[#424242] text-base leading-6 font-outfit font-normal">
                  {professionalData?.profile?.about}
                </p>
              </div>
            )}

            {professionalData?.profile?.location && (
              <div>
                <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-6">Location</h2>
                <LocationMap
                  location={professionalData?.profile?.location}
                  professionalName={professionalData?.name}
                />
              </div>
            )}
            </div>
          </div>
          <div className="w-full lg:w-[400px] lg:shrink-0 lg:sticky lg:top-6 lg:self-start">
            <ProfessionalProfileCard data={professionalData} showToggle={true} isClient={true} />
          </div>
        </div>
      </div>
      {isBookingModalOpen && (
        <CartModal
          isOpen={isBookingModalOpen}
          onClose={() => {
            setIsBookingModalOpen(false);
            setInitialService(null);
          }}
          initialService={initialService}
          professionalId={id}
        />
      )}
    </div>
  );
}
