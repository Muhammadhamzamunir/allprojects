import React, { useState } from 'react';
import ChevronDown from '../svgIcons/chevronDown';
import ChevronUp from '../svgIcons/chevronUp';
import { CardListSlot, TextSlot } from '../../modules/molecules/motionSlots';
const WhyItWorks = () => {
  const [expandedItem, setExpandedItem] = useState(2);

  const features = [
    {
      id: 0,
      title: 'Verified Professionals',
      description:
        'All our professionals are thoroughly vetted and verified to ensure quality and safety.',
      isExpanded: expandedItem === 0,
    },
    {
      id: 1,
      title: 'Transparent Pricing',
      description: "No hidden fees or surprises. See exactly what you'll pay before booking.",
      isExpanded: expandedItem === 1,
    },
    {
      id: 2,
      title: 'Easy to Use',
      description: 'From search to checkout, everything is designed for simplicity.',
      isExpanded: expandedItem === 2,
    },
    {
      id: 3,
      title: 'Secure Payments',
      description: 'Your payment information is protected with bank-level security.',
      isExpanded: expandedItem === 3,
    },
  ];

  const toggleItem = id => {
    setExpandedItem(expandedItem === id ? null : id);
  };

  return (
    <div className="w-full bg-[#FAFAFA] py-8 sm:py-10 lg:py-12">
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        <div className="max-w-[1440px] mx-auto">
          <div className="flex flex-col lg:flex-row gap-8 lg:gap-12 items-center">
            {/* Left Side - Image */}
            <div className="w-full lg:w-1/2">
              <div className="relative w-full h-[300px] sm:h-[400px] lg:h-[500px] xl:h-[600px] rounded-2xl overflow-hidden">
                <img
                  src="/whyItWorks/whyitworks.jpg"
                  alt="Professional at work"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>

            {/* Right Side - Content */}
            <div className="w-full lg:w-1/2">
              <div className="flex flex-col gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-8 lg:mb-10">
                <TextSlot>
                  <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
                    Why It Works
                  </h2>
                </TextSlot>
              </div>
              <CardListSlot>
                {/* Accordion Features */}
                <div className="space-y-4">
                  {features.map(feature => (
                    <div key={feature.id} className="border-b border-gray-200 pb-4">
                      <button
                        onClick={() => toggleItem(feature.id)}
                        className="w-full flex items-center justify-between text-left hover:opacity-80 transition-opacity duration-200 cursor-pointer"
                      >
                        <h3 className="text-[#1C1C1C] font-normal text-lg sm:text-xl lg:text-2xl leading-[1.5em] pr-4">
                          {feature.title}
                        </h3>
                        <div className="shrink-0">
                          {feature.isExpanded ? (
                            <ChevronUp className="w-5 h-5 text-[#1C1C1C]" />
                          ) : (
                            <ChevronDown className="w-5 h-5 text-[#1C1C1C]" />
                          )}
                        </div>
                      </button>

                      {feature.isExpanded && (
                        <div className="mt-3 pr-8">
                          <p className="text-[#666666] font-normal text-base sm:text-lg leading-[1.5em]">
                            {feature.description}
                          </p>
                        </div>
                      )}
                    </div>
                  ))}
                </div>
              </CardListSlot>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default WhyItWorks;
