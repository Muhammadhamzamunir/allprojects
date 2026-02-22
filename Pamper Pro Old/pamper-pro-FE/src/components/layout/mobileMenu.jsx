import React, { useEffect } from 'react';
import logo from '/landingPage/logo.png';
import logo1 from '/landingPage/logo1.svg';
import Button from '../../modules/atoms/button';
import { useNavigate, useLocation } from 'react-router-dom';

const urlToLinkMap = {
  '/': 'Home',
  '/how-it-works': 'How It works',
  '/about-us': 'About Us',
  '/pamperpro-banter': 'Pamperpro Banter',
};

const MobileMenu = ({ isOpen, onClose, activeLink, setActiveLink }) => {
  const navigate = useNavigate();
  const location = useLocation();

  const pathMap = {
    Home: '/',
    'How It works': '/how-it-works',
    'About Us': '/about-us',
    'Pamperpro Banter': '/pamperpro-banter',
  };
  useEffect(() => {
    const currentPath = location.pathname;
    const linkName = urlToLinkMap[currentPath];
    if (linkName) {
      setActiveLink(linkName);
    }
  }, [location.pathname, setActiveLink]);
  const handleLinkClick = () => {
    onClose();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const menuItems = ['Home', 'How It works', 'About Us', 'Pamperpro Banter'];

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-50 bg-black animate-in fade-in duration-300">
      <div className="flex items-center justify-between px-4 sm:px-6 py-4 sm:py-6 border-b border-gray-800">
        <div className="flex items-center gap-2">
          <img src={logo} alt="PamperPro Logo" className="h-6 sm:h-8" />
          <img src={logo1} alt="PamperPro Logo" className="h-6 sm:h-8" />
        </div>

        <button
          onClick={onClose}
          className="text-white p-2 hover:bg-white/10 rounded-lg transition-colors"
          aria-label="Close menu"
        >
          <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth={2}
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <div className="px-4 sm:px-6 py-6 sm:py-8 flex-1">
        <nav className="space-y-1">
          {menuItems.map((item, index) => (
            <button
              key={item}
              onClick={() => {
                handleLinkClick();
                const path = pathMap[item];
                if (path) {
                  navigate(path);
                }
              }}
              className={`w-full text-left px-4 py-3 sm:py-4 rounded-xl transition-all duration-200 animate-in slide-in-from-left-4 ${
                activeLink === item
                  ? 'bg-gray-800 text-white shadow-lg'
                  : 'text-white hover:bg-white/10'
              }`}
              style={{ animationDelay: `${index * 100}ms` }}
            >
              <span className="text-base sm:text-lg font-medium">{item}</span>
            </button>
          ))}
        </nav>
      </div>

      <div className="px-4 sm:px-6 pb-6 sm:pb-8 space-y-3 border-t border-gray-800 pt-4 sm:pt-6">
        <Button
          variant="secondary"
          className="w-full h-12 text-base! font-normal rounded-xl"
          onClick={() => {
            console.log('Login clicked');
            onClose();
          }}
        >
          Login
        </Button>
        <Button
          variant="primary"
          className="w-full h-12 text-base! font-normal rounded-xl"
          onClick={() => {
            console.log('Sign Up clicked');
            onClose();
          }}
        >
          Sign Up
        </Button>
      </div>
    </div>
  );
};

export default MobileMenu;
