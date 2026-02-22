import React from 'react';
import BackArrow from '../../svgIcons/backArrow';

const PlanPopularityCard = ({ planName, count, trend }) => {
  return (
    <div className="bg-white rounded-2xl p-6 font-outfit">
      <h4 className="text-[20px] font-light tracking-[-0.03em] text-[#1C1C1C] mb-4 max-w-40">
        {planName}
      </h4>
      <div className="">
        <p className="text-[64px] font-medium tracking-[-2px] leading-[1.2] text-[#1C1C1C]">
          {count}
        </p>
        <div
          className={`flex items-center gap-1 ${trend > 0 ? 'text-[#24C26A]' : 'text-[#DF0000]'}`}
        >
          <span className="text-[28px] font-medium">{trend}</span>
          <BackArrow
            className={`w-6 h-6 ${trend > 0 ? 'text-[#24C26A]' : 'text-[#DF0000] rotate-180'}`}
          />
        </div>
      </div>
    </div>
  );
};

export default PlanPopularityCard;
