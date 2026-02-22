import Button from '../../../modules/atoms/button';
import GoldStar from '../../svgIcons/goldStar';
import { useState, useMemo, useEffect, useRef } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Mousewheel } from 'swiper/modules';
import 'swiper/css';
import Arrow3 from '../../svgIcons/arrow3';
import { formatPrice, getServicePrice } from '../../../utils/currencyUtils';
import { formatDuration } from '../../../utils/durationUtils';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { useNavigate } from 'react-router-dom';
import { selectSelectedServices } from '../../../store/slices/clientBookingSlice';
import SubserviceSelectionModal from '../cart/subserviceSelectionModal';

export default function Services({
  categories = [],
  onAddService,
  onRemoveService,
  onBookService,
  forBooking = true,
}) {
  const [activeCategory, setActiveCategory] = useState(categories[0]?._id);
  const [showSubserviceModal, setShowSubserviceModal] = useState(false);
  const [serviceForSubserviceModal, setServiceForSubserviceModal] = useState(null);
  const swiperRef = useRef(null);
  const [isBeginning, setIsBeginning] = useState(true);
  const [isEnd, setIsEnd] = useState(false);
  const currentUser = useSelector(selectCurrentUser);
  const selectedServices = useSelector(selectSelectedServices);
  const navigate = useNavigate();
  const activeCategoryServices = useMemo(
    () => categories.find(category => category._id === activeCategory)?.services,
    [categories, activeCategory]
  );

  useEffect(() => {
    setActiveCategory(categories[0]?._id);
  }, [categories]);

  const handleNext = () => {
    if (swiperRef.current) {
      swiperRef.current.slideNext();
    }
  };

  const handlePrev = () => {
    if (swiperRef.current) {
      swiperRef.current.slidePrev();
    }
  };

  const handleSlideChange = swiper => {
    setIsBeginning(swiper.isBeginning);
    setIsEnd(swiper.isEnd);
  };

  const handleBookService = (e, service) => {
    e.stopPropagation();
    if (!currentUser) {
      localStorage.setItem('redirect_url', window.location.pathname);
      navigate('/login');
      return;
    }
    if (onAddService) {
      onAddService(service);
    } else if (onBookService) {
      onBookService(service);
    }
  };
  const isServiceInCart = service => {
    if (selectedServices.length === 0) return false;

    const serviceId = service._id || service.id;
    const foundItem = selectedServices.find(item => {
      const itemServiceId = item.service._id || item.service.id;
      return String(itemServiceId) === String(serviceId);
    });

    return !!foundItem;
  };

  return (
    <div>
      {categories?.length > 0 && (
        <div className="relative">
          <Swiper
            onSwiper={swiper => {
              swiperRef.current = swiper;
              setIsBeginning(swiper.isBeginning);
              setIsEnd(swiper.isEnd);
            }}
            onSlideChange={handleSlideChange}
            modules={[Mousewheel]}
            spaceBetween={12}
            slidesPerView="auto"
            mousewheel={{
              forceToAxis: true,
              sensitivity: 1,
              releaseOnEdges: true,
            }}
            className="category-swiper"
          >
            {categories.map(category => {
              const isActive = activeCategory === category?._id;
              return (
                <SwiperSlide key={category?._id} style={{ width: 'auto' }}>
                  <button
                    type="button"
                    onClick={() => setActiveCategory(category?._id)}
                    className={`rounded-full px-3 sm:px-4 md:px-5 py-1.5 sm:py-2 text-xs sm:text-sm font-medium transition cursor-pointer whitespace-nowrap ${
                      isActive
                        ? 'bg-[#AD971F] text-white'
                        : 'bg-[#F0F1F3] text-[#565A73] font-normal'
                    }`}
                  >
                    {category?.name.charAt(0).toUpperCase() + category?.name.slice(1)}
                  </button>
                </SwiperSlide>
              );
            })}
          </Swiper>

          {/* Navigation Buttons */}
          {categories.length > 3 && (
            <>
              {!isBeginning && (
                <button
                  onClick={handlePrev}
                  className="absolute left-0 top-1/2 -translate-y-1/2 z-20 w-8 h-8 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg hover:bg-[#003333] transition-all"
                  aria-label="Previous"
                >
                  <Arrow3 className="w-3 h-3 text-white rotate-225" />
                </button>
              )}
              {!isEnd && (
                <button
                  onClick={handleNext}
                  className="absolute right-0 top-1/2 -translate-y-1/2 z-20 w-8 h-8 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg hover:bg-[#003333] transition-all"
                  aria-label="Next"
                >
                  <Arrow3 className="w-3 h-3 text-white rotate-45" />
                </button>
              )}
            </>
          )}
        </div>
      )}

      {categories?.length > 0 && (
        <div className="space-y-4 mt-5">
          {activeCategoryServices?.length > 0 ? (
            <div>
              {activeCategoryServices.map(service => {
                // Check if this service is in cart
                const isInCart = isServiceInCart ? isServiceInCart(service) : false;

                return (
                  <div
                    key={service?._id}
                    className="flex flex-col sm:flex-row flex-wrap items-start sm:items-center justify-between gap-3 sm:gap-4 rounded-[14px] border border-[#E4E4E4] bg-white px-3 sm:px-5 py-3 sm:py-4 mb-4"
                    onClick={() => {
                      if (!forBooking) {
                        setServiceForSubserviceModal(service);
                        setShowSubserviceModal(true);
                      }
                    }}
                  >
                    <div className="flex items-center gap-3 sm:gap-4 flex-1 w-full sm:w-auto min-w-0">
                      <div className="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 shrink-0">
                        <img
                          src={service.featureImage}
                          alt={service.title}
                          className="w-full h-full rounded-md object-cover"
                          loading="lazy"
                          onError={e => {
                            e.target.src = '/dummyService.png';
                          }}
                        />
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-[16px] sm:text-[18px] md:text-[22px] font-medium text-[#2E2E2E] font-outfit line-clamp-2 sm:truncate">
                          {service.title}
                        </p>
                        {service.rating && (
                          <div className="flex items-center gap-1 mt-1">
                            <GoldStar className="w-3 h-3 sm:w-4 sm:h-4 text-[#AD971F]" />
                            <span className="text-[#2E2E2E] text-xs sm:text-sm font-outfit">
                              {Number(service.rating).toFixed(1)} (
                              {service.total_number_of_reviews || 0})
                            </span>
                          </div>
                        )}
                        <p className="text-xs sm:text-sm font-medium text-[#888888] mt-1 font-outfit">
                          {formatDuration(service.duration)}
                        </p>
                      </div>
                    </div>

                    <div className="flex items-center sm:items-end justify-between sm:justify-end flex-row sm:flex-col gap-3 sm:gap-4 w-full sm:w-auto">
                      <div className="text-left sm:text-right">
                        <p className="text-[16px] sm:text-[18px] md:text-[22px] font-semibold text-[#004D4D] font-outfit">
                          {getServicePrice(service)}
                        </p>
                      </div>

                      {/* Add/Remove Button or Book Now */}
                      {forBooking &&
                        (onAddService ? (
                          // Inside modal - show selection state (only one service allowed)
                          isInCart ? (
                            <button
                              type="button"
                              onClick={() => onRemoveService(service, null)}
                              className="w-12 h-8 sm:w-16 sm:h-10 flex items-center justify-center border border-[#004D4D] rounded-lg text-[#004D4D] hover:bg-[#004D4D]/10 transition-colors font-normal text-2xl sm:text-3xl cursor-pointer shrink-0"
                              onMouseDown={e => e.stopPropagation()}
                              // onClickCapture={e => e.stopPropagation()}
                              aria-label="Remove"
                            >
                              −
                            </button>
                          ) : (
                            <button
                              type="button"
                              onClick={() => onAddService(service)}
                              className="w-12 h-8 sm:w-16 sm:h-10 flex items-center justify-center border border-[#004D4D] rounded-lg text-[#004D4D] hover:bg-[#004D4D]/10 transition-colors font-normal text-2xl sm:text-3xl cursor-pointer shrink-0"
                              onMouseDown={e => e.stopPropagation()}
                              // onClickCapture={e => e.stopPropagation()}
                              aria-label="Add to booking"
                            >
                              +
                            </button>
                          )
                        ) : (
                          // Outside modal - show Book Now button
                          <Button
                            type="button"
                            variant="outline"
                            size="md"
                            className="px-3 sm:px-4 text-xs sm:text-sm shrink-0"
                            onClick={e => handleBookService(e, service)}
                          >
                            Book Now
                          </Button>
                        ))}
                    </div>
                  </div>
                );
              })}
            </div>
          ) : (
            <div className="text-center py-8 sm:py-10 text-[#1C1C1C] font-outfit font-medium text-base sm:text-lg md:text-xl rounded-[14px] border border-[#E4E4E4] bg-white mt-8 sm:mt-16 max-w-[800px] mx-auto px-4">
              No services found in this category
            </div>
          )}
        </div>
      )}
      {/* Subservice view-only modal for non-booking context */}
      {!forBooking && showSubserviceModal && serviceForSubserviceModal && (
        <SubserviceSelectionModal
          service={serviceForSubserviceModal}
          onClose={() => {
            setShowSubserviceModal(false);
            setServiceForSubserviceModal(null);
          }}
          showAddButton={false}
        />
      )}
    </div>
  );
}
