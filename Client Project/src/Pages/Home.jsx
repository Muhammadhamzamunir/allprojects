
import React from "react";
import HeroSectionSlider from '../Components/Slider'
import Portfolio from "../Components/Portfolio";
import OnGoingProjects from "../Components/OnGoingProjects";
import Gallery from "../Components/Gallery";
import hero from "../assets/images/hero.png"
import About from "../Components/About";
import Blogs from "../Components/Blogs";
import hero_bg from '../assets/images/hero-bg.png';
const Home = () => {
    const slidesData = [
        {

            url: `${hero}`,

        },
        {

            url: `${hero}`,

        },
        {

            url: `${hero}`,
        },

        {

            url: "https://source.unsplash.com/1024x768/?realstate",
        },

    ];

    return (
        <>



            {/* <div className="bg-contain bg-no-repeat bg-left-top border absolute " style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url(${hero_bg})`, }}> */}
               <div className="md:flex justify-center   w-full relative lg:absolute top-2 lg:top-20 lg:pr-8  ">
               <div className="lg:w-[75%] sm:w-full bg-black mb-24  ">

                    <HeroSectionSlider slides={slidesData} />
                </div>
               </div>



            {/* </div> */}
         
            <About />
            <Portfolio />
            <OnGoingProjects />
            <Gallery />
            <Blogs />
        </>
    );
};

export default Home;
