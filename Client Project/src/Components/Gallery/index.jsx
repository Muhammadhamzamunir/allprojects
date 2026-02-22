import React from 'react'
import Button from '../Button';
import './index.css';
import GallerySliderIMG1 from '../../assets/images/GallerySliderIMG1.png';
import GallerySliderIMG2 from '../../assets/images/GallerySliderIMG2.png';
import GallerySliderIMG3 from '../../assets/images/GallerySliderIMG3.png';

import Carousel from 'react-multi-carousel';
import 'react-multi-carousel/lib/styles.css';
import { Link } from 'react-router-dom';
export default function Gallery() {


  return (
    <div>
      <div className="bg-secondary pt-3 pb-1" data-aos="fade-up">
        <div className="inner-cont is-flex">

          <h2 className="text-3xl custom-font leading-10 tracking-tight sm:text-5xl sm:leading-none md:text-4xl uppercase">
            Gallery
          </h2>
          <div className="md:text-left mt-4 md:mt-0 btn-fix">
            <Link to="/gallery"> <Button text={"View All"} /></Link>
          </div>
        </div>



        <div className="w-full h-[442px] mt-4 md:w-full flex items-center justify-center overflow-x-auto no-scrollbar">
  <div className="flex" title='Press left or Right arrow of keyboard'>
    <img src={GallerySliderIMG2} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard'/>
    <img src={GallerySliderIMG1} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard'/>
    <img src={GallerySliderIMG3} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard'/>
    <img src={GallerySliderIMG2} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard'/>
    <img src={GallerySliderIMG1} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard' />
    <img src={GallerySliderIMG3} alt="" className="flex-shrink-0" title='Press left or Right arrow of keyboard'/>
    <img src={GallerySliderIMG2} alt="" className="flex-shrink-0" />
    <img src={GallerySliderIMG1} alt="" className="flex-shrink-0" />
    <img src={GallerySliderIMG3} alt="" className="flex-shrink-0" />
  </div>
</div>
 
        <div className="flex justify-end btm-btn pt-7">
          <Link to="/gallery"> <Button text={"View All"} /></Link>
        </div>
   

      </div>
    </div>
  )
}
