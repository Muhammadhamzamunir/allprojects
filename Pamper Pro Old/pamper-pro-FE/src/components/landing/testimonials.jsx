import React from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import { testimonials } from '../../data/testimonials';
import { TextSlot, BlockSlot } from '../../modules/molecules/motionSlots';

export const Testimonials = () => {
  return (
    <div className="relative w-full min-h-[707px] bg-white overflow-hidden ">
      <div className="top-6 right-[-203px] w-[868px] h-[925px] bg-[#1c55e00a] rounded-[434px/462.38px] absolute rotate-180" />
      <div className="hidden lg:block top-6 right-[-265px] w-[806px] h-[859px] bg-[#004c4c] rounded-[403px/429.35px] absolute rotate-180" />

      <div className="flex flex-col w-full items-start gap-14 pl-4 sm:pl-6 md:pl-8 lg:pl-12 py-8 sm:py-10 lg:pb-16 lg:pt-12">
        <header className="inline-flex flex-col items-start justify-center gap-8 relative flex-[0_0_auto]">
          <div className="flex flex-col items-start gap-4 relative flex-[0_0_auto]">
            <TextSlot>
              <p className="text-[#004D4D] font-inter font-medium text-xs sm:text-sm md:text-[14px] leading-[1.429em] tracking-[0.06em] uppercase">
                TESTIMONIAL
              </p>
            </TextSlot>

            <TextSlot>
              <h1 className="relative text-[#A4A4A4] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em] w-full mb-4 ">
                <span className="text-[#111111] tracking-[-3.28px]">Client's </span>
                <span className="text-[#a4a4a4] tracking-[-3.28px]">
                  Success <br />
                  Stories
                </span>
              </h1>
            </TextSlot>
          </div>
        </header>

        <div className="inline-flex items-start lg:gap-8 gap-4 relative swiper-nav ">
          <div className="swiper-button-prev relative! lg:h-6! h-4! text-[#004D4D]! font-extrabold!" />
          <div className="swiper-button-next relative! lg:h-6! h-4! text-[#004D4D]!  font-extrabold!" />
        </div>

        <Swiper
          modules={[Navigation]}
          navigation={{
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
          }}
          spaceBetween={30}
          slidesPerView={1.2}
          breakpoints={{
            768: { slidesPerView: 2.2 },
            1024: { slidesPerView: 3.1 },
          }}
          className="w-full "
        >
          {testimonials.map(testimonial => (
            <SwiperSlide key={testimonial.id} virtualIndex={testimonial.id - 1}>
              <BlockSlot className="flex flex-col items-start gap-6 p-10 bg-[#f3f3f3] rounded-xl shadow-[0px_0px_20px_#0000000d] h-full">
                <blockquote className="text-[#1E1E1E] text-lg leading-7 font-outfit font-normal text-[18px] ">
                  &#34;{testimonial.quote}&#34;
                </blockquote>
                <div className="flex items-center gap-[15px] w-full">
                  <img
                    className="w-[50px] h-[50px] rounded-full object-cover"
                    alt={`${testimonial.name} profile`}
                    src={testimonial.image}
                  />
                  <div className="flex flex-col">
                    <p className="text-[#004c4c] text-xl font-bold">{testimonial.name}</p>
                    <p className="text-[#555555] text-base font-medium">{testimonial.role}</p>
                  </div>
                </div>
              </BlockSlot>
            </SwiperSlide>
          ))}
        </Swiper>
      </div>
    </div>
  );
};
