import React, { useRef, useState } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import DashboardProfessionalCard from '../../../modules/molecules/dashboardProfessionalCard';
import Arrow3 from '../../svgIcons/arrow3';

const ProfessionalCardsCarousel = ({
  professionals = [],
  onCardClick,
  slidesPerViewMobile = 1,
  slidesPerViewTablet = 2,
  slidesPerViewDesktop = 3,
  slidesPerViewLarge = 5,
  spaceBetween = 19,
  className = '',
}) => {
  const swiperRef = useRef(null);
  const [isBeginning, setIsBeginning] = useState(true);
  const [isEnd, setIsEnd] = useState(false);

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

  if (!professionals || professionals.length === 0) {
    return null;
  }

  return (
    <div className={`relative ${className}`}>
      <Swiper
        onSwiper={swiper => {
          swiperRef.current = swiper;
          setIsBeginning(swiper.isBeginning);
          setIsEnd(swiper.isEnd);
        }}
        onSlideChange={handleSlideChange}
        modules={[Navigation]}
        spaceBetween={spaceBetween}
        slidesPerView={slidesPerViewMobile}
        breakpoints={{
          640: {
            slidesPerView: slidesPerViewTablet,
          },
          1024: {
            slidesPerView: slidesPerViewDesktop,
          },
          1280: {
            slidesPerView: slidesPerViewLarge,
          },
        }}
        className="professional-cards-swiper"
      >
        {professionals.map(professional => (
          <SwiperSlide key={professional._id}>
            <DashboardProfessionalCard
              professional={professional}
              onCardClick={() => onCardClick?.(professional._id)}
            />
          </SwiperSlide>
        ))}
      </Swiper>

      {/* Custom Navigation Buttons - Left and Right */}
      {professionals.length > slidesPerViewLarge && (
        <>
          {!isBeginning && (
            <button
              onClick={handlePrev}
              className="absolute -left-3 top-1/2 -translate-y-1/2 z-20 w-16 h-16 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg border border-[#004D4D] hover:bg-[#003333] transition-all hover:scale-110"
              aria-label="Previous"
            >
              <Arrow3 className="w-4 h-4 text-white rotate-225" />
            </button>
          )}
          {!isEnd && (
            <button
              onClick={handleNext}
              className="absolute -right-3 top-1/2 -translate-y-1/2 z-20 w-16 h-16 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg border border-[#004D4D] hover:bg-[#003333] transition-all hover:scale-110"
              aria-label="Next"
            >
              <Arrow3 className="w-4 h-4 text-white rotate-45" />
            </button>
          )}
        </>
      )}
    </div>
  );
};

export default ProfessionalCardsCarousel;
