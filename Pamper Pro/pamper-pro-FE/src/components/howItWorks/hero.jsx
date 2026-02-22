import React from 'react';
import heroImage from '/howItWorks/heroImage.jpg';
import Button from '../../modules/atoms/button';
import { TextSlot, BlockSlot, TextSplitAnimationSlot } from '../../modules/molecules/motionSlots';

const HeroSection = () => {
  return (
    <div
      className="flex items-end pb-6  px-4 sm:px-6 md:px-8 relative bg-cover bg-top bg-no-repeat h-screen w-full"
      style={{
        backgroundImage: `url(${heroImage})`,
      }}
    >
      <div className="relative z-10 w-full  mx-auto flex flex-col md:flex-row items-center justify-between md:gap-40">
        <div className="flex-1 text-left w-full">
          <TextSlot>
            <h1 className="text-white font-regular text-[48px] leading-[121%] tracking-[-7%]">
              How <br />
              PamperPro Works
            </h1>
          </TextSlot>
        </div>

        <div className="flex-1 flex flex-col items-start gap-6 w-full ">
          <TextSplitAnimationSlot>
            <p className="font-regular text-[24px] leading-[150%] text-[#fff] max-w-[514px] w-full">
              Booking beauty, grooming, and wellness services
              <br />
              made simple, secure, and stress-free.
            </p>
          </TextSplitAnimationSlot>
          <BlockSlot>
            <Button variant="secondary" size="sm">
              Get Started
            </Button>
          </BlockSlot>
        </div>
      </div>
    </div>
  );
};

export default HeroSection;
