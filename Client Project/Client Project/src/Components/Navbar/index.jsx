import React, { useState, useRef } from 'react';
import { Link, useLocation } from 'react-router-dom';
import nav_bg from '../../assets/images/hero-bg.png';
import logo from '../../assets/images/LOGO.png';
import Button from '../Button';
import "./index.css";
import Services_bg from "../../assets/images/Services_bg.png";
export default function Navbar() {
    const location = useLocation();
    const { pathname } = location;
    const menuBar = useRef();
    const [menuOpen, setMenuOpen] = useState(false);

    const toggleMenuBar = () => {
        menuBar.current.style.opacity = menuOpen ? 0 : 1;
        // menuBar.current.classList.add = menuOpen ? "block" : "block";
        setMenuOpen(prevState => !prevState);
    }
    const closeMenuBar = () => {
        setMenuOpen(false);
    }
    return (
        <>
            <div className={pathname === "/" ? "lg:bg-contain lg:bg-left  bg-top  bg-cover md:h-[370px] h-[230px] lg:h-[105vh] bg-no-repeat  px-3 relative" : "px-3 bg-cover "} style={pathname === "/" ? {
                backgroundPosition: "0px 15px",
                backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url(${nav_bg})`
            } : pathname === "/services" ? {
                backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url(${Services_bg})`
            } : {}}>




                <div className="flex justify-between md:items-center lg:items-start px-2 md:pl-4 md:pr-0  ">

                    <span className='mt-8 z-50 md:mt-10'><Button text={"Menu"} onClick={toggleMenuBar} /></span>

                    <img src={logo} alt="" className="z-50 mt-6  md:pt-1 lg:mt-0 w-[58px] h-[98px] lg:w-[144px] lg:h-[238px] bg-blend-multiply logo " />
                </div>


                <div ref={menuBar} className={`menu-bar px-2 absolute left-36 top-12 z-50 transition-opacity duration-700 opacity-0 ${!menuOpen ? "hidden" : "block"}`}>
                    <div className="pl-4 border-l-2 pb-3">
                        <img src={logo} alt="" className="pt-2 h-20" />
                        <div className="flex flex-col">
                            <Link to="/" className='my-2' onClick={closeMenuBar}>HOME</Link>
                            <Link to="/portfolio" className='my-1' onClick={closeMenuBar}>PORTFOLIO</Link>
                            <Link to="/about-us" className='my-1' onClick={closeMenuBar}>ABOUT US</Link>
                            <Link to="/services" className='my-1' onClick={closeMenuBar}>SERVICES</Link>
                            <Link to="/gallery" className='my-1' onClick={closeMenuBar}>GALLERY</Link>
                            <Link to="/blogs" className='my-1' onClick={closeMenuBar}>BLOGS</Link>
                            {/* <Link to="/contact" className='my-1' onClick={closeMenuBar}>CONTACT</Link> */}
                            {/* <Link to="/on-going-project-list" className='my-1' onClick={closeMenuBar}>On GOING PROJECT</Link> */}
                            {/* <Link to="/blog-detail" className='my-1' onClick={closeMenuBar}>BLOG DETAIL</Link> */}
                            
                            {/* <Link to="/project-detail" className='my-1' onClick={closeMenuBar}>PROJECT DETAIL</Link> */}
                        </div>

                        <Button text={"Contact Us"} onClick={closeMenuBar} to="/contact" />

                    </div>
                </div>
            </div >
        </>
    );
}
