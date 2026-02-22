import { Carousel } from 'react-carousel-minimal';
import React, { useState,useEffect } from 'react';
import Button from '../Components/Button';
import { FaLocationDot } from "react-icons/fa6";
import AliceCarousel from 'react-alice-carousel';
import 'react-alice-carousel/lib/alice-carousel.css';
import about_bg from '../assets/images/about-bg.jpg';

import Carousel_Diversity from '../Components/Carousel';
import GallerySliderIMG1 from '../assets/images/GallerySliderIMG1.png';
import GallerySliderIMG2 from '../assets/images/GallerySliderIMG2.png';


export default function ProjectDetailPage() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
    useEffect(() => {
        handleUpArrowClick();
    })
    const [currentIndex, setCurrentIndex] = useState(0);
    const data = [
        {
            image: "https://www.tusktravel.com/blog/wp-content/uploads/2020/07/Best-Time-to-Visit-Darjeeling-for-Honeymoon.jpg",

        },

        {
            image: "https://images.ctfassets.net/bth3mlrehms2/6Ypj2Qd3m3jQk6ygmpsNAM/61d2f8cb9f939beed918971b9bc59bcd/Scotland.jpg?w=750&h=422&fl=progressive&q=50&fm=jpg",

        },
        {
            image: "https://www.oyorooms.com/travel-guide/wp-content/uploads/2019/02/summer-7.jpg",

        }
    ];



    const responsive = {
        desktop: {
            breakpoint: { max: 3000, min: 1024 },
            items: 2,
            slidesToSlide: 2 // optional, default to 1.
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
    const captionStyle = {
        fontSize: '2em',
        fontWeight: 'bold',
    }
    const slideNumberStyle = {
        fontSize: '20px',
        fontWeight: 'bold',
    }
    const handleSlideChange = (index) => {
        setCurrentIndex(index);
    };

    return (
        <>
            <div className="md:flex justify-center items-center w-full relative lg:bottom-36 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0  bg-cover bg-rigth py-3" style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url(${about_bg})`, backgroundRepeat: "no-repeat" }}>
                <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                    <p className='mb-1 text-amber-600 text-[#C1AE69]'>Home &gt; Project list &gt; Project detail</p>
                    <div className='flex items-center m-0'>
                        <h1 className='font-audiowide text-[17px] lg:text-2xl  uppercase lg;mr-4'> OPTIMUS 16</h1>
                        <p className='font-light flex items-center gap-3  leading-loose tracking-wider' style={{ marginBottom: "0px !important" }}><FaLocationDot /> WAGLE ESTATE, THANE</p>
                    </div>
                    <p className='font-light leading-loose tracking-wider'>
                        AREA- 5,00,000 SQ.FT.                    </p>


                    <div style={{ textAlign: "center", marginBottom: "0px" }}>
                        <div style={{
                            padding: "0 20px"
                        }}>
                            <Carousel
                                data={data}
                                time={2000}
                                width="850px"
                                height="500px"
                                captionStyle={captionStyle}
                                radius="10px"
                                slideNumber={false}
                                slideNumberStyle={slideNumberStyle}
                                captionPosition="bottom"
                                automatic={false}
                                dots={true}
                                pauseIconColor="white"
                                pauseIconSize="40px"
                                slideBackgroundColor="darkgrey"
                                slideImageFit="cover"
                                thumbnails={true}
                                // thumbnailWidth="104px"
                                touchMoveDefaultEvents={true}
                                style={{
                                    textAlign: "center",
                                    maxWidth: "1050px",

                                    maxHeight: "500px",
                                    margin: "20px auto",
                                    borderRadius: "0px"
                                }}
                            />
                        </div>
                    </div>

                </div>
            </div>


            <div className="md:flex justify-center items-center w-full  py-16" >
                <div className="md:w-3/4 sm:w-full px-6 md:px-0 md:mt-20 lg:mt-0">
                    <AliceCarousel
                        autoPlay
                        autoPlayInterval={3000}
                        buttonsDisabled
                        dotsDisabled
                        mouseTracking
                        slideToIndex={currentIndex}
                        disableButtonsControls
                        onSlideChanged={handleSlideChange}
                    >
                        <div className='flex flex-wrap  justify-center items-center gap-y-2 md:ml-8'>
                            <img src={data[1].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover  mr-4' />
                            <img src={data[1].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover  mr-4' />
                            <img src={data[0].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover mr-4 lg:mr-0' />
                            <img src={data[0].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px]  lg:h-[186px] object-cover mr-4' />
                            <img src={data[1].image} alt="Image 1" className='w-[30%] h-[166px] lg:h-[186px] object-cover mr-4 hidden lg:block' />
                            <img src={data[2].image} alt="Image 1" className='w-[30%] h-[166px] lg:h-[186px] object-cover hidden lg:block' />

                        </div>

                        <div className='flex flex-wrap  justify-center items-center gap-y-2 md:ml-8'>

                            <img src={data[1].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover  mr-4' />
                            <img src={data[1].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover  mr-4' />
                            <img src={data[0].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px] lg:h-[186px] object-cover mr-4 lg:mr-0' />
                            <img src={data[0].image} alt="Image 1" className='w-[44%] lg:w-[30%] h-[89px]  lg:h-[186px] object-cover mr-4' />
                            <img src={data[1].image} alt="Image 1" className='w-[30%] h-[166px] lg:h-[186px] object-cover mr-4 hidden lg:block' />
                            <img src={data[2].image} alt="Image 1" className='w-[30%] h-[166px] lg:h-[186px] object-cover hidden lg:block' />

                        </div>

                    </AliceCarousel>


                    <Carousel_Diversity />
                    {/* <div className='mt-6 z-0 relative'>
                        <h1 className='font-audiowide text-3xl  uppercase mr-4'> Project diversity</h1>
                        <p className='font-light  leading-loose tracking-wider relative z-0'> "Discover Our Passion for Creating Timeless and Innovative Designs"</p>
                      */}

                    {/* </div> */}
                </div></div>
        </>
    );
}




