import React, { useEffect, useRef, useState } from 'react';
import StepCard from './stepCard';
import { CardListSlot, TextSlot } from '../../modules/molecules/motionSlots';

const StepsSection = ({ title, steps, variant = 'dark' }) => {
  const isDark = variant === 'dark';
  const sectionRef = useRef(null);
  const [isVisible, setIsVisible] = useState(false);

  useEffect(() => {
    const element = sectionRef.current;
    if (!element) return;

    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true);
          observer.unobserve(entry.target);
        }
      },
      { root: null, rootMargin: '0px 0px -10% 0px', threshold: 0.15 }
    );

    observer.observe(element);

    return () => observer.disconnect();
  }, []);

  return (
    <div
      ref={sectionRef}
      className={`w-full mb-8 md:mb-[100px] bg-[#FAFAFA] transform transition-all duration-700 ease-out ${
        isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'
      }`}
    >
      <div className="px-4 sm:px-6 md:px-8 lg:px-12">
        <TextSlot>
          <h2 className="text-[#1C1C1C] font-normal text-[54px] sm:text-[64px] leading-[120.758%] tracking-[-5.12px] w-full mb-8 sm:mb-10 lg:mb-[50px]">
            {title}
          </h2>
        </TextSlot>
        {/* Container */}
        <div className={`rounded-[28px] p-8 md:p-12 ${isDark ? 'bg-[#1C1C1C]' : 'bg-[#F3F3F3]'}`}>
          {/* Timeline with connecting line */}
          <div className="relative mb-16">
            {/* Connecting Line */}
            <div
              className={`absolute top-8 left-[10%] right-[10%] border-t ${
                isDark ? 'border-t-[#494949]' : 'border-t-[#A7A7A7]'
              } hidden xl:block`}
            ></div>
            {/* Steps Grid */}
            <CardListSlot>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 md:gap-6 lg:gap-8 relative">
                {steps.map(step => (
                  <React.Fragment key={step.stepNumber}>
                    {/* Step Card */}
                    <div className="relative z-10">
                      <StepCard
                        stepNumber={step.stepNumber}
                        description={step.description}
                        icon={step.icon}
                        variant={variant}
                      />
                    </div>
                  </React.Fragment>
                ))}
              </div>
            </CardListSlot>
          </div>
        </div>
      </div>
    </div>
  );
};

export default StepsSection;
