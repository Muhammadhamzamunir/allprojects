import React, { useState, useRef,useEffect } from 'react';
import Masonry, { ResponsiveMasonry } from "react-responsive-masonry";
import { IoArrowForwardCircleOutline } from "react-icons/io5";
import Button from '../Components/Button';
export default function Portfolio() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
useEffect(() =>{
    handleUpArrowClick();
})
    const [activeCategory, setActiveCategory] = useState("All");
    const imageTextRefs = useRef([]);

    const handleImageLoaded = (index) => {
        const imageTextRef = imageTextRefs.current[index];
        if (imageTextRef && imageTextRef.classList.contains('hidden')) {
            imageTextRef.classList.remove('hidden');
        }
    };

    const galleryCategories = ["All", "Residential", "Commercial", "Hero", "Natural", "Hospitality", "Institutional", "Industrial & Infrastructure", "Landscape & Urbanism"];

    const photos = [
        { src: "https://source.unsplash.com/1024x728/?building", category: "Commercial" },
        { src: "https://source.unsplash.com/1024x1768/?Mall", category: "Residential" },
        { src: "https://source.unsplash.com/800x768/?Building", category: "Residential" },
        { src: "https://source.unsplash.com/800x508/?Buildings", category: "Hero" },
    ];
    const filteredPhotos = activeCategory === "All" ? photos : photos.filter(photo => photo.category === activeCategory);
    const openModal = (photoIndex) => {
        console.log(photoIndex);
    };

    return (
        <>
            <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0">
                <div className="md:w-3/4 sm:w-full px-6 md:px-3">
                    <h1 data-aos="fade-down" className='font-audiowide text-3xl pb-6 uppercase'>Portfolio</h1>
                    <p data-aos="fade-down" className='font-light leading-loose tracking-wider'>
                        At Alpine, our diverse portfolio reflects architectural excellence, blending innovation and sustainability. From commercial designs to residential spaces, each project showcases our commitment to client satisfaction. Explore our portfolio—A fusion of creativity and functionality defining our passion for inspiring and enduring spaces
                    </p>
                    <div className="flex my-6 overflow-x-auto  no-scrollbar" style={{ whiteSpace: 'nowrap', overflowX: 'auto' }}>
                        {galleryCategories.map((category, index) => (
                            <div data-aos="fade-left" key={index} className={`cursor-pointer mr-4 font-light  ${activeCategory === category ? " border-b-2 border-white-500" : ""}`} onClick={() => setActiveCategory(category)}>
                                {category}
                            </div>
                        ))}
                    </div>
                    <ResponsiveMasonry columnsCountBreakPoints={{ 350: 2, 750: 2, 900: 3 }}>
                        <Masonry gutter='20px'>
                            {filteredPhotos.length > 0 ? (
                                filteredPhotos.map((photo, index) => (
                                    <div data-aos="fade-right" key={index} style={{ position: 'relative', cursor: 'pointer' }} onClick={() => openModal(filteredPhotos.indexOf(photo))}>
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
