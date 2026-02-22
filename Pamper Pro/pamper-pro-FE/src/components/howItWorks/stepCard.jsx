import React from 'react';

const StepCard = ({ stepNumber, description, icon: Icon, variant = 'dark' }) => {
  const isDark = variant === 'dark';

  return (
    <div className="flex flex-col items-center gap-[50px]">
      {/* Step Number Circle */}
      <div
        className={`w-16 h-16 rounded-full flex items-center justify-center border-2 font-semibold text-lg ${
          isDark
            ? 'bg-[#1C1C1C] border-[#494949] text-white'
            : 'bg-[#F3F3F3] border-[#A7A7A7] text-gray-700'
        }`}
      >
        {stepNumber}
      </div>

      {/* Card */}
      <div
        className={`w-full max-w-[280px] xl:max-w-[234px] min-h-[290px] rounded-[18px] px-[20px] xl:px-[26px] py-[18px] ${
          isDark ? 'bg-[#2D2D2D]' : 'bg-white'
        }`}
      >
        <div className="w-full h-[231px] flex flex-col items-start justify-between">
          <div className="w-[53px]! h-[53px]!">{Icon && <Icon />}</div>
          <p
            className={`font-normal text-[16px] sm:text-[18px] md:text-[20px] lg:text-[22px] leading-[121%] tracking-[-3%] w-full text-wrap ${
              isDark ? 'text-[#FAFAFA]' : 'text-[#1C1C1C]'
            }`}
          >
            {description}
          </p>
        </div>
      </div>
    </div>
  );
};

export default StepCard;
