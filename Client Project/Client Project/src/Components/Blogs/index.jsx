import React from 'react';
import './index.css';
import Button from '../Button';
import Carousel from 'react-multi-carousel';
import 'react-multi-carousel/lib/styles.css';
import BlogsSliderIMG1 from '../../assets/images/webpi (4).png';
import BlogsSliderIMG2 from '../../assets/images/webpi (2).png';
import BlogsSliderIMG3 from '../../assets/images/webpi (3).png';
import Blogs_bg from '../../assets/images/bg.png';
import { Link } from 'react-router-dom';
import { IoArrowForwardCircleOutline } from "react-icons/io5";
import Slider from 'react-slick';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
export default function Blogs() {
  const responsive = {
    desktop: {
      breakpoint: { max: 3000, min: 1024 },
      items: 3,
      slidesToSlide: 3 // optional, default to 1.
    },
    tablet: {
      breakpoint: { max: 1024, min: 464 },
      items: 1,
      slidesToSlide: 1 // optional, default to 1.
    },
    mobile: {
      breakpoint: { max: 464, min: 0 },
      items: 1,
      slidesToSlide: 1, // optional, default to 1.
      partialVisibilityGutter: 5 // Adjust this value to ensure images don't overlap
    }
  };
  const settings = {
    dots: false,
    infinite: false,
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 1,

    arrows: false,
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
    <div data-aos="fade-down" >
      <div className="bg-secondary pt-4 bg-cover bg-left bg-no-repeat" style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.7)),url(${Blogs_bg})`, backgroundSize: 'auto', backgroundPosition: 'right' }}>
        <div className="flex flex-col items-start justify-between md:flex-row sm:px-6 inner-cont">
          <div className='w-1/5'>
            <h2 className="text-3xl  custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
              Blogs
            </h2>
          </div>
          <div className="w-4/5 ">
            <div className="md:text-right mt-4 md:mt-0 btn-fix">
              <Link to="/blogs"> <Button text={"View All"} /></Link>
            </div>
          </div>
        </div>
        <div className="sm:px-6 inner-cont">
          <div className='text-lg text-gray-200 font-light py-4 pb-4 '>
            <p>
              Explore our Blogs at Alpine Architect. Delve into insightful content offering a unique perspective on design, trends, and industry updates. Immerse yourself in a world where each read enhances your connection with our architectural vision.
            </p>
          </div>

          <Slider {...settings}>
            <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]   relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={26} /></span>
              </div>

            </div>
            <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                <h2 className='ml-2 '>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={26} /></span>
              </div>

            </div>
            <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={26} /></span>
              </div>

            </div>
            <div className='w-full lg:w-[32%] h-[190px] lg:h-[203px]  relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={26} /></span>
              </div>

            </div>
          </Slider>
          {/* <Carousel
            swipeable={true}
            draggable={true}
            showDots={false}
            responsive={responsive}
            keyBoardControl={true}
            customTransition="all .5"
            transitionDuration={500}
            containerClass="carousel-container"
          >
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG2} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG3} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
            <div className='w-full lg:w-[345px] h-[190px] relative group'>
              <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
              <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                 <h2 className='ml-2'>MAGNUM</h2>
                <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
              </div>

            </div>
          </Carousel> */}

          <div className="flex justify-end btm-btn pt-7">
            <Link to="/blogs">
              <Button text={"View All"} />
            </Link>
          </div>
        </div>

      </div>
    </div>
  )
}
