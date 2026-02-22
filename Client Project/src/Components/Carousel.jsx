import React from 'react';
import Slider from 'react-slick';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import BlogsSliderIMG1 from '../assets/images/webpi (4).png';
import BlogsSliderIMG2 from '../assets/images/webpi (2).png';
import BlogsSliderIMG3 from '../assets/images/webpi (3).png';
import './Carousel.css';

export default function Carousel_Diversity() {
  const settings = {
    dots: false,
    infinite: false,
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: false,
    arrows: true,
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
        <div className="w-[340px] h-[190px] md:mr-4">
          <img src={BlogsSliderIMG1} alt="" className="object-cover w-full h-full" loading="lazy" />
        </div>
        <div className="w-[340px] h-[190px] md:mr-4">
          <img src={BlogsSliderIMG2} alt="" className="object-cover w-full h-full" loading="lazy" />
        </div>
        <div className="w-[340px] h-[190px]">
          <img src={BlogsSliderIMG3} alt="" className="object-cover w-full h-full" loading="lazy" />
        </div>
        <div className="w-[340px] h-[190px]">
          <img src={BlogsSliderIMG3} alt="" className="object-cover w-full h-full" loading="lazy" />
        </div>
      </Slider>
     
    </div>
  );
}
