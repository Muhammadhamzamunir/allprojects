import React, { useState } from 'react';
import ChevronDown from '../svgIcons/chevronDown';
import ChevronUp from '../svgIcons/chevronUp';
import { CardListSlot, TextSlot } from '../../modules/molecules/motionSlots';
import { faqsData } from '../../data/faqsData';
import DiscoverServicesBg from '../svgIcons/discoverServicesBg';

const FaqsAccordion = () => {
  const [expandedItem, setExpandedItem] = useState(null);

  const faqs = faqsData.map(faq => ({
    ...faq,
    isExpanded: expandedItem === faq.id,
  }));

  const toggleItem = id => {
    setExpandedItem(expandedItem === id ? null : id);
  };

  return (
    <div className="relative w-full bg-[#FAFAFA] py-8 sm:py-10 lg:py-12 mt-[calc(50px+2rem)]">
      <DiscoverServicesBg className="absolute  left-[-30%] w-full  h-full text-white! top-6 opacity-20" />
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        <div className="  relative z-10">
          <div className="w-full flex flex-col lg:flex-row justify-between gap-8">
            <div className="flex flex-col gap-2 sm:gap-3 md:gap-4 mb-6 sm:mb-8 lg:mb-10">
              <TextSlot>
                <h2 className="text-[#1C1C1C] font-normal text-[clamp(2rem,5vw,4rem)] leading-[1.208em] tracking-[-0.08em]">
                  FAQ Articles
                </h2>
              </TextSlot>
            </div>
            <CardListSlot>
              <div className="space-y-4 w-full lg:max-w-[600px]">
                {faqs.map(faq => (
                  <div
                    key={faq.id}
                    className={`bg-[#F3F3F3] rounded-lg p-4 transition-all duration-200 ${
                      faq.isExpanded ? 'pb-6' : ''
                    }`}
                  >
                    <button
                      onClick={() => toggleItem(faq.id)}
                      className="w-full flex items-center justify-between text-left hover:opacity-80 transition-opacity duration-200 cursor-pointer"
                    >
                      <h3
                        className={`text-[#1C1C1C] text-lg sm:text-xl lg:text-[22px]  leading-[1.2em] pr-4 ${
                          faq.isExpanded ? 'font-semibold' : 'font-normal'
                        }`}
                      >
                        {faq.question}
                      </h3>
                      <div className="shrink-0">
                        {faq.isExpanded ? (
                          <ChevronUp className="w-5 h-5 text-[#1C1C1C]" />
                        ) : (
                          <ChevronDown className="w-5 h-5 text-[#1C1C1C]" />
                        )}
                      </div>
                    </button>

                    {faq.isExpanded && (
                      <div className="mt-3 pr-8">
                        <p className="text-[#666666] font-normal text-base sm:text-lg leading-[1.5em]">
                          {faq.answer}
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
  );
};

export default FaqsAccordion;
