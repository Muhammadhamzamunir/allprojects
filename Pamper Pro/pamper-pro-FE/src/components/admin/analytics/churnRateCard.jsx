import React from 'react';

export default function ChurnRateCard({ planName, percentage }) {
  return (
    <div className="bg-[#E6EDED] rounded-[28px] p-6 font-outfit">
      <h4 className="text-[22px] font-medium tracking-[-0.03em] mb-4">{planName}</h4>
      <div className="flex flex-col items-start gap-2 bg-white rounded-xl p-3">
        <p className="text-base font-medium  leading-[1.2] text-[#1C1C1C]">{percentage}%</p>
        <div className="flex items-center justify-between gap-2 ">
          <div
            className={`flex items-center gap-1 w-3 h-3 rounded-full ${percentage > 0 ? 'bg-[#24C26A]' : 'bg-[#EB0004]'} text-[#EB0004]`}
          ></div>
          <p className="text-sm text-[#1C1C1C] font-medium">Churn Rate</p>
        </div>
      </div>
    </div>
  );
}
