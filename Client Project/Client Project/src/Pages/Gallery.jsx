import React, { useState, useEffect } from 'react';
import Masonry, { ResponsiveMasonry } from "react-responsive-masonry";
import { Modal } from 'flowbite-react';
import Button from '../Components/Button';
import GalleryPageIMG1 from '../assets/images/GalleryPageIMG1.png';
import GalleryPageIMG2 from '../assets/images/GalleryPageIMG2.png';
import GalleryPageIMG3 from '../assets/images/GalleryPageIMG3.png';
import GalleryPageIMG4 from '../assets/images/GalleryPageIMG4.png';
import GalleryPageIMG5 from '../assets/images/GalleryPageIMG5.png';
import GalleryPageIMG6 from '../assets/images/GalleryPageIMG6.png';
import GalleryPageIMG7 from '../assets/images/GalleryPageIMG7.png';
export default function Gallery() {
    const [activeCategory, setActiveCategory] = useState("All");
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [currentPhotoIndex, setCurrentPhotoIndex] = useState(0);
    const galleryCategories = ["All", "Residential", "Commercial", "Hero", "Natural", "Natural", "Hospitality", "Institutional", "Industrial & Infrastructure", "Landscape & Urbanism"];
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
    useEffect(() => {
        handleUpArrowClick();
    })
    const photos = [
        { src: "https://source.unsplash.com/1024x728/?building", category: "Commercial" },
        { src: "https://source.unsplash.com/1024x1768/?Mall", category: "Residential" },
        { src: "https://source.unsplash.com/800x768/?Building", category: "Residential" },
        { src: "https://source.unsplash.com/800x508/?Buildings", category: "Hero" },
        { src: "https://source.unsplash.com/800x800/?Buildings", category: "Hero" },
    ];

    const filteredPhotos = activeCategory === "All" ? photos : photos.filter(photo => photo.category === activeCategory);

    const openModal = (index) => {
        setCurrentPhotoIndex(index);
        setIsModalOpen(true);
    };

    const closeModal = () => {
        setIsModalOpen(false);
    };

    const nextPhoto = () => {
        setCurrentPhotoIndex((prevIndex) => (prevIndex + 1) % filteredPhotos.length);
    };

    const prevPhoto = () => {
        setCurrentPhotoIndex((prevIndex) => (prevIndex - 1 + filteredPhotos.length) % filteredPhotos.length);
    };

    return (
        <>
            <div className='relative  lg:bottom-24 md:bottom-1 bottom-0 sm:bottom-5'>
                <div className="md:flex justify-center items-center w-full mb-4  ">                <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                    <h1 data-aos="fade-down" className='font-audiowide text-3xl pb-6 uppercase'>Gallery</h1>
                    <p data-aos="fade-down" className='font-light leading-loose tracking-wider'>
                        Dive into our rich portfolio unveiling the artistry of architectural and interior design. Each image narrates a distinctive tale of our transformative touch, spanning modern residences to groundbreaking commercial spaces. Immerse yourself in inspiration as you envision your project materializing. Explore our gallery, where creativity, functionality, and aesthetic allure converge in every captivating design and exquisite detail, defining the hallmark of our projects.                    </p>
                </div>




                </div>




                <div className="flex  overflow-x-auto  no-scrollbar md:ml-[14%] ml-5" style={{ whiteSpace: 'nowrap', overflowX: 'auto' }}>
                    {galleryCategories.map((category, index) => (
                        <div key={index} className={`cursor-pointer mr-8 pb-2 font-light  ${activeCategory === category ? " border-b-2 border-white-500" : ""}`} onClick={() => setActiveCategory(category)}>
                            {category}
                        </div>
                    ))}



                </div>







                <div className="md:flex justify-center items-center w-full relative mt-3  ">
                    <div className="md:w-3/4 sm:w-full px-6 md:px-3" onClick={() => openModal(1)}>


                        <div className=' flex flex-row items-center justify-evenly mt-8 gap-[2%] mb-2 md:mb-5 '>
                            <div className='w-full md:w-1/2 lg:w-1/2 '>
                                <img src={GalleryPageIMG1} alt="" className='md:h-[282px] md:w-[502px]  ' onClick={() => openModal(2)}/>

                            </div>
                            <div className='w-full md:w-1/2 lg:w-1/2 '>
                                <img src={GalleryPageIMG2} alt="" className='  md:h-[282px] md:w-[502px] ' onClick={() => openModal(3)}/>

                            </div>
                        </div>

                        <div className=' flex flex-row items-center justify-evenly  gap-[2%] mb-2 md:mb-5 '>
                            <div className='w-full md:w-1/2 lg:w-1/2 ' onClick={() => openModal(2)}>
                                <img src={GalleryPageIMG3} alt="" className='md:h-[282px] md:w-[502px] ' />

                            </div>
                            <div className='w-full md:w-1/2 lg:w-1/2 ' onClick={() => openModal(0)}>
                                <img src={GalleryPageIMG4} alt="" className='  md:h-[282px] md:w-[502px] ' />

                            </div>
                        </div>

                        <div className=' flex flex-row items-center justify-evenly  gap-[2%] mb-2 md:mb-5 '>
                            <div className='w-full md:w-1/3 lg:w-1/3 ' onClick={() => openModal(1)}>
                                <img src={GalleryPageIMG5} alt="" className='md:h-[556px] md:w-[325px] ' />

                            </div>
                            <div className='w-full md:w-1/3 lg:w-1/3 ' onClick={() => openModal(1)}>
                                <img src={GalleryPageIMG6} alt="" className='  md:h-[556px] md:w-[325px] ' />

                            </div>
                            <div className='w-full md:w-1/3 lg:w-1/3 ' onClick={() => openModal(1)}>
                                <img src={GalleryPageIMG7} alt="" className='  md:h-[556px] md:w-[325px] ' />

                            </div>
                        </div>
                        {/* <ResponsiveMasonry columnsCountBreakPoints={{ 350: 3, 750: 3, 900: 3 }}>
                            <Masonry gutter='20px'>
                                {filteredPhotos.length > 0 ? (
                                    filteredPhotos.map((photo, index) => (
                                        <img
                                            src={photo.src}
                                            alt={`Image ${index + 1}`}
                                            key={index}
                                            style={{ width: "100%", display: "block", cursor: "pointer" }}
                                            onClick={() => openModal(filteredPhotos.indexOf(photo))}
                                        />
                                    ))
                                ) : (
                                    <p>No images found for the selected category.</p>
                                )}
                            </Masonry>
                        </ResponsiveMasonry> */}
                    </div>
                </div>












            </div>
            <Modal show={isModalOpen} onClose={closeModal} size="4xl" className="backdrop-blur-lg min-h-[100vh]">
                <Modal.Body>
                    <div className="relative">

                        <span className='absolute top-0 right-0 z-50 p-2 '><Button text={"✕"} onClick={closeModal} /></span>

                        <div className="flex flex-col items-center justify-center space-y-4">
                            <div className="flex items-center justify-center w-full mt-8">

                                <span className='absolute left-3 md:left-6 z-40 '><Button text={"←"} onClick={prevPhoto} /></span>
                                <img src={filteredPhotos.length > 0 ? filteredPhotos[currentPhotoIndex]?.src || "" : ""} alt="Modal" className="max-w-full w-[900px]  h-[450px]  object-fill" />
                                <span className=' absolute right-3 md:right-6 z-40'><Button text={"→"} onClick={nextPhoto} /></span>
                            </div>
                            <div className="text-center">
                                Image {currentPhotoIndex + 1} of {filteredPhotos.length}
                            </div>
                        </div>
                    </div>
                </Modal.Body>
            </Modal>
        </>
    );
}