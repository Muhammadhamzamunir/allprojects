import React from 'react';
import Button from '../../modules/atoms/button';
import { BlockSlot } from '../../modules/molecules/motionSlots';
const MissionSection = () => {
  return (
    <div className="bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 pt-8 sm:pt-10 lg:pt-16 pb-8">
      <div className="w-full">
        <BlockSlot>
          <div className="grid grid-cols-1  lg:grid-cols-4 gap-0">
            <div className="flex flex-col gap-16 p-6 border border-solid border-[#1c1c1c] rounded-t-[28px] sm:rounded-t-[28px] lg:rounded-[28px_0px_0px_28px] min-h-[282px]">
              <div className="font-normal text-[#1c1c1c] text-4xl sm:text-5xl lg:text-[64px] tracking-[-5.12px] leading-[77.3px]">
                95%+
              </div>
              <div className="font-normal text-[#1c1c1c] text-xl sm:text-2xl lg:text-[28px] tracking-[0] leading-[33.8px]">
                Client satisfaction <br />
                rate
              </div>
            </div>

            <div className="flex flex-col gap-16 p-6 border border-solid border-[#1c1c1c] sm:rounded-none lg:rounded-none min-h-[282px]">
              <div className="font-normal text-[#1c1c1c] text-4xl sm:text-5xl lg:text-[64px] tracking-[-5.12px] leading-[77.3px]">
                500+
              </div>
              <div className=" font-normal text-[#1c1c1c] text-xl sm:text-2xl lg:text-[28px] tracking-[0] leading-[33.8px]">
                Verified <br />
                professionals
              </div>
            </div>

            <div className="flex flex-col justify-between p-6 border border-solid border-[#1c1c1c] sm:rounded-none lg:rounded-none min-h-[282px]">
              <div className="font-normal text-[#1c1c1c] text-4xl sm:text-5xl lg:text-[64px] tracking-[-5.12px] leading-[77.3px]">
                10,000+
              </div>
              <div className=" font-normal text-[#1c1c1c] text-xl sm:text-2xl lg:text-[28px] tracking-[0] leading-[33.8px]">
                Bookings <br />
                completed
              </div>
            </div>

            <div className="flex flex-col justify-between p-6 border border-solid border-[#1c1c1c] rounded-b-[28px] sm:rounded-b-[28px] lg:rounded-[0px_28px_28px_0px] min-h-[282px]">
              <div className="font-normal text-[#1c1c1c] text-4xl sm:text-5xl lg:text-[64px] tracking-[-5.12px] leading-[77.3px]">
                15+
              </div>
              <div className=" font-normal text-[#1c1c1c] text-xl sm:text-2xl lg:text-[28px] tracking-[0] leading-[33.8px]">
                Service categories <br />
                available
              </div>
            </div>
          </div>
        </BlockSlot>
      </div>
    </div>
  );
};

export default MissionSection;
