import React from 'react';
import HeroSection from '../components/howItWorks/hero';
import StepsSection from '../components/howItWorks/steps';
import WhyItWorks from '../components/howItWorks/whyItWorks';
import { clientSteps, professionalSteps } from '../data/howItWorksSteps';
import SearchService from '../components/landing/searchService';
import { ContactUs } from '../components/landing/contactUs';

const HowItWorksPage = () => {
  return (
    <div className="app-container relative min-h-screen">
      <HeroSection />
      <SearchService />
      <StepsSection title="For Clients" steps={clientSteps} variant="dark" />
      <StepsSection title="For Professionals" steps={professionalSteps} variant="light" />
      <WhyItWorks />
      <ContactUs />
    </div>
  );
};

export default HowItWorksPage;
