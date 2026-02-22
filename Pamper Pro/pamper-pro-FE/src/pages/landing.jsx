import React from 'react';
import HeroSection from '../components/landing/hero';
import SearchService from '../components/landing/searchService';
import DiscoverServices from '../components/landing/discoverServices';
import TopProfessionals from '../components/landing/topProfessionals';
import BeautiProfessional from '../components/landing/beautiProfessional';
import { ContactUs } from '../components/landing/contactUs';
import { Testimonials } from '../components/landing/testimonials';

const LandingPage = () => {
  return (
    <div className="app-container relative min-h-screen">
      <div className="relative">
        <HeroSection />
        <SearchService />
        <DiscoverServices />
        <TopProfessionals />
        <BeautiProfessional />
        <Testimonials />
        <ContactUs />
      </div>
    </div>
  );
};

export default LandingPage;
