import React from 'react';
const formatPrice = (amount, currency = 'ngn') => {
  if (!amount && amount !== 0) return 'Free';
  const formatted = new Intl.NumberFormat('en-NG', {
    style: 'currency',
    currency: currency.toUpperCase(),
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount);
  return formatted.replace('NGN', '₦');
};

const formatInterval = interval => {
  if (interval === 'month') return '/mo';
  if (interval === 'year') return '/yr';
  return '';
};
const PlanCard = ({ plan, onEdit }) => {
  const priceDisplay =
    plan.priceAmount === 0
      ? 'Free'
      : `${formatPrice(plan.priceAmount, plan.currency)}${formatInterval(plan.interval)}`;

  return (
    <div className="bg-white rounded-2xl p-6 flex flex-col h-full">
      <div className="flex-1">
        <h3 className="text-[18px] font-normal text-center text-[#676767] mb-3 font-outfit">
          {plan.name}
        </h3>
        <p className="text-[32px] text-center font-bold text-[#1C1C1C] mb-4 font-outfit leading-10">
          {priceDisplay}
        </p>
        <div className="space-y-2 mb-6">
          {plan.features &&
            Array.isArray(plan.features) &&
            plan.features.map((feature, index) => (
              <p
                key={index}
                className="text-base text-center text-[#676767] font-normal  font-outfit"
              >
                {feature}
              </p>
            ))}
        </div>
      </div>
      <button
        type="button"
        className="w-full cursor-pointer bg-[#004C4C] hover:bg-[#003333] text-white font-outfit font-medium rounded-xl py-3 px-4 transition-colors mt-auto"
        onClick={() => onEdit?.(plan)}
      >
        Edit Plan
      </button>
    </div>
  );
};

export default PlanCard;
