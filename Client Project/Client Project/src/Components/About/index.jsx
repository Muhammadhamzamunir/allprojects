import React, { useState, useEffect } from 'react';
import Button from '../Button';
import { motion } from 'framer-motion';
import About_bg from '../../assets/images/About_bg.png';
import video_img from '../../assets/images/videoImage.png';
import play_circle from '../../assets/images/play-circle.png';
import { Link } from 'react-router-dom';
const About = () => {
  const [isVisible, setIsVisible] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      if (window.scrollY > 200) {
        setIsVisible(true);
      }
    };

    window.addEventListener('scroll', handleScroll);
    return () => {
      window.removeEventListener('scroll', handleScroll);
    };
  }, []);

  return (
    <div
      className='bg-secondary bg-contain bg-left bg-no-repeat ' style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url(${About_bg})`, backgroundPosition: "left" }}
    >
      <div className="  relative flex mt-[144px] lg:mt-0 flex-col items-center lg:flex-row sm:px-6 inner-cont  " >
        <div className="flex items-center md:flex-col lg:flex-row  md:pb-10 pt-4">
          <div className="relative w-full rounded md:p-8 md:pt-0 md:pl-0 ">
            <div className="relative rounded-lg bg-black text-black w-full ">
              <img
                src={video_img}
                alt="Thumbnail"
                className="w-full h-full object-cover cursor-pointer"
              />
              <img
                src={play_circle}
                alt="Play Video"
                className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 h-16 w-16 opacity-75 cursor-pointer"
              />
            </div>
          </div>
        </div>
        <div className="flex items-center py-3 lg:w-[60%] md:w-full  w-full  md:pb-10 md:pt-10 mb-6">
          <div data-aos="fade-down" className="text-left relative">
            <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
              About us
            </h2>
            <div className="max-w-md mx-auto text-lg text-gray-200  md:text-xl md:max-w-3xl leading-10 font-light tracking-tight">
              <p>
                Alpine Architect: Pioneering Tomorrow's Cityscape
              </p>
              <p>
                In the ever-evolving world of architecture, where buildings stand as timeless monuments to human innovation and creativity, Alpine Architect emerges as a beacon of avant-garde design principles. The firm is not just about brick and mortar; it's a symphony of creativity, functionality, and futuristic thinking.
              </p>
              <p className='hidden md:block' >
                At the heart of Alpine Architect lies a simple yet profound belief: architecture is not static. As society progresses, so too must our buildings and spaces. The firm places a premium on continuously upgrading its design ethos, always staying attuned to the shifting sands of societal needs, technological advancements, and aesthetic sensibilities.
              </p>
            </div>
            <div className="md:text-right flex flex-col justify-end items-end md:mb-10">
              <div className='mb-4'>
                <Link to="/about-us"> <Button text={"Read More"} /></Link>
              </div>

              <h1 className='text-gray-800 font-bold md:tracking-widest text-8xl  uppercase opacity-5 absolute -bottom-16'>
                About
              </h1>
            </div>
          </div>
        </div>
      </div>
    </div >
  );
};

export default About;
