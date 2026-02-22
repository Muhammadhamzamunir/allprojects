import React, { useState, useEffect } from 'react';
import { Menu, X, ChevronRight, LogIn, UserPlus } from 'lucide-react';

const TopHeader = () => {
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    
    // Handle scroll effect for header
    useEffect(() => {
        const handleScroll = () => {
            setScrolled(window.scrollY > 20);
        };
        
        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    const scrollToSection = (id) => {
        const section = document.getElementById(id);
        if (section) {
            section.scrollIntoView({ behavior: 'smooth' });
            setIsMenuOpen(false);
        }
    };

    return (
        <header className={`fixed w-full z-50 transition-all duration-300 ${
            scrolled ? "bg-gray-900/95 backdrop-blur-md shadow-lg py-2" : "bg-transparent py-4"
        }`}>
            <div className="container mx-auto flex justify-between items-center px-4 md:px-8">
                {/* Logo */}
                <div className="flex items-center">
                    <div className="mr-3 bg-blue-500 rounded-full p-2 flex items-center justify-center">
                        <svg viewBox="0 0 24 24" className="w-6 h-6 text-white" fill="none" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" 
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h1 className="text-2xl md:text-3xl font-bold text-gray-400">
                        <span className="text-blue-400">Smart</span>Inventory
                    </h1>
                </div>

                {/* Desktop Navigation */}
                <nav className="hidden md:flex items-center space-x-1">
                    <NavItem href="/" label="Home" />
                    <NavItem onClick={() => scrollToSection('FeaturesHighlights')} label="Features" />
                    <NavItem onClick={() => scrollToSection('pricing')} label="Pricing" />
                    <NavItem onClick={() => scrollToSection('contact')} label="Contact" />
                    
                    <div className="ml-4 flex space-x-3">
                        <a href="/login" className="group relative rounded-md bg-transparent border border-blue-500 px-5 py-2 overflow-hidden">
                            <span className="absolute w-0 h-full bg-blue-500 top-0 left-0 transition-all duration-300 group-hover:w-full -z-10"></span>
                            <span className="flex items-center text-blue-400 group-hover:text-white transition-colors duration-300">
                                <LogIn size={18} className="mr-2" /> 
                                Log In
                            </span>
                        </a>
                          {/* Register Button */}
        <a href="/register" className="group relative rounded-md bg-blue-500 px-5 py-2 overflow-hidden">
            <span className="absolute w-0 h-full bg-blue-700 top-0 left-0 transition-all duration-300 group-hover:w-full -z-10"></span>
            <span className="flex items-center text-white group-hover:text-gray-100 transition-colors duration-300">
                <UserPlus size={18} className="mr-2" /> 
                Register
            </span>
        </a>
                      
                    </div>
                </nav>

                {/* Mobile Menu Button */}
                <button 
                    onClick={() => setIsMenuOpen(!isMenuOpen)} 
                    className="md:hidden focus:outline-none p-2 bg-gray-800 rounded-md hover:bg-gray-700 transition-colors"
                >
                    {isMenuOpen ? (
                        <X className="w-6 h-6 text-white" />
                    ) : (
                        <Menu className="w-6 h-6 text-white" />
                    )}
                </button>
            </div>

            {/* Mobile Navigation */}
            <div className={`md:hidden bg-gray-800 overflow-hidden transition-all duration-300 ease-in-out ${
                isMenuOpen ? "max-h-96" : "max-h-0"
            }`}>
                <nav className="flex flex-col px-4 py-2 space-y-3">
                    <MobileNavItem href="/" label="Home" />
                    <MobileNavItem onClick={() => scrollToSection('FeaturesHighlights')} label="Features" />
                    <MobileNavItem onClick={() => scrollToSection('pricing')} label="Pricing" />
                    <MobileNavItem onClick={() => scrollToSection('contact')} label="Contact" />
                    
                    <div className="flex flex-col space-y-3 pt-2">
                        <a href="/login" className="bg-transparent border border-blue-500 rounded-md py-2 text-center">
                            <span className="flex items-center justify-center text-blue-400">
                                <LogIn size={18} className="mr-2" /> 
                                Log In
                            </span>
                        </a>
                       
                    </div>
                </nav>
            </div>
        </header>
    );
};

// Desktop Navigation Item Component
const NavItem = ({ href, onClick, label }) => {
    if (href) {
        return (
            <a 
                href={href}
                className="relative px-3 py-2 font-medium text-gray-400 hover:text-white transition-colors group"
            >
                {label}
                <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
        );
    }
    
    return (
        <button 
            onClick={onClick}
            className="relative px-3 py-2 font-medium text-gray-300 hover:text-gray-400 transition-colors group"
        >
            {label}
            <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-400 transition-all duration-300 group-hover:w-full"></span>
        </button>
    );
};

// Mobile Navigation Item Component
const MobileNavItem = ({ href, onClick, label }) => {
    if (href) {
        return (
            <a 
                href={href}
                className="flex justify-between items-center p-2 rounded-md hover:bg-gray-700 text-gray-300 hover:text-white transition-colors"
            >
                {label}
                <ChevronRight size={18} className="text-gray-500" />
            </a>
        );
    }
    
    return (
        <button 
            onClick={onClick}
            className="flex justify-between items-center w-full p-2 rounded-md hover:bg-gray-700 text-gray-300 hover:text-white transition-colors text-left"
        >
            {label}
            <ChevronRight size={18} className="text-gray-500" />
        </button>
    );
};

export default TopHeader;