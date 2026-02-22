import React, { useEffect } from 'react';
import Button from '../Components/Button';
import banner from '../assets/images/footer1-bg.png';
import { Link } from 'react-router-dom';
export default function Blog() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
    useEffect(() => {
        handleUpArrowClick();
    })
    return (
        <>
            <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5 mb-2 md:mb-0">
                <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                    <h1 className='font-audiowide text-3xl pb-6 uppercase'>Blogs</h1>
                    <p className='font-light leading-loose tracking-wider'>
                        Delve deeper into the world of design with our insightful blogs. Each post is a window into our commitment to creativity, functionality, and staying ahead in design. Join us in exploring the nuances of architectural and interior innovation, enriching your understanding of the art we passionately pursue.
                    </p>
                    <div className='flex flex-wrap -mx-4 md:-mx-4 lg:-mx-4 mt-8'>
                      <Link to="/blog-detail">
                      <div className='p-4 md:w-1/2 lg:w-1/2'>
                            <img src={banner} alt="" className='w-full h-[180px] lg:h-[274px] object-cover mb-4' />
                            <h1 className='font-audiowide leading-9 text-2xl mb-2'>Transforming spaces for maximum utility</h1>
                            <p className='font-light mb-4'>Ever felt like your living or working space could be more functional and efficient? In this blog series, we explore the art of transforming spaces for maximum utility. From clever storage solutions to...</p>
                        </div>
                      </Link>
                      <Link to="/blog-detail">
                        <div className='p-4 md:w-1/2 lg:w-1/2'>
                            <img src={banner} alt="" className='w-full h-[180px] lg:h-[274px] object-cover mb-4' />
                            <h1 className='font-audiowide leading-9 text-2xl mb-2'>Transforming spaces for maximum utility</h1>
                            <p className='font-light mb-4'>Ever felt like your living or working space could be more functional and efficient? In this blog series, we explore the art of transforming spaces for maximum utility. From clever storage solutions to...</p>
                        </div>
                        </Link>
                    </div>
                    <div className='mt-5 flex justify-end'>
                        <Button text={"Load More"} />
                    </div>
                </div>
            </div>
        </>
    );
}
