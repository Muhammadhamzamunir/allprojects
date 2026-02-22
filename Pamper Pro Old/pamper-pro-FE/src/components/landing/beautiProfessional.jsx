import React from 'react';
import VerifiedIcon from '../svgIcons/verifiedIccon';
import Button from '../../modules/atoms/button';
import { TextSlot, TextSplitAnimationSlot, BlockSlot } from '../../modules/molecules/motionSlots';

export default function BeautiProfessional() {
  return (
    <div>
      <div className="relative xl:min-h-[734px] bg-[#FAFAFA] overflow-hidden">
        <div className="top-[calc(50.00%_-_6px)] left-[-203px] w-[868px] h-[925px] bg-[#1c55e00a] rounded-[434px/462.38px] absolute rotate-180" />

        <div className="hidden lg:block top-[calc(50.00%_-_44px)] left-[-265px] w-[806px] h-[859px] bg-[#004c4c] rounded-[403px/429.35px] absolute rotate-180" />

        <div className="relative px-4 sm:px-6 md:px-8 lg:px-16 py-8 sm:py-12 md:py-16 lg:py-20">
          <div className="flex flex-col lg:flex-row items-start gap-16 lg:gap-20 xl:gap-28 2xl:gap-36">
            <BlockSlot className="2xl:ml-40 xl:ml-16 relative w-full lg:w-auto flex-shrink-0">
              <div className="relative w-full max-w-[300px] lg:max-w-[360px] xl:max-w-[432px] xl:max-h-[496px] mx-auto lg:mx-0">
                <img
                  className="w-full h-auto object-cover"
                  alt="Beauty Professional"
                  src="/landingPage/beautyProfessional.png"
                />

                <div className="absolute -bottom-8 -left-6">
                  <VerifiedIcon className="w-[80px] h-[80px] lg:w-[120px] lg:h-[120px]" />
                </div>
              </div>
            </BlockSlot>

            <div className="flex flex-1 flex-col items-start gap-6 sm:gap-8 lg:gap-[43px] w-full lg:max-w-[600px] xl:max-w-[700px]">
              <div className="flex flex-col items-start gap-4 sm:gap-5 w-full">
                <TextSlot>
                  <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
                    <span className="text-[#1c1c1c]">
                      Are You a Beauty or <br />
                      Wellness{' '}
                    </span>
                    <span className="text-[#a4a4a4]">Professional</span>
                  </h2>
                </TextSlot>

                <TextSplitAnimationSlot>
                  <p className="font-normal text-[#1c1c1c] text-sm sm:text-base lg:text-lg leading-[1.4] w-full">
                    Join PamperPro and grow your business with confidence. It helps you manage
                    online bookings effortlessly while keeping payments secure and reliable. With
                    powerful tools, you can streamline daily tasks and focus on what matters most.
                    Plus, build lasting relationships by turning clients into loyal customers.
                  </p>
                </TextSplitAnimationSlot>
              </div>
              <BlockSlot>
                <Button
                  variant="secondary"
                  size="sm"
                  className="w-full sm:w-auto sm:min-w-[180px] px-6 py-3.5 rounded-[14px] text-sm sm:text-base"
                >
                  Get Started Now
                </Button>
              </BlockSlot>
              {/* <button className="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-[#004c4c] rounded-[14px] text-white text-sm sm:text-base font-normal hover:bg-[#003a3a] transition-colors duration-200">
                               
                            </button> */}
            </div>
          </div>
        </div>

        {/* Bottom border */}
        <div className="absolute bottom-0 left-0 w-full h-1 sm:h-2 lg:h-3 bg-[#004c4c]" />
      </div>
    </div>
  );
}
