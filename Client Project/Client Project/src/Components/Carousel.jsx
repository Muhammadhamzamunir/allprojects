import React from 'react';
import Slider from 'react-slick';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import BlogsSliderIMG1 from '../assets/images/webpi (4).png';
import BlogsSliderIMG2 from '../assets/images/webpi (2).png';
import BlogsSliderIMG3 from '../assets/images/webpi (3).png';
import './Carousel.css';
import { IoArrowForwardCircleOutline } from "react-icons/io5";
export default function Carousel_Diversity() {
  const settings = {
    dots: false,
    infinite: false,
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 1,

    arrows: true,
    autoplay: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  };

  return (
    <div className='mt-6 z-0 relative'>
      <h1 className='font-audiowide text-2xl md:text-3xl uppercase mr-4 relative z-10'>Project diversity</h1>
      <p className='font-light leading-loose tracking-wider relative z-0'>"Discover Our Passion for Creating Timeless and Innovative Designs"</p>

      <Slider {...settings}>
        <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]   relative group'>
          <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
          <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
            <h2 className='ml-2'>MAGNUM</h2>
            <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
          </div>

        </div>
        <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
          <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
          <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
            <h2 className='ml-2'>MAGNUM</h2>
            <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
          </div>

        </div>
        <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
          <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
          <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
            <h2 className='ml-2'>MAGNUM</h2>
            <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
          </div>

        </div>
        <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
          <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
          <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
            <h2 className='ml-2'>MAGNUM</h2>
            <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
          </div>

        </div>
      </Slider>

    </div>
  );
}
