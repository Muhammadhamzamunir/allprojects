import React from 'react'
import Button from '../Button';
import { Link } from 'react-router-dom';
import footer1_Bg from '../../assets/images/footer1-bg.png';
import footer2_Bg2 from '../../assets/images/footer2-bg2.png';
import footer2_Bg1 from '../../assets/images/footer2-bg1.png';
import logo from '../../assets/images/LOGO.png';
import { FaPhoneAlt, FaEnvelope, FaMapMarkerAlt, FaInstagram, FaYoutube, FaPrint, FaFacebook, FaPalfed, FaCopyright, FaPinterest } from 'react-icons/fa'
export default function Footer() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }


    return (<>
        <div style={{ backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(${footer1_Bg})`, backgroundColor: "#131313", backgroundPosition: "100% 100%" }} className='h-[304px] md:h-[500px] mt-3'>
            <div data-aos="fade-left" className='flex items-center justify-center  flex-col h-[304px] md:h-[500px] '  >
                <h1 className='md:text-2xl text-center font-audiowide p-3'  >Ready to transform visions into Architectural Marvels</h1>
                <h3 className='mb-5 text-gray-400 text-[19px] md:text-3xl font-light' >Connect with us!</h3>
                <Button text={"Lets Talk!"} />
            </div>
        </div>
        <div className='relative' style={{
            backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url(${footer2_Bg1}), url(${footer2_Bg2})`,
            backgroundColor: "#131313",
            minHeight: "300px",
            backgroundPosition: "fill",
            color: "#828282",
            paddingLeft: "10px",
        }}>

            <span className='absolute right-10 md:right-48 top-16'> <Button text={"&uarr;"} onClick={handleUpArrowClick} /></span>
            <div className='flex  md:min-h-[200px]  items-center'>


                <div className="flex flex-col md:flex-row flex-1" >
                    <div className="md:basis-1/4 flex items-center md:justify-end pl-4">
                        <Link to="/"> <img src={logo} alt="" className=" h-48 bg-blend-multiply" /></Link>
                    </div>
                    <div className="text-left md:basis-3/4 flex justify-start items-center pl-2 pt-4 ">
                        <div className='md:ml-8'>
                            <div  className='flex gap-2  flex-col md:flex-row'>
                                <p className='flex items-center gap-2'><FaPhoneAlt className='footer-icon-color' /> +91 9757417069 | +91 9664817975</p>
                                <p className='flex items-center gap-2'><FaEnvelope className='footer-icon-color' /> innovate@alpinearchitect.net</p>
                            </div>
                            <div  className=' mb-3'>
                                <p className='flex flex-nowrap items-center gap-2'><FaMapMarkerAlt className='footer-icon-color' /> 407, Oracle Business Hub, Road no.16/Z, Wagle estate, Thane (W) 400604</p>
                            </div>
                            <div  className='flex gap-5 ml-6 md:ml-0'>
                                <a href="">  <FaInstagram className='footer-icon-color' /></a>
                                <a href=""> <FaYoutube className='footer-icon-color' /></a>
                                <a href=""> <FaPinterest className='footer-icon-color' /></a>
                                <a href=""> <FaFacebook className='footer-icon-color' /></a>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

            <div className='flex text-center justify-center md:items-start py-10   '>
                <span className='pt-1'> <FaCopyright /> </span>
                <p className='text-left '> All Rights Reserved by Alpine Architect | Designed & Developed by Digilligent Marketing X Tech Solutions</p>
            </div>

        </div>

    </>
    )
}