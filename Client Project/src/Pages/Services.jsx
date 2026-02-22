import React from "react";
import Carousel from "react-multi-carousel";
import "react-multi-carousel/lib/styles.css";
import ServicesSliderIMG1 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG2 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG3 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG4 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG5 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG6 from "../assets/images/ServicesSliderIMG1.jpeg";
import ServicesSliderIMG7 from "../assets/images/ServicesSliderIMG1.jpeg";
import Services_bg from "../assets/images/Services_bg.png";
import services_crousal_bg from "../assets/images/services-crousal-bg.png";
import art from "../assets/images/art.jpeg";
import art_small from "../assets/images/art_small.jpeg";




import { Carousel as Carousel_review } from "react-responsive-carousel";
import "react-responsive-carousel/lib/styles/carousel.min.css";



export default function Services() {


  
  const responsive = {
    desktop: {
      breakpoint: { max: 3000, min: 1024 },
      items: 6,
      //   slidesToSlide: 3
    },
    tablet: {
      breakpoint: { max: 1024, min: 464 },
      items: 3,
      slidesToSlide: 3, // optional, default to 1.
    },
    mobile: {
      breakpoint: { max: 464, min: 0 },
      items: 1,
      slidesToSlide: 1, // optional, default to 1.
    },
  };
  const responsive_reviews = {
    desktop: {
      breakpoint: { max: 3000, min: 1024 },
      items: 2,
      slidesToSlide: 2,
    },
    tablet: {
      breakpoint: { max: 1024, min: 464 },
      items: 1,
      slidesToSlide: 1, // optional, default to 1.
    },
    mobile: {
      breakpoint: { max: 464, min: 0 },
      items: 2,
      slidesToSlide: 2, // optional, default to 1.
    },
  };
  const renderImages = () => {
    const images = [
      ServicesSliderIMG1,
      ServicesSliderIMG2,
      ServicesSliderIMG3,
      ServicesSliderIMG4,
      ServicesSliderIMG5,
      ServicesSliderIMG6,
      ServicesSliderIMG7,
    ];

    return images.map((image, index) => (
      <div
        className={`w-full aspect-square ${index % 2 !== 0 ? "mt-20" : ""}`}
        key={index}
      >
        <img src={image} alt="" className="aspect-square" />
      </div>
    ));
  };

  const Reviews = [
    {
      heading: "MANTHAN MEHTA",
      subHeading:
        "MANAGING DIRECTOR AT JVM SPACES ",
        subersubHeading:"KEY MEMBER IN MCHI CREDAI-THANE",
      body: "Ar. Nitesh Kedare and the entire team at Alpine are doing some fabulous work. We feel truly honoured have collaborated with them.Their designs are state of the art and the best thing is they understand what the client requires and deliver the best product. All the best and keep up the great work. ",
    },
    {
      heading: "MANTHAN MEHTA",
      subHeading:
        "MANAGING DIRECTOR AT JVM SPACES ",
        subersubHeading:"KEY MEMBER IN MCHI CREDAI-THANE",
      body: "Ar. Nitesh Kedare and the entire team at Alpine are doing some fabulous work. We feel truly honoured have collaborated with them.Their designs are state of the art and the best thing is they understand what the client requires and deliver the best product. All the best and keep up the great work.",
    },
    {
      heading: "MANTHAN MEHTA",
      subHeading:
        "MANAGING DIRECTOR AT JVM SPACES ",
        subersubHeading:"KEY MEMBER IN MCHI CREDAI-THANE",
      body: "Ar. Nitesh Kedare and the entire team at Alpine are doing some fabulous work. We feel truly honoured have collaborated with them.Their designs are state of the art and the best thing is they understand what the client requires and deliver the best product. All the best and keep up the great work.",
    },
  ];
  return (
    <>
     
    <div className="bg-contain relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5" style={{backgroundImage: ` url(${Services_bg})`, backgroundPosition:"top", backgroundRepeat:"no-repeat"}}>
    <div className="md:flex  justify-center items-center w-full  p-1  mb-2 md:mb-0">
        <div className="md:w-3/4 sm:w-full px-6 md:px-0">
          <h1 data-aos="fade-down" className="font-audiowide text-3xl  uppercase">Services</h1>
          <p data-aos="fade-down" className="font-light leading-loose tracking-wider">
            Embark on a journey of architectural transformation with Alpine
            Architect. Our specialized services breathe life into conceptual
            visions, crafting stunning and functional spaces across residential,
            commercial, and urban landscapes. Rooted in a commitment to
            aesthetics and sustainability, our expertise elevates every project
            to unparalleled excellence. Explore a spectrum of architectural
            services that redefine the essence of design.
          </p>
        </div>
      
        
        </div>
    <Carousel
        swipeable={true}
        draggable={true}
        showDots={false}
        responsive={responsive}
        keyBoardControl={true}
        customTransition="all .5"
        transitionDuration={500}
        containerClass="carousel-container"
        itemClass="carousel-item-padding"
      >
        {renderImages()}
      </Carousel>
   
    </div>
      

      <div className="md:flex justify-center items-center w-full">
        <div data-aos="fade-down"
           
         className="md:w-3/4 sm:w-full px-6 md:px-0 mb-20">
          <h2 className="font-audiowide text-2xl mt-4 md:text-3xl pb-6 uppercase ">
            Exclusive Services
          </h2>
          <div className="  flex flex-col md:flex-row gap-30 justify-between mb-50 flex-wrap gap-y-10 ">
            <div
           
            
           data-aos="flip-up"
            class="p-4  md:w-[300px] w-full  bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center  hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                className="hover:text-C1AE69"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"

              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="white"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Residential
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Crafting homes that blend comfort with sophistication, our
                residential designs are a testament to personalized elegance and
                functional luxury.
              </p>
            </div>
            <div
           data-aos="flip-up"
            class=" p-4  md:w-[300px] w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="#C1AE69"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Commercial
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Transforming commercial spaces into dynamic hubs of productivity
                and innovation, our designs marry aesthetics with practicality.
              </p>
            </div>

            <div
           data-aos="flip-up"
             class=" p-4  md:w-[300px] w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="#C1AE69"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Hospitality
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Elevating guest experiences through thoughtfully designed
                spaces, our hospitality designs combine luxury, functionality,
                and aesthetic allure.
              </p>
            </div>

            <div
          data-aos="flip-up"
            
            class="p-4  md:w-[300px] w-full  bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="#C1AE69"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Residential
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Crafting homes that blend comfort with sophistication, our
                residential designs are a testament to personalized elegance and
                functional luxury.
              </p>
            </div>
            <div
            
            data-aos="flip-up"
            class=" p-4  md:w-[300px] w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="#C1AE69"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Commercial
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Transforming commercial spaces into dynamic hubs of productivity
                and innovation, our designs marry aesthetics with practicality.
              </p>
            </div>

            <div
          
          data-aos="flip-up"
            class=" p-4  md:w-[300px] w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 flex flex-col items-center hover:text-[#C1AE69]">
              <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M0 5.33333V48H16V44H10.6667V40H16V36H5.33333V32H16V28H10.6667V24H16V20H5.33333V16H16V5.33333H20V16H24V10.6667H28V16H32V5.33333H36V16H40V10.6667H44V16H48V0H5.33333C3.91885 0 2.56229 0.561903 1.5621 1.5621C0.561903 2.56229 0 3.91885 0 5.33333ZM8 10.6667C7.29276 10.6667 6.61448 10.3857 6.11438 9.88562C5.61429 9.38552 5.33333 8.70724 5.33333 8C5.33333 7.29276 5.61429 6.61448 6.11438 6.11438C6.61448 5.61429 7.29276 5.33333 8 5.33333C8.70724 5.33333 9.38552 5.61429 9.88562 6.11438C10.3857 6.61448 10.6667 7.29276 10.6667 8C10.6667 8.70724 10.3857 9.38552 9.88562 9.88562C9.38552 10.3857 8.70724 10.6667 8 10.6667Z"
                  fill="#C1AE69"
                />
              </svg>
              <div className="border-b border-gray-400 w-20 m-5"></div>

              <h1 className="font-audiowide text-3xl pb-6 uppercase">
                Hospitality
              </h1>

              <p className="font-light leading-loose tracking-wider">
                Elevating guest experiences through thoughtfully designed
                spaces, our hospitality designs combine luxury, functionality,
                and aesthetic allure.
              </p>
            </div>
          </div>

        
        </div>
      </div>
      <div data-aos="fade-down" className="md:flex justify-center items-center w-full relative md:bottom-12 bottom-6 sm:bottom-5  mb-2 md:mb-0">
        <div 
    
        className="md:w-3/4 sm:w-full px-6 md:px-0">
          <h1 className="font-audiowide text-3xl pb-6 uppercase">
            By the Numbers
          </h1>
          <div  className="  flex flex-col md:flex-row justify-between mb-50 flex-wrap ">
            <div className=" p-4  md:w-[200px] w-full flex flex-col items-center">
              <h3 className="font-audiowide text-1xl  uppercase text-[#C1AE69]">
                20lacs sq ft
              </h3>

              <p className="font-light leading-loose tracking-wider text-center">
                Sq Carpet Area Of Completed Projects
              </p>
            </div>

            <div className=" p-4  md:w-[200px] w-full flex flex-col items-center">
              <h3 className="font-audiowide text-1xl uppercase text-[#C1AE69]">
                14 years
              </h3>

              <p className="font-light leading-loose tracking-wider text-center">
                Years Of Experience
              </p>
            </div>

            <div className=" p-4  md:w-[200px] w-full flex flex-col items-center">
              <h3 className="font-audiowide text-1xl uppercase text-[#C1AE69]">
                50 lacs sq ft
              </h3>

              <p className="font-light leading-loose tracking-wider text-center">
                Sq Carpet Area Of Ongoing Projects
              </p>
            </div>
          </div>
          <div className="flex flex-wrap -mx-4 md:-mx-4 lg:-mx-4 mt-8">
            <div
            data-aos="fade-left"
            className="p-4 md:w-1/2 lg:w-1/2">
            <div className="relative">
  {/* Larger image */}
  <img
    src={art}
    alt=""
    className="w-[80%] h-[80%] object-cover"
  />
  {/* Smaller image positioned absolutely relative to the container */}
  <img
    src={art_small}
    alt=""
    className="w-[40%] h-auto absolute bottom-[-40px] right-[40px]"
  />
</div>

            </div>
            <div
            data-aos="fade-right"
            
            className="p-4 md:w-1/2 lg:w-1/2">
              <h1 className="font-audiowide leading-9 text-2xl mb-2">
                14 Years of Architectural Artistry
              </h1>
              <p className="font-light mb-4">
                With a legacy spanning over 14 years, Alpine Architect has been
                a beacon of architectural innovation. Each year adds to our
                journey of crafting distinctive spaces that harmonize aesthetics
                and functionality. Explore our portfolio and witness the
                evolution of architectural artistry that defines our commitment
                to excellence.
              </p>

              <div className=" flex flex-row gap-5">
                <div>
                  <svg
                    width="34"
                    height="35"
                    viewBox="0 0 34 35"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <circle cx="17" cy="17.5" r="17" fill="white" />
                    <path
                      d="M28 17.5L25.6 14.7L25.9 11L22.3 10.2L20.4 7L17 8.5L13.6 7L11.7 10.2L8.1 11L8.4 14.7L6 17.5L8.4 20.3L8.1 24L11.7 24.8L13.6 28L17 26.5L20.4 28L22.3 24.8L25.9 24L25.6 20.3L28 17.5ZM23.7 22.4L21 23L19.6 25.4L17 24.3L14.4 25.4L13 23L10.3 22.4L10.5 19.6L8.7 17.5L10.5 15.4L10.3 12.6L13 12L14.4 9.6L17 10.7L19.6 9.6L21 12L23.7 12.6L23.5 15.4L25.3 17.5L23.5 19.6L23.7 22.4ZM21.6 13.1L23 14.5L15 22.5L11 18.5L12.4 17.1L15 19.7L21.6 13.1Z"
                      fill="#131313"
                    />
                  </svg>
                </div>
                <p className="font-light mb-4 ">Innovative Designs</p>
              </div>
              <div className="flex flex-row  gap-5">
                <svg
                  width="34"
                  height="35"
                  viewBox="0 0 34 35"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <circle cx="17" cy="17.5" r="17" fill="white" />
                  <path
                    d="M28 17.5L25.6 14.7L25.9 11L22.3 10.2L20.4 7L17 8.5L13.6 7L11.7 10.2L8.1 11L8.4 14.7L6 17.5L8.4 20.3L8.1 24L11.7 24.8L13.6 28L17 26.5L20.4 28L22.3 24.8L25.9 24L25.6 20.3L28 17.5ZM23.7 22.4L21 23L19.6 25.4L17 24.3L14.4 25.4L13 23L10.3 22.4L10.5 19.6L8.7 17.5L10.5 15.4L10.3 12.6L13 12L14.4 9.6L17 10.7L19.6 9.6L21 12L23.7 12.6L23.5 15.4L25.3 17.5L23.5 19.6L23.7 22.4ZM21.6 13.1L23 14.5L15 22.5L11 18.5L12.4 17.1L15 19.7L21.6 13.1Z"
                    fill="#131313"
                  />
                </svg>
                <p className="font-light mb-4 ">Client-Centric Approach</p>
              </div>
              <div className="flex flex-row  gap-5">
                <svg
                  width="34"
                  height="35"
                  viewBox="0 0 34 35"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <circle cx="17" cy="17.5" r="17" fill="white" />
                  <path
                    d="M28 17.5L25.6 14.7L25.9 11L22.3 10.2L20.4 7L17 8.5L13.6 7L11.7 10.2L8.1 11L8.4 14.7L6 17.5L8.4 20.3L8.1 24L11.7 24.8L13.6 28L17 26.5L20.4 28L22.3 24.8L25.9 24L25.6 20.3L28 17.5ZM23.7 22.4L21 23L19.6 25.4L17 24.3L14.4 25.4L13 23L10.3 22.4L10.5 19.6L8.7 17.5L10.5 15.4L10.3 12.6L13 12L14.4 9.6L17 10.7L19.6 9.6L21 12L23.7 12.6L23.5 15.4L25.3 17.5L23.5 19.6L23.7 22.4ZM21.6 13.1L23 14.5L15 22.5L11 18.5L12.4 17.1L15 19.7L21.6 13.1Z"
                    fill="#131313"
                  />
                </svg>
                <p className="font-light mb-4">Aesthetics & Trends in Check!</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div className="bg-contain" style={{backgroundImage: ` url(${services_crousal_bg})`, backgroundPosition:"left", backgroundRepeat:"no-repeat", }}>
      <div className="md:flex flex-col justify-start  items-center w-[90%] md:w-[80%] m-auto mt-4 " >
      <h1  className="self-start md:ml-32 font-audiowide text-3xl   uppercase">Our CLient Say</h1>
        <Carousel_review
          swipeable={true}
          draggable={true}
          showDots={false}
          keyBoardControl={true}
          customTransition="all .5"
          transitionDuration={500}
          status={false}
         
          responsive={responsive_reviews}
        >
          {Reviews.map((review, index) => (
            <div
              key={index}
              className=" w-full md:w-[80%] m-auto 
              "
            >
              <div className=" p-6  bg-secondary">
                <h1 className="font-audiowide text-left text-3xl pb-2 uppercase">
                  {review.heading}
                </h1>
                <h3 className="font-light text-left leading-loose tracking-wider">
                  {review.subersubHeading}
                </h3>
                <h3 className="font-light text-left leading-loose tracking-wider">
                  {review.subHeading}
                </h3>
                <p className="font-light leading-loose tracking-wider">
                  {review.body}
                </p>
              </div>
            </div>
          ))}
        </Carousel_review>
      </div>
      </div>
    </>
  );
}
