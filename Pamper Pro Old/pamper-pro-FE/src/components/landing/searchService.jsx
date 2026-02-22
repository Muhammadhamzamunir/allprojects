import React from 'react';
import { useLocation } from 'react-router-dom';
// eslint-disable-next-line no-unused-vars
import { motion } from 'framer-motion';
import IconsLongCard from './iconsLongCard';
import { steps } from '../../data/serviceSteps';
import MagnifyingGlass from '../svgIcons/magnifyingGlass';
import Book from '../svgIcons/book';
import Heart from '../svgIcons/heart';
import { BlockSlot, TextSlot } from '../../modules/molecules/motionSlots';
const iconMap = {
  MagnifyingGlass,
  Book,
  Heart,
};

const SearchService = () => {
  const location = useLocation();
  const isHowItWorks = location.pathname === '/how-it-works';

  return (
    <div className="w-full mb-8 md:mb-[100px] bg-[#FAFAFA] pb-1">
      <div className="px-4 sm:px-6 md:px-8 lg:px-12 pt-8 sm:pt-10 lg:pt-12">
        {isHowItWorks ? (
          <TextSlot>
            <h2 className="text-[#1C1C1C] font-normal text-[64px] leading-[120.758%] tracking-[-5.12px] w-full mb-8 sm:mb-10 lg:mb-[50px]">
              Quick Steps
            </h2>
          </TextSlot>
        ) : (
          <TextSlot>
            <h2 className="text-[#1C1C1C] font-outfit font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em] w-full mb-8 sm:mb-10 lg:mb-[50px]">
              {'From Search to'}
              <br />
              {'Service in Just'}{' '}
              <span className="text-[#A4A4A4] font-normal">{'Three Easy Steps'}</span>
            </h2>
          </TextSlot>
        )}
        <BlockSlot>
          <div className="flex flex-col lg:flex-row gap-0">
            {steps.map((step, index) => {
              const IconComponent = iconMap[step.iconType];
              return (
                <IconsLongCard
                  key={index}
                  index={index}
                  icon={IconComponent ? <IconComponent /> : null}
                  title={step.title}
                  description={step.description}
                  borderRadius={step.borderRadius}
                  onButtonClick={() => console.log(`${step.title} clicked`)}
                />
              );
            })}
          </div>
        </BlockSlot>
      </div>
    </div>
  );
};

export default SearchService;
