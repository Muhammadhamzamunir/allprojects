import React from 'react';
import heroImage from '/landingPage/image2.png';
import Button from '../../modules/atoms/button';
import IconButton from '../../modules/molecules/iconButton';
import Arrow3 from '../svgIcons/arrow3';
import Input from '../../modules/atoms/input';
import PinLocation from '../svgIcons/pinLocation';
import { TextSlot, TextSplitAnimationSlot, BlockSlot } from '../../modules/molecules/motionSlots';

const HeroSection = () => {
  return (
    <div
      className="flex items-end pb-6 sm:pb-8 lg:pb-15 xl:pb-20   pt-[88px] sm:pt-[96px] md:pt-[104px] lg:pt-20 px-4 sm:px-6 md:px-8 relative bg-cover bg-top bg-no-repeat min-h-screen w-full"
      style={{
        backgroundImage: `url(${heroImage})`,
      }}
    >
      <BlockSlot className="flex flex-col gap-4 sm:gap-5 md:gap-6 relative z-10">
        <TextSlot>
          <h1 className="text-white font-normal mt-16 text-[clamp(2rem,min(8vw,8vh),4.625rem)] sm:text-[clamp(2.5rem,min(8vw,7vh),4.625rem)] md:text-[clamp(3rem,min(7vw,6vh),4.625rem)] lg:text-[clamp(3.5rem,min(8vw,8vh),4.625rem)] leading-[100%] tracking-[-0.09em] w-full md:leading-16 xl:leading-20">
            PamperPro
            <br />
            Luxury Beauty,
            <br />
            Delivered to You
          </h1>
        </TextSlot>
          <TextSplitAnimationSlot>
            <p className="text-white font-normal text-[clamp(1rem,4vw,1.5rem)] leading-[1.5em]">
              Discover Nigeria's finest beauty professionals,
              <br />
              right at your doorstep.
            </p>
          </TextSplitAnimationSlot>
          <BlockSlot className="inline-flex flex-col gap-2.5 p-2.5 rounded-[20px] bg-[#FAFAFA]/17 w-fit max-w-full">
            <BlockSlot className="flex flex-col sm:flex-row gap-2 sm:gap-1.5">
              <div className="flex-1">
                <Input
                  variant="primary"
                  type="text"
                  placeholder="Lagos"
                  containerClassName="w-full sm:w-[153px] h-[41px] bg-[#FAFAFA] rounded-[45px] py-2.5 pr-1 pl-2.5"
                  className="flex-1 text-[15px] leading-[100%] placeholder:text-black p-0 pl-2.5"
                  leftIcon={<PinLocation />}
                />
              </div>
              <div className="flex-1 sm:flex-none sm:w-[302px]">
                <Input
                  variant="primary"
                  type="text"
                  placeholder="Stylist, Salon"
                  containerClassName="w-full sm:w-[302px] h-[41px] bg-[#FAFAFA] rounded-[45px] py-2.5 pr-1 pl-2.5"
                  className="flex-1 text-[15px] leading-[100%] placeholder:text-[#A4A4A4] p-0 pl-2.5"
                  rightIcon={
                    <IconButton
                      icon={<Arrow3 />}
                      variant="gold"
                      shape="none"
                      className="w-[50px] h-[32px] rounded-[25px] py-3 px-[21px]"
                      ariaLabel="go to"
                    />
                  }
                />
              </div>
            </BlockSlot>
            <BlockSlot className="flex flex-col sm:flex-row items-center gap-3 sm:gap-5">
              <Button variant="secondary" size="sm" className="w-full sm:w-auto">
                Search Professionals
              </Button>
              <Button variant="primary" size="sm" className="w-full sm:w-auto">
                Join as a Professional
              </Button>
            </BlockSlot>
          </BlockSlot>
        </BlockSlot>
    </div>
  );
};

export default HeroSection;
