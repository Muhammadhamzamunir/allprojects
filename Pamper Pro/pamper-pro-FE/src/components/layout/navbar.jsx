import React, { useState, useEffect } from 'react';
import Button from '../../modules/atoms/button';
import MobileMenu from './mobileMenu';
import logo from '/landingPage/logo.png';
import { useNavigate, useLocation } from 'react-router-dom';

const urlToLinkMap = {
  '/': 'Home',
  '/how-it-works': 'How It works',
  '/about-us': 'About Us',
  '/pamperpro-banter': 'Pamperpro Banter',
};

const Navbar = ({ theme = 'light' }) => {
  const [activeLink, setActiveLink] = useState('Home');
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isScrolled, setIsScrolled] = useState(false);
  const logo1 = '/landingPage/logo1.svg';
  const location = useLocation();
  useEffect(() => {
    const currentPath = location.pathname;
    const linkName = urlToLinkMap[currentPath];
    if (linkName) {
      setActiveLink(linkName);
    } else {
      setActiveLink('');
    }
  }, [location.pathname]);

  useEffect(() => {
    const handleScroll = () => {
      const scrollTop = window.scrollY;
      setIsScrolled(scrollTop > 50);
    };

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const linkStyle = linkName => {
    return activeLink === linkName
      ? ` font-normal text-[14px] rounded-xl p-[10px] ${theme === 'transparent' || theme === 'dark' ? 'bg-[#FAFAFA]/20' : 'bg-[#FAFAFA]'} cursor-pointer`
      : ' font-normal text-[14px] px-[10px] cursor-pointer';
  };

  const toggleMobileMenu = () => {
    setIsMobileMenuOpen(!isMobileMenuOpen);
  };

  const closeMobileMenu = () => {
    setIsMobileMenuOpen(false);
  };

  const navigate = useNavigate();

  return (
    <>
      <nav
        className={`w-full px-4 sm:px-6 md:px-8 lg:px-[10px] xl:px-[48px] py-6 fixed top-0 left-0 z-50 transition-all duration-200 ${theme === 'transparent' ? (isScrolled ? 'bg-black/60 backdrop-blur-sm' : 'bg-transparent') : theme === 'dark' ? 'bg-[#1C1C1C]' : 'bg-[#FAFAFA]'}`}
      >
        <div className="flex items-center justify-between">
          <div className="flex items-center gap-2 z-50">
            <img
              src={logo}
              alt="PamperPro Logo"
              className={`z-50 h-6 sm:h-8 ${theme === 'transparent' || theme === 'dark' ? '' : 'filter invert'}`}
            />
            <span className="gap-2">
              <img
                src={logo1}
                alt="PamperPro Logo"
                className={`z-50 h-6 sm:h-8 ${theme === 'transparent' || theme === 'dark' ? '' : ' filter invert'}`}
              />
            </span>
          </div>

          <div
            className={`hidden lg:flex items-center justify-center gap-[10px] p-[8px] rounded-2xl ${theme === 'transparent' || theme === 'dark' ? 'bg-white/20 backdrop-blur-xl text-white!' : 'bg-[#B9B9B9]/20  backdrop-blur-xl text-[#1C1C1C]!'} w-full max-w-[440px] h-[54px] mr-[-10px] xl:mr-[-100px]`}
          >
            <span className={linkStyle('Home')} onClick={() => navigate('/')}>
              Home{' '}
            </span>
            <span className={linkStyle('How It works')} onClick={() => navigate('/how-it-works')}>
              How It works{' '}
            </span>
            <span className={linkStyle('About Us')} onClick={() => navigate('/about-us')}>
              About Us{' '}
            </span>
            <span
              className={linkStyle('Pamperpro Banter')}
              onClick={() => navigate('/pamperpro-banter')}
            >
              Pamperpro Banter{' '}
            </span>
          </div>

          <div className="hidden lg:flex items-center gap-3">
            <Button
              onClick={() => navigate('/login')}
              variant="secondary"
              className="w-[151.5px]"
              size="sm"
            >
              Login
            </Button>
            <Button
              onClick={() => navigate('/signup')}
              variant="primary"
              className={`w-[151.5px] ${theme === 'transparent' || theme === 'dark' ? 'text-white' : 'text-[#1C1C1C]! border-[#1C1C1C]!'}`}
              size="sm"
            >
              Sign Up
            </Button>
          </div>

          <button
            onClick={toggleMobileMenu}
            className={`lg:hidden text-white p-2 hover:bg-white/10 rounded-lg transition-colors z-50 ${theme === 'transparent' || theme === 'dark' ? 'text-white' : 'text-[#1C1C1C]! border-[#1C1C1C]!'}`}
            aria-label="Open menu"
          >
            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          </button>
        </div>
      </nav>

      <MobileMenu
        isOpen={isMobileMenuOpen}
        onClose={closeMobileMenu}
        activeLink={activeLink}
        setActiveLink={setActiveLink}
      />
    </>
  );
};

export default Navbar;
