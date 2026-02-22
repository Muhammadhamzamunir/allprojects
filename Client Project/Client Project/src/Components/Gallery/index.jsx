import React, { useRef, useEffect } from 'react';
import Button from '../Button';
import './index.css';
import GallerySliderIMG1 from '../../assets/images/GallerySliderIMG1.png';
import GallerySliderIMG2 from '../../assets/images/GallerySliderIMG2.png';
import GallerySliderIMG3 from '../../assets/images/GallerySliderIMG3.png';
import { Link } from 'react-router-dom';

export default function Gallery() {
  const galleryRef = useRef(null);

  useEffect(() => {
   
    const galleryElement = galleryRef.current;
    let slideTimer; // Define slideTimer outside to be accessible in different scopes

    // Function to handle automatic scrolling animation
    const scrollGallery = () => {
        let scrollAmount = 1; // Adjust scrolling speed as needed
        slideTimer = setInterval(() => {
            galleryElement.scrollLeft += scrollAmount;
            if (galleryElement.scrollLeft + galleryElement.clientWidth >= galleryElement.scrollWidth) {
                // Reset to the beginning if scrolled to the end
                galleryElement.scrollLeft = 0;
            }
        }, 20); // Adjust scrolling interval as needed
    };

    // Start automatic scrolling animation
    scrollGallery();

    // Pause scrolling animation on mouse enter
    galleryElement.addEventListener('mouseenter', () => {
        clearInterval(slideTimer); // Pause the scrolling animation
    });

    // Resume scrolling animation on mouse leave
    galleryElement.addEventListener('mouseleave', () => {
        // Restart the scrolling animation if it's not already running
        if (slideTimer) {
          scrollGallery();
        }
        console.log("sttoped");
    });

    // Clear interval when component unmounts
    return () => {
        clearInterval(slideTimer);
    };// Start automatic scrolling animation

    // Support for mouse wheel scrolling
   

    // Support for touch swipe
    let startX = 0;
    let scrollLeft = 0;
    galleryElement.addEventListener('touchstart', (event) => {
      startX = event.touches[0].pageX - galleryElement.offsetLeft;
      scrollLeft = galleryElement.scrollLeft;
    });

    galleryElement.addEventListener('touchmove', (event) => {
      const x = event.touches[0].pageX - galleryElement.offsetLeft;
      const walk = (x - startX) * 2; // Adjust sensitivity
      galleryElement.scrollLeft = scrollLeft - walk;
    });
  }, []);

  return (
    <div>
      <div className="bg-secondary pt-3 pb-1" data-aos="fade-up">
        <div className="inner-cont is-flex">
          <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
            Gallery
          </h2>
          <div className="md:text-left mt-4 md:mt-0 btn-fix">
            <Link to="/gallery">
              <Button text={"View All"} />
            </Link>
          </div>
        </div>

        <div
          ref={galleryRef}
          className="w-full h-[264px] md:h-[442px] mt-4 md:w-full flex items-center justify-center overflow-x-scroll no-scrollbar"
          title='Press left or Right arrow of keyboard'
        >
          <img
            src={GallerySliderIMG1}
            alt=""
            className="w-[149px] h-[264px] md:w-[250px] md:h-[442px]"
          />
          <img
            src={GallerySliderIMG2}
            alt=""
            className="w-[471px] h-[264px] md:w-[788px] md:h-[442px]"
          />
          <img
            src={GallerySliderIMG3}
            alt=""
            className="w-[149px] h-[264px] md:w-[250px] md:h-[442px]"
          />
          <img
            src={GallerySliderIMG2}
            alt=""
            className="w-[149px] h-[264px] md:w-[250px] md:h-[442px]"
          />
          <img
            src={GallerySliderIMG1}
            alt=""
            className="w-[471px] h-[264px] md:w-[788px] md:h-[442px]"
          />
          <img
            src={GallerySliderIMG3}
            alt=""
            className="w-[149px] h-[264px] md:w-[250px] md:h-[442px]"
          />
        </div>

        <div className="flex justify-end btm-btn pt-7">
          <Link to="/gallery">
            <Button text={"View All"} />
          </Link>
        </div>
      </div>
    </div>
  );
}