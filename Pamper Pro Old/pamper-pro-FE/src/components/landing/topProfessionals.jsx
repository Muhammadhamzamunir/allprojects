import React from 'react';
import ProfileCard from './profileCard';
import { professionals } from '../../data/professionals';
import { TextSlot, CardListSlot } from '../../modules/molecules/motionSlots';

const TopProfessionals = ({ className = '' }) => {
  return (
    <div className={`w-full bg-[#FAFAFA] ${className}`}>
      <div className="px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-12">
        <div className="flex flex-col gap-[4px] mb-4 sm:mb-6 lg:mb-8">
          <TextSlot>
            <p className="text-[#004D4D] font-inter font-medium text-xs sm:text-sm md:text-[14px] leading-[1.429em] tracking-[0.06em] uppercase">
              TOP RATED
            </p>
          </TextSlot>
          <TextSlot>
            <p className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
              Meet Our
            </p>
          </TextSlot>
          <TextSlot>
            <p className="text-[#A4A4A4] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em] w-full mb-8 sm:mb-10 lg:mb-[50px]">
              Top Professionals
            </p>
          </TextSlot>
        </div>
        <CardListSlot className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {professionals.map((pro, idx) => (
            <ProfileCard key={idx} {...pro} />
          ))}
        </CardListSlot>
      </div>
    </div>
  );
};

export default TopProfessionals;
