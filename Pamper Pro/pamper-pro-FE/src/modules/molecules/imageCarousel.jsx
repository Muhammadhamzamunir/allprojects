import React, { useRef } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import ArrowRightWhite from '../../components/svgIcons/arrowRightWhite';
import ArrowLeftWhite from '../../components/svgIcons/arrowLeftWhite';

/**
 * ImageCarousel Component - A reusable carousel component for images with optional text
 * @param {Array} slides - Array of slide objects with {image, title?, text?}
 * @param {string} className - Additional classes for the container
 * @param {boolean} showNavigation - Show navigation buttons (default: true)
 * @param {boolean} showPagination - Show pagination bullets (default: true)
 * @param {boolean} autoplay - Enable autoplay (default: true)
 * @param {number} autoplayDelay - Autoplay delay in ms (default: 5000)
 * @param {boolean} showGradient - Show gradient overlay (default: true)
 * @param {string} gradientColor - Gradient color (default: '#0a2e2e')
 * @param {string} bulletActiveColor - Active bullet color (default: '#3e7a7a')
 * @param {string} bulletInactiveColor - Inactive bullet color (default: '#9c9c9c')
 */
const ImageCarousel = ({
  slides = [
    {
      title: 'Verified & Reliable Every Step',
      image: '/auth/authImage1.jpg',
    },
    {
      title: 'Trusted Professionals',
      image: '/auth/authImage2.jpg',
    },
    {
      title: 'Quality Services',
      image: '/auth/authImage3.jpg',
    },
  ],
  className = '',
  showNavigation = true,
  showPagination = true,
  autoplay = true,
  autoplayDelay = 2000,
  showGradient = true,
  gradientColor = '#0a2e2e',
  bulletActiveColor = '#3e7a7a',
  bulletInactiveColor = '#9c9c9c',
}) => {
  const swiperRef = useRef(null);

  const handleNextSlide = () => {
    if (swiperRef.current) {
      swiperRef.current.slideNext();
    }
  };

  const handlePrevSlide = () => {
    if (swiperRef.current) {
      swiperRef.current.slidePrev();
    }
  };

  if (!slides || slides.length === 0) {
    return null;
  }

  return (
    <div className={`relative rounded-[28px] lg:max-w-[546px] overflow-hidden ${className}`}>
      <Swiper
        onSwiper={swiper => {
          swiperRef.current = swiper;
        }}
        modules={[Navigation, Pagination, Autoplay]}
        spaceBetween={0}
        slidesPerView={1}
        loop={true}
        pagination={showPagination ? { clickable: true } : false}
        autoplay={
          autoplay
            ? {
                delay: autoplayDelay,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
                reverseDirection: false,
              }
            : false
        }
        className="w-full h-full"
      >
        {slides.map((slide, index) => (
          <SwiperSlide key={index}>
            <div
              className="w-full h-full relative bg-cover bg-center bg-no-repeat"
              style={{ backgroundImage: `url(${slide.image})` }}
            >
              {/* Gradient Overlay */}
              {showGradient && (
                <div
                  className="absolute bottom-0 left-0 right-0 h-[60%]"
                  style={{
                    background: `linear-gradient(to top, ${gradientColor}, transparent)`,
                  }}
                />
              )}

              {/* Title and Text */}
              {(slide.title || slide.text) && (
                <div className="absolute bottom-24 left-6 right-6 z-10">
                  {slide.title && (
                    <h1 className="text-white font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-2">
                      {slide.title}
                    </h1>
                  )}
                  {slide.text && (
                    <p className="text-white text-lg sm:text-xl opacity-90">{slide.text}</p>
                  )}
                </div>
              )}

              {/* Navigation Buttons */}
              {showNavigation && (
                <>
                  <button
                    onClick={handleNextSlide}
                    className="absolute right-5 top-1/2 -translate-y-1/2 z-10 w-[34px] h-[22px] flex items-center justify-center hover:opacity-80 transition-opacity cursor-pointer"
                    aria-label="Next slide"
                  >
                    <ArrowRightWhite />
                  </button>

                  <button
                    onClick={handlePrevSlide}
                    className="absolute left-5 top-1/2 -translate-y-1/2 z-10 w-[34px] h-[22px] flex items-center justify-center hover:opacity-80 transition-opacity cursor-pointer"
                    aria-label="Previous slide"
                  >
                    <ArrowLeftWhite />
                  </button>
                </>
              )}
            </div>
          </SwiperSlide>
        ))}
      </Swiper>

      {/* Custom Pagination Styles */}
      {showPagination && (
        <style>{`
          .swiper-pagination-bullet {
            background: ${bulletInactiveColor} !important;
            opacity: 1 !important;
          }
          .swiper-pagination-bullet-active {
            background: ${bulletActiveColor} !important;
          }
        `}</style>
      )}
    </div>
  );
};

export default ImageCarousel;
