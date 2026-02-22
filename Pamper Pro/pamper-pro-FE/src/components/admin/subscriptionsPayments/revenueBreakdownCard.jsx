import React from 'react';

const RevenueBreakdownCard = ({ planName, amount, variant = 'primary' }) => {
  const variants = {
    primary: 'bg-[#004C4C] text-white',
    accent: 'bg-[#AD971F] text-white',
  };

  return (
    <div
      className={`rounded-2xl p-6 font-outfit min-h-44 flex flex-col justify-between ${variants[variant] || variants.primary}`}
    >
      <h4 className="text-[22px] font-medium tracking-[-0.03em] text-white">{planName}</h4>
      <p className="text-5xl font-medium tracking-[-2px] leading-[1.2] text-white">
        ₦ {amount.toLocaleString()}
      </p>
    </div>
  );
};

export default RevenueBreakdownCard;
