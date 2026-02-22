import React, { useMemo, useRef, useState } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Mousewheel } from 'swiper/modules';
import 'swiper/css';
import Arrow3 from '../../svgIcons/arrow3';
import { useGetMainServicesQuery } from '../../../store/api/public/publicApi';
import Loader from '../../../modules/atoms/loader';

export default function ServiceCategories({ onCategoryClick, activeCategory }) {
  const { data: mainServicesData, isLoading } = useGetMainServicesQuery();
  const swiperRef = useRef(null);
  const [isBeginning, setIsBeginning] = useState(true);
  const [isEnd, setIsEnd] = useState(false);
  const [canScroll, setCanScroll] = useState(false);
  
  const services = useMemo(() => {
    if (!mainServicesData?.data) return [];
    
    return mainServicesData.data.map(service => ({
      _id: service._id,
      name: service.name,
      iconUrl: service.icon || '',
    }));
  }, [mainServicesData]);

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
    // Check if swiper can scroll (has more items than visible)
    const totalSlides = swiper.slides?.length || 0;
    const visibleSlides = swiper.slidesPerViewDynamic ? swiper.slidesPerViewDynamic() : swiper.params.slidesPerView;
    setCanScroll(totalSlides > visibleSlides);
  };

  if (isLoading) {
    return (
      <div className="flex justify-center py-10">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  if (!services.length) {
    return null;
  }

  return (
    <div className="relative">
      <Swiper
        onSwiper={swiper => {
          swiperRef.current = swiper;
          setIsBeginning(swiper.isBeginning);
          setIsEnd(swiper.isEnd);
          // Check if swiper can scroll (has more items than visible)
          const totalSlides = swiper.slides?.length || 0;
          const visibleSlides = swiper.slidesPerViewDynamic ? swiper.slidesPerViewDynamic() : swiper.params.slidesPerView;
          setCanScroll(totalSlides > visibleSlides);
        }}
        onSlideChange={handleSlideChange}
        modules={[Mousewheel]}
        spaceBetween={10.738}
        slidesPerView="auto"
        mousewheel={{
          forceToAxis: true,
          sensitivity: 1,
          releaseOnEdges: true,
        }}
        className="service-categories-swiper"
        breakpoints={{
          0: {
            slidesPerView: 2,
          },
          640: {
            slidesPerView: 3,
          },
          1024: {
            slidesPerView: 4,
          },
          1280: {
            slidesPerView: 6,
          },
        }}
      >
        {services.map(service => {
          const isActive = activeCategory === service._id;
          
          const handleClick = () => {
            if (isActive) {
              onCategoryClick?.(null);
            } else {
              onCategoryClick?.(service._id);
            }
          };
          
          return (
            <SwiperSlide key={service._id} style={{ width: 'auto' }}>
              <button
                onClick={handleClick}
                className={`cursor-pointer group w-full flex flex-col items-center justify-center gap-[10.738px] h-[110px] p-[21.477px] rounded-[10.738px] min-w-[120px] hover:bg-[#004D4D] transition-colors ${
                  isActive ? 'bg-[#004D4D] text-white' : 'text-[#1C1C1C] bg-[#F5F5F5]'
                }`}
              >
                <span className={`text-[37.585px] group-hover:text-white! transition-colors ${isActive ? 'text-white!' : ''}`}>
                  {service.iconUrl && (
                    <img 
                      src={service.iconUrl} 
                      alt={service.name}
                      className="h-8 w-8 object-contain transition-colors"
                    />
                  )}
                </span>
                <p className={`text-[12.081px] text-center font-normal group-hover:text-white! transition-colors ${isActive ? 'text-white!' : 'text-[#1C1C1C]'}`}>
                  {service.name}
                </p>
              </button>
            </SwiperSlide>
          );
        })}
      </Swiper>

      {/* Custom Navigation Buttons */}
      {canScroll && (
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
  );
}
