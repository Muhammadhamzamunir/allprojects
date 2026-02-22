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
export default function Blogs() {
  const responsive = {
    desktop: {
      breakpoint: { max: 3000, min: 1024 },
      items: 3,
      slidesToSlide: 3 // optional, default to 1.
    },
    tablet: {
      breakpoint: { max: 1024, min: 464 },
      items: 3,
      slidesToSlide: 3 // optional, default to 1.
    },
    mobile: {
      breakpoint: { max: 464, min: 0 },
      items: 1,
      slidesToSlide: 1 // optional, default to 1.
    }
  };
  return (
    <div data-aos="fade-down" >
      <div className="bg-secondary bg-cover bg-right bg-no-repeat mb-5 pt-10" style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)),url(${Blogs_bg})` }}>
        <div  className="flex flex-col items-start justify-between md:flex-row sm:px-6 inner-cont">
          <div className='w-1/5'>
            <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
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
          <div className='text-lg text-gray-200 font-light pt-2'>
            <p>
              Explore our Blogs at Alpine Architect. Delve into insightful content offering a unique perspective on design, trends, and industry updates. Immerse yourself in a world where each read enhances your connection with our architectural vision.
            </p>
          </div>
        </div>
        <div className="md:w-full w-[80%] m-auto">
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
    <div className='w-[340px] h-[190px]'>
      <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full' loading='lazy' />
    </div>
    <div className='w-[340px] h-[190px]'>
      <img src={BlogsSliderIMG2} alt="" className='object-cover w-full h-full' loading='lazy' />
    </div>
    <div className='w-[340px] h-[190px]'>
      <img src={BlogsSliderIMG3} alt="" className='object-cover w-full h-full' loading='lazy' />
    </div>
    <div className='w-[340px] h-[190px]'>
      <img src={BlogsSliderIMG1} alt="" className='object-cover w-full h-full' loading='lazy' />
    </div>
  </Carousel>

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
