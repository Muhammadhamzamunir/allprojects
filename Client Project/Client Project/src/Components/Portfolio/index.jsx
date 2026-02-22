import React, { useEffect, useRef, useState } from 'react'
import './index.css'
import Button from '../Button'
import IMG1 from '../../assets/images/1.png';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { Link } from 'react-router-dom';
import { IoArrowForwardCircleOutline } from "react-icons/io5";
import GallerySliderIMG1 from '../../assets/images/GallerySliderIMG1.png';
import GallerySliderIMG2 from '../../assets/images/GallerySliderIMG2.png';
export default function Portfolio() {

  const leftscrollbar = useRef();

  useEffect(() => {
    if (window.innerWidth < 1000) {
      leftscrollbar.current.classList.remove('tab-list');
      leftscrollbar.current.classList.add('overflow-x-auto');
    }
    const handleResize = () => {

      if (window.innerWidth < 1000) {
        leftscrollbar.current.classList.remove('tab-list');
        leftscrollbar.current.classList.add('overflow-x-auto');
      } else {
        leftscrollbar.current.classList.add('tab-list');
        leftscrollbar.current.classList.remove('overflow-x-auto');
      }
    };

    window.addEventListener('resize', handleResize);
    return () => {
      window.removeEventListener('resize', handleResize);
    };
  }, []);


  const [activeCategory, setActiveCategory] = useState("RESIDENTIAL");

  const handleClick = (event) => {
    event.preventDefault();
    const category = event.target.textContent;
    setActiveCategory(category);
  };



  return (
    <div>
      <div className="outer-cont">
        <div className="  flex flex-col flex-wrap items-start justify-between md:flex-row sm:px-6  inner-cont" data-aos="fade-left">
          <div className='lg:w-1/5 w-full '   >
            <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
              Portfolio
            </h2>
          </div>
          <div className="  text-lg text-gray-200  md:text-xl  leading-10 font-light tracking-tight  w-full lg:w-[70%] md:mb-10  ">

            <p>
              At the heart of Alpine Architect lies a simple yet profound belief: architecture is not static. As society progresses, so too must our buildings and spaces. The firm places a premium on continuously upgrading its design ethos, always staying attuned to the shifting sands of societal needs, technological advancements, and aesthetic sensibilities.
            </p>
            <div className='btn-fix'>
              <Link to="/portfolio"> <Button text={" explore "} /></Link>

            </div>
          </div>

        </div>






        <div className="inner-cont flex flex-wrap ">

          <div data-aos="fade-right" className='lg:w-[20%] w-full mr-10 mt-3 '>
            <ul ref={leftscrollbar} className='tab-list flex lg:flex-col gap-y-4 whitespace-wrap text-xl lg:h-[552px] portfolio-links'>
              <li className={activeCategory === "RESIDENTIAL" ? "active" : ""}><a href="#" onClick={handleClick}>RESIDENTIAL</a></li>
              <li className={activeCategory === "COMMERCIAL" ? "active" : ""}><a href="#" onClick={handleClick}>COMMERCIAL</a></li>
              <li className={activeCategory === "HOSPITALITY" ? "active" : ""}><a href="#" onClick={handleClick}>HOSPITALITY</a></li>
              <li className={activeCategory === "INSTITUTIONAL" ? "active" : ""}><a href="#" onClick={handleClick}>INSTITUTIONAL</a></li>
              <li className={activeCategory === "Industrial & Infrastructure" ? "active" : ""}><a href="#" onClick={handleClick}>Industrial & Infrastructure</a></li>
              <li className={activeCategory === "Landscape & Urbanism" ? "active" : ""}><a href="#" onClick={handleClick}>Landscape & Urbanism</a></li>
              <li className={activeCategory === "Master Planning" ? "active" : ""}><a href="#" onClick={handleClick}>Master Planning</a></li>
              <li className={activeCategory === "Exterior Façade Design specialist" ? "active" : ""}><a href="#" onClick={handleClick}>Exterior Façade Design specialist</a></li>
            </ul>
          </div>

          <div className="md:w-[70%] w-full mt-4 ">

            <div className='flex flex-col lg:flex-row w-full gap-3 gap-y-2 mb-12'>
              <div className='w-full flex flex-col-reverse lg:flex-col gap-3  lg:basis-[429px]  '>
                <div className='relative group w-full h-[179px] lg:h-[240px]'>
                  <img src={GallerySliderIMG1} alt="" className='object-cover w-full h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
                  <div className='absolute bottom-[10px]  text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                    <h2 className='ml-2'>MAGNUM</h2>
                    <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={24} /></span>
                  </div>
                </div>
                <div className='flex gap-3 w-full'>
                  <div className='relative group  lg:w-[205px]  lg:h-[360px] h-[259px]'>
                    <img src={GallerySliderIMG1} alt="" className='object-cover w-full h-full lg:h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
                    <div className='absolute bottom-[10px]  text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                      <h2 className='ml-2'>MAGNUM</h2>
                      <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={24} /></span>
                    </div>
                  </div>
                  <div className='relative group lg:w-[205px]  lg:h-[360px] h-[259px] object-cover'>
                    <img src={GallerySliderIMG1} alt="" className='object-cover w-full h-full lg:h-full transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />

                    <div className='absolute bottom-[10px]  text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                      <h2 className='ml-2'>MAGNUM</h2>
                      <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline size={24} /></span>
                    </div>
                  </div>
                </div>
              </div>
              <div className='lg:basis-[358px] h-[179px] lg:h-full  '>
                <div className='relative group'>
                  <img src={GallerySliderIMG2} alt="" className='object-cover w-full h-[216px] lg:h-[613PX] transition duration-500 ease-in-out hover:opacity-50' loading='lazy' />
                  <div className='absolute bottom-[10px] text-white flex justify-between w-full opacity-0 transition duration-300 ease-in-out group-hover:opacity-100'>
                    <h2 className='ml-2'>MAGNUM</h2>
                    <span className='mr-2  -rotate-45'><IoArrowForwardCircleOutline size={24} /></span>
                  </div>
                </div>
              </div>

            </div>


            <div className="md:text-right  mt-4 flex justify-end">
              <Link to="/portfolio"> <Button text={"View All"} /></Link>
            </div>

          </div>

        </div>

      </div>
    </div>
  )
}
