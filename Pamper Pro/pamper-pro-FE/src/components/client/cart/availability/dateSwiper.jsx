import React, { useState, useEffect, useRef, useCallback } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Mousewheel, Navigation } from 'swiper/modules';
import 'swiper/css';
import Arrow3 from '../../../svgIcons/arrow3';

const generateDates = (startDate, count = 30) => {
  const generatedDates = [];
  const baseDate = new Date(startDate);
  baseDate.setHours(0, 0, 0, 0);

  for (let i = 0; i < count; i++) {
    const date = new Date(baseDate);
    date.setDate(baseDate.getDate() + i);
    generatedDates.push(date);
  }
  return generatedDates;
};

const formatDateDisplay = date => {
  const day = date.getDate();
  const month = date.toLocaleDateString('en-US', { month: 'short' });
  return { day, month };
};

export default function DateSwiper({ selectedDate, onDateSelect, workingHours }) {
  const [dates, setDates] = useState([]);
  const swiperRef = useRef(null);
  const [isBeginning, setIsBeginning] = useState(true);
  const [isEnd, setIsEnd] = useState(false);

  useEffect(() => {
    const initialDates = generateDates(new Date(), 30);
    setDates(initialDates);
  }, []);

  const loadMoreDates = useCallback(() => {
    setDates(prev => {
      if (prev.length === 0) return prev;
      const lastDate = prev[prev.length - 1];
      const newDates = generateDates(lastDate, 31);
      return [...prev, ...newDates.slice(1)];
    });
  }, []);

  const handleSlideChange = useCallback(
    swiper => {
      setIsBeginning(swiper.isBeginning);
      setIsEnd(swiper.isEnd);

      if (swiper.slides.length - swiper.activeIndex <= 5) {
        loadMoreDates();
      }
    },
    [loadMoreDates]
  );

  useEffect(() => {
    if (swiperRef.current && dates.length > 0) {
      setTimeout(() => {
        if (swiperRef.current) {
          setIsBeginning(swiperRef.current.isBeginning);
          setIsEnd(swiperRef.current.isEnd);
        }
      }, 100);
    }
  }, [dates]);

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

  return (
    <div className="relative">
      <Swiper
        onSwiper={swiper => {
          swiperRef.current = swiper;
          setIsBeginning(swiper.isBeginning);
          setIsEnd(swiper.isEnd);
          setTimeout(() => {
            setIsBeginning(swiper.isBeginning);
            setIsEnd(swiper.isEnd);
          }, 50);
        }}
        onSlideChange={handleSlideChange}
        onReachEnd={loadMoreDates}
        onAfterInit={swiper => {
          setIsBeginning(swiper.isBeginning);
          setIsEnd(swiper.isEnd);
        }}
        modules={[Mousewheel, Navigation]}
        spaceBetween={12}
        breakpoints={{
          640: {
            spaceBetween: 16,
          },
          768: {
            spaceBetween: 20,
          },
          1024: {
            spaceBetween: 24,
          },
        }}
        slidesPerView="auto"
        mousewheel={{
          forceToAxis: true,
          sensitivity: 1,
          releaseOnEdges: false,
        }}
        className="date-swiper"
      >
        {dates.map((date, index) => {
          const dayName = date.toLocaleDateString('en-US', { weekday: 'long' });
          const dayWorkingHours = workingHours.find(
            wh => wh.day.toLowerCase() === dayName.toLowerCase()
          );
          const isClosed = !dayWorkingHours || !dayWorkingHours.isOpen;
          const isSelected = selectedDate && date.toDateString() === selectedDate.toDateString();
          const dateDisplay = formatDateDisplay(date);

          return (
            <SwiperSlide 
              key={`${date.getTime()}-${index}`} 
              className="!w-[60px] sm:!w-[70px] md:!w-[81px]"
            >
              <button
                type="button"
                onClick={() => {
                  if (!isClosed) {
                    onDateSelect(date);
                  }
                }}
                className={`w-[60px] h-[60px] sm:w-[70px] sm:h-[70px] md:w-[81px] md:h-[81px] flex flex-col items-center justify-center gap-1 sm:gap-2 md:gap-[10px] rounded-full transition-all ${
                  isClosed ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
                } ${isSelected ? 'bg-[#004D4D] text-[#FAFAFA]' : 'bg-[#F4F4F4] text-black'}`}
                disabled={isClosed}
              >
                <span
                  className={`text-xl sm:text-2xl md:text-[30px] font-outfit font-medium leading-[1.26] tracking-[-0.03em] text-center whitespace-pre-line ${
                    isSelected ? 'text-[#FAFAFA]' : 'text-black'
                  }`}
                >
                  {dateDisplay.day}
                  <p className="text-xs sm:text-sm md:text-[15px]">{dateDisplay.month}</p>
                </span>
              </button>
            </SwiperSlide>
          );
        })}
      </Swiper>

      {dates.length > 3 && (
        <>
          {!isBeginning && (
            <button
              onClick={handlePrev}
              className="absolute left-0 top-1/2 -translate-y-1/2 z-20 w-7 h-7 sm:w-8 sm:h-8 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg hover:bg-[#003333] transition-all"
              aria-label="Previous"
            >
              <Arrow3 className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white rotate-225" />
            </button>
          )}
          {!isEnd && (
            <button
              onClick={handleNext}
              className="absolute right-0 top-1/2 -translate-y-1/2 z-20 w-7 h-7 sm:w-8 sm:h-8 cursor-pointer flex items-center justify-center rounded-full bg-[#004D4D] shadow-lg hover:bg-[#003333] transition-all"
              aria-label="Next"
            >
              <Arrow3 className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white rotate-45" />
            </button>
          )}
        </>
      )}
    </div>
  );
}

