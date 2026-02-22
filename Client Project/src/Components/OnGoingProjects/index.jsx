import React from 'react';
// 
import Button from '../Button';
import 'react-multi-carousel/lib/styles.css';
import './index.css';
import Carousel from 'react-multi-carousel';
import GallerySliderIMG1 from '../../assets/images/GallerySliderIMG1.png';
import GallerySliderIMG2 from '../../assets/images/GallerySliderIMG2.png';
import GallerySliderIMG3 from '../../assets/images/GallerySliderIMG3.png';
import OnGoingProject_bg from '../../assets/images/OnGoingProject_bg.png';
import { Link } from 'react-router-dom';
export default function OnGoingProjects() {


  const responsive = {
    desktop: {
      breakpoint: { max: 3000, min: 1024 },
      items: 1,
      slidesToSlide: 1 // optional, default to 1.
    },
    tablet: {
      breakpoint: { max: 1024, min: 464 },
      items: 2,
      slidesToSlide: 2 // optional, default to 1.
    },
    mobile: {
      breakpoint: { max: 464, min: 0 },
      items: 1,
      slidesToSlide: 1 // optional, default to 1.
    }
  };
  return (
    <div className="bg-secondary bg-cover bg-left bg-no-repeat" style={{ backgroundImage: `url(${OnGoingProject_bg})`, backgroundSize: 'auto', backgroundPosition: 'left' }}>
      <div className=" .inner-cont is-flex flex-wrap lg:pl-20 pt-10 pb-20" >
        <div data-aos="slide-down" className='w-full md:w-[40%] flex flex-col p-3 md:gap-y-16 '>
          <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase ">
            Ongoing Projects
          </h2>
          <div className="max-w-md mx-auto text-lg text-gray-200 md:text-xl md:max-w-3xl leading-10 font-light tracking-tight mb-4">
            <p>
              "Beyond Walls: Architectural Facades as Statements of Style and Substance."
            </p>
          </div>
          <div className="md:text-left mt-4 md:mt-0 btn-fix">
          <Link to="/on-going-project-list"> <Button text={"View All"} /></Link>
          </div>
        </div>

        <div className=" w-full md:w-[60%]" >
          <div className="slider-wrapper">

          <Carousel
  swipeable={true}
  draggable={true}
  showDots={false}
  responsive={responsive}
  keyBoardControl={true}
  customTransition="all .5"
  transitionDuration={500}
  containerClass="carousel-container"
>
  <div className="w-[598px] h-[336px]">
    <img src={GallerySliderIMG1} alt="" className="w-[598px] h-[336px] object-cover" />
  </div>
  <div className="w-[598px] h-[336px]">
    <img src={GallerySliderIMG2} alt="" className="w-[598px] h-[336px] object-cover" />
  </div>
  <div className="w-[598px] h-[336px]">
    <img src={GallerySliderIMG2} alt="" className="w-[598px] h-[336px] object-cover" />
  </div>
  <div className="w-[598px] h-[336px]">
    <img src={GallerySliderIMG1} alt="" className="w-[598px] h-[336px] object-cover" />
  </div>
</Carousel>

            <div className="flex justify-end  btm-btn pt-7">
              <Link to="/on-going-project-list"> <Button text={"View All"} /></Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
