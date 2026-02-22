import React, { useState, useRef,useEffect } from 'react';
import Masonry, { ResponsiveMasonry } from "react-responsive-masonry";
import { IoArrowForwardCircleOutline } from "react-icons/io5";
import Button from '../Components/Button';
export default function OnGoingProjectList() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
useEffect(() =>{
    handleUpArrowClick();
})

    const imageTextRefs = useRef([]);

    const handleImageLoaded = (index) => {
        const imageTextRef = imageTextRefs.current[index];
        if (imageTextRef && imageTextRef.classList.contains('hidden')) {
            imageTextRef.classList.remove('hidden');
        }
    };

    const photos = [
        { src: "https://source.unsplash.com/1024x728/?building", category: "Commercial" },
        { src: "https://source.unsplash.com/1024x1768/?Mall", category: "Residential" },
        { src: "https://source.unsplash.com/800x768/?Building", category: "Residential" },
        { src: "https://source.unsplash.com/800x508/?Buildings", category: "Hero" },
    ];
    const openModal = (photoIndex) => {
        console.log(photoIndex);
    };

    return (
        <>
            <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5 mb-2 md:mb-0">
                <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                    <h1 className='font-audiowide text-3xl pb-6 uppercase'>Ongoing projects</h1>
                    <p className='font-light leading-loose tracking-wider mb-16'>
                        Unveil the secrets of design with us—a journey from blueprints to vibrant stories, celebrating architectural brilliance. Join our odyssey of creativity, where innovation shapes spaces, and every line drawn is a brushstroke on the canvas of urban artistry. Welcome to a realm where passion for design comes to life!                    </p>

                    <ResponsiveMasonry columnsCountBreakPoints={{ 350: 2, 750: 2, 900: 3 }}>
                        <Masonry gutter='20px'>
                            {photos.length > 0 ? (
                                photos.map((photo, index) => (
                                    <div key={index} style={{ position: 'relative', cursor: 'pointer' }} onClick={() => openModal(filteredPhotos.indexOf(photo))}>
                                        <img
                                            src={photo.src}
                                            alt={`Image ${index + 1}`}
                                            style={{ width: "100%", display: "block", opacity: 0.5 }}
                                            onLoad={() => handleImageLoaded(index)}
                                        />
                                        <div ref={ref => imageTextRefs.current[index] = ref} className={`imageText-${index} hidden absolute bottom-[8px] text-white flex justify-between w-full`}>
                                            <h1 className='ml-2'>MAGNUM</h1>
                                            <span className='mr-2 -rotate-45'><IoArrowForwardCircleOutline /></span>
                                        </div>
                                    </div>
                                ))
                            ) : (
                                <p>Nothing Found.</p>
                            )}
                        </Masonry>
                    </ResponsiveMasonry>
                    <div className='mt-10 flex justify-end'>
                        <Button text={"Load More"} />
                    </div>
                </div>
 
            </div>
        </>
    );
}
