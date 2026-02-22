import React from 'react';
import { Link } from 'react-router-dom';
import FooterText from '../svgIcons/footerText';
import InstgramIcon from '../svgIcons/instgramIcon';
import FacebookIcon from '../svgIcons/facebookIcon';
import { TextSlot, BlockSlot, CardListSlot } from '../../modules/molecules/motionSlots';
const Footer = ({ theme = 'light' }) => {
  const isDark = theme === 'dark';

  return (
    <footer
      className={`relative w-full pt-12 md:pt-16 ${isDark ? 'bg-[#1C1C1C]' : 'bg-[#F5F5F5]'}`}
    >
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        {/* Main Footer Content */}
        <div className="relative z-10">
          <hr className="border-t border-[#E0E0E0] my-12" />
          <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-8 md:mb-12">
            {/* Left Side - Contact Info */}
            <div className="mb-8 lg:mb-0">
              <TextSlot>
                <h3
                  className={`font-medium text-2xl md:text-[35px] mb-[26px] leading-[19.5px] tracking-[-1.1%] ${isDark ? 'text-[#FAFAFA]' : 'text-[#222222]'}`}
                >
                  Get in touch with us.
                </h3>
              </TextSlot>
              {/* Social Media Icons */}
              <div className="flex gap-4 mb-8">
                <TextSlot>
                  <a href="#">
                    <FacebookIcon color={isDark ? '#FAFAFA' : '#222222'} />
                  </a>
                  <a href="#">
                    <InstgramIcon color={isDark ? '#FAFAFA' : '#222222'} />
                  </a>
                </TextSlot>
              </div>

              {/* Contact Details */}
              <div>
                <h4
                  className={`font-medium text-[20px] leading-[19.5px] tracking-[-7%] mb-4 ${isDark ? 'text-[#FAFAFA]' : 'text-[#222222]'}`}
                >
                  Contacts
                </h4>
                <div className="flex md:flex-row flex-col gap-[21px]">
                  <TextSlot>
                    <p className={`font-medium text-base leading-[19.5px] text-[#888888]`}>
                      <span className={isDark ? 'text-[#FAFAFA]' : 'text-[#222222]'}>Email:</span>{' '}
                      info@pamperper.us
                    </p>
                  </TextSlot>
                  <TextSlot>
                    <p className={`font-medium text-base leading-[19.5px] text-[#888888]`}>
                      <span className={isDark ? 'text-[#FAFAFA]' : 'text-[#222222]'}>Phone:</span>{' '}
                      +1 (111) 222 3333
                    </p>
                  </TextSlot>
                </div>
              </div>
            </div>

            {/* Right Side - Navigation Links */}
            <div className="flex flex-col md:flex-row gap-4 md:gap-6 lg:gap-8">
              <TextSlot>
                <Link
                  to="/"
                  className={`font-medium text-base uppercase leading-[19.5px] transition-colors duration-200 ${
                    isDark
                      ? 'text-[#FAFAFA] hover:text-gray-300'
                      : 'text-[#222222] hover:text-[#666666]'
                  }`}
                >
                  HOME
                </Link>
              </TextSlot>
              <TextSlot>
                <Link
                  to="/about-us"
                  className={`font-medium text-base uppercase leading-[19.5px] transition-colors duration-200 ${
                    isDark
                      ? 'text-[#FAFAFA] hover:text-gray-300'
                      : 'text-[#1C1C1C] hover:text-[#666666]'
                  }`}
                >
                  ABOUT US
                </Link>
              </TextSlot>
              <TextSlot>
                <Link
                  to="/how-it-works"
                  className={`font-medium text-base uppercase leading-[19.5px] transition-colors duration-200 ${
                    isDark
                      ? 'text-[#FAFAFA] hover:text-gray-300'
                      : 'text-[#1C1C1C] hover:text-[#666666]'
                  }`}
                >
                  HOW IT WORKS
                </Link>
                <Link
                  to="/pamperpro-banter"
                  className={`font-medium text-base uppercase leading-[19.5px] transition-colors duration-200 ${
                    isDark
                      ? 'text-[#FAFAFA] hover:text-gray-300'
                      : 'text-[#1C1C1C] hover:text-[#666666]'
                  }`}
                >
                  PAMPERPRO BANTER
                </Link>
              </TextSlot>
              <TextSlot>
                <Link
                  to="/faqs"
                  className={`font-medium text-base uppercase leading-[19.5px] transition-colors duration-200 ${
                    isDark
                      ? 'text-[#FAFAFA] hover:text-gray-300'
                      : 'text-[#1C1C1C] hover:text-[#666666]'
                  }`}
                >
                  FAQS
                </Link>
              </TextSlot>
            </div>
          </div>

          {/* Bottom Section */}
          <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between ">
            {/* Copyright */}
            <p className={`text-sm mb-4 sm:mb-0 ${isDark ? 'text-[#888888]' : 'text-[#999999]'}`}>
              PAMPERPRO, 2025 All rights reserved
            </p>

            {/* Legal Links */}
            <div className="flex gap-6">
              <a
                href="/privacy-policy"
                className={`text-sm transition-colors duration-200 ${
                  isDark
                    ? 'text-[#888888] hover:text-[#FAFAFA]'
                    : 'text-[#999999] hover:text-[#222222]'
                }`}
              >
                Privacy & Policy
              </a>
              <a
                href="/privacy-policy"
                className={`text-sm transition-colors duration-200 ${
                  isDark
                    ? 'text-[#888888] hover:text-[#FAFAFA]'
                    : 'text-[#999999] hover:text-[#222222]'
                }`}
              >
                Terms and Conditions
              </a>
            </div>
          </div>
        </div>
        <BlockSlot>
          <div className="w-full h-auto ">
            <FooterText />
          </div>
        </BlockSlot>
      </div>
    </footer>
  );
};

export default Footer;
