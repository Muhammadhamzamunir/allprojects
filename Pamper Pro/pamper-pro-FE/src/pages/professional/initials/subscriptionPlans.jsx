import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Button from '../../../modules/atoms/button';
import { useSelector } from 'react-redux';
import { selectHasService } from '../../../store/slices/professionalProfileSlice';
import Loader from '../../../modules/atoms/loader';
// NOTE: Stripe SDK packages (@stripe/stripe-js and @stripe/react-stripe-js)
// should be installed and a real publishable key configured.
// This component focuses on layout + basic SDK wiring.

const PLANS = [
  {
    id: 'free-trial',
    name: 'Free Trail',
    price: '7 Days',
    description:
      'Lorem Ipsum is simply dummy text of the printing and typesetting industry standard dummy text ever since the 1500s',
    buttonText: 'Current Plan',
    buttonVariant: 'secondary',
    isCurrent: true,
  },
  {
    id: 'most-preferred',
    name: 'Most Preffered',
    price: '₦3900',
    priceSuffix: '/mo',
    description:
      'Lorem Ipsum is simply dummy text of the printing and typesetting industry standard dummy text ever since the 1500s',
    buttonText: 'Select',
    buttonVariant: 'accent',
    highlighted: true,
  },
  {
    id: 'advanced',
    name: 'Advanced',
    price: '₦25',
    priceSuffix: '% per mo',
    description:
      'Lorem Ipsum is simply dummy text of the printing and typesetting industry standard dummy text ever since the 1500s',
    buttonText: 'Upgrade',
    buttonVariant: 'secondary',
  },
];

const FEATURES = [
  'Lorem Ipsum is simply dummy text',
  'Lorem dummy text',
  'Lorem Ipsum is simply dummy text',
  'Lorem  simply dummy text',
  'Lorem dummy text',
  'Lorem Ipsum is simply dummy text',
];

// Checkmark SVG component
function CheckmarkIcon({ className = 'h-[15.219px] w-[21.601px]' }) {
  return (
    <svg className={className} viewBox="0 0 26 20" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path
        d="M1.5 9.8535L8.57107 16.9246"
        stroke="#004d4d"
        strokeWidth="3"
        strokeLinecap="round"
      />
      <path d="M9.14648 16.5L26.1465 1.5" stroke="#004d4d" strokeWidth="3" strokeLinecap="round" />
    </svg>
  );
}

function PlanCard({ plan, selected, onSelect }) {
  const isHighlighted = plan.highlighted;
  const bgColor = isHighlighted ? 'bg-[#ad971f]' : 'bg-white';
  const textColor = isHighlighted ? 'text-[#fafafa]' : 'text-[#676767]';
  const priceColor = isHighlighted ? 'text-[#fafafa]' : 'text-black';
  const descriptionColor = isHighlighted ? 'text-[#fafafa]' : 'text-[#636363]';

  return (
    <div
      className={`flex flex-1 flex-col items-start overflow-clip px-[24.547px] py-[30.438px] rounded-[13.746px] ${bgColor}`}
    >
      <div className="flex flex-col gap-[37.311px] items-end w-full">
        <div className="flex flex-col gap-[21.601px] items-center w-full">
          <div className="flex flex-col gap-[9.819px] items-center justify-center">
            <p
              className={`font-outfit font-normal text-[17.674px] text-center tracking-[-0.5302px] w-full ${textColor}`}
            >
              {plan.name}
            </p>
            <div className="flex flex-col items-start w-full">
              <p
                className={`font-outfit font-medium text-center tracking-[-0.9426px] ${priceColor}`}
              >
                {plan.id === 'advanced' ? (
                  <>
                    <span className="text-[31.42px]">{plan.price}</span>
                    <span className="font-outfit font-bold text-[31.42px]">% </span>
                    <span className="text-[21.601px]">per mo</span>
                  </>
                ) : plan.priceSuffix ? (
                  <>
                    <span className="text-[31.42px]">{plan.price}</span>
                    <span className="font-outfit font-bold text-[31.42px]">{plan.priceSuffix}</span>
                  </>
                ) : (
                  <span className="text-[31.42px]">{plan.price}</span>
                )}
              </p>
            </div>
          </div>
          <div className="flex flex-col font-outfit font-normal justify-center text-[15.71px] text-center tracking-[0.1571px] w-full">
            <p className={`leading-[1.408] ${descriptionColor}`}>{plan.description}</p>
          </div>
        </div>
        <button
          type="button"
          onClick={() => onSelect(plan)}
          className={`w-full flex items-center justify-center px-[19.637px] py-[13.746px] rounded-[10.504px] font-outfit font-medium text-[15.71px] ${
            plan.buttonVariant === 'accent'
              ? 'bg-[#ccb123] text-[#fafafa]'
              : plan.isCurrent
                ? 'bg-[#004d4d] border-[#c9c9c9] border-[0.982px] border-solid text-white'
                : 'bg-[#004d4d] border-[#c9c9c9] border-[0.982px] border-solid text-white'
          }`}
        >
          {plan.buttonText}
        </button>
      </div>
    </div>
  );
}

export default function SubscriptionPlans() {
  const navigate = useNavigate();
  const [selectedPlan, setSelectedPlan] = useState(PLANS[1]); // default to Most Preferred
  const [isProcessing, setIsProcessing] = useState(false);
  const hasService = useSelector(selectHasService);
  useEffect(() => {
    if (!hasService) {
      navigate('/professional');
    }
  }, [hasService, navigate]);

  const handleBack = () => {
    navigate(-1);
  };

  const handleConfirm = async () => {
    if (!selectedPlan || isProcessing) return;
    try {
      setIsProcessing(true);
      // TODO: integrate with Stripe SDK + backend CheckoutSession/PaymentIntent
      // Placeholder: simulate success then navigate to dashboard
      // await startStripeCheckout(selectedPlan);
      navigate('/professional');
    } finally {
      setIsProcessing(false);
    }
  };
  if (!hasService) return null;
  if (isProcessing) {
    return (
      <div className="flex items-center justify-center h-screen absolute top-0 left-0 w-full">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }
  return (
    <div className="bg-white flex items-center justify-center ">
      <div className="w-full max-w-[1340px]">
        <div className="bg-[#e6eded] overflow-clip relative rounded-[28px] p-6 md:px-10 md:py-10">
          {/* Header */}
          <div className="mb-8">
            <h1 className="font-outfit font-medium text-[28px] text-black tracking-[-0.56px] mb-2">
              Choose a Subscription Plan
            </h1>
            <p className="font-outfit font-normal text-[#636363] text-[16px] tracking-[0.16px]">
              Select a plan that will be the best fit for your needs.
            </p>
          </div>

          {/* Plans */}
          <div className="flex flex-col md:flex-row gap-[25.529px] mb-8">
            {PLANS.map(plan => (
              <PlanCard
                key={plan.id}
                plan={plan}
                selected={selectedPlan?.id === plan.id}
                onSelect={setSelectedPlan}
              />
            ))}
          </div>

          {/* Compare Features Section */}
          <div className="mt-8">
            <h2 className="font-outfit font-medium text-[24px] text-black tracking-[-0.48px] mb-6">
              Compare Features
            </h2>
            <div className="bg-white rounded-[13.746px] overflow-hidden overflow-x-auto">
              {/* Table Header */}
              <div className="flex border-b border-[#E4E4E4] min-w-[800px]">
                <div className="w-[362px] min-w-[200px] px-[35.35px] py-[26.4px]">
                  <p className="font-outfit font-medium text-[21.601px] text-black tracking-[-0.648px]">
                    Features
                  </p>
                </div>
                <div className="flex-1 flex items-center justify-center  border-l border-[#E4E4E4] min-w-[150px]">
                  <p className="font-outfit font-medium text-[21.601px] text-black text-center tracking-[-0.648px]">
                    Most Preffered
                  </p>
                </div>
                <div className="flex-1 flex items-center justify-center  border-l border-[#E4E4E4] min-w-[150px]">
                  <p className="font-outfit font-medium text-[21.601px] text-black tracking-[-0.648px]">
                    Pro
                  </p>
                </div>
                <div className="flex-1 flex items-center justify-center  border-l border-[#E4E4E4] min-w-[150px]">
                  <p className="font-outfit font-medium text-[21.601px] text-black tracking-[-0.648px]">
                    Advanced
                  </p>
                </div>
              </div>

              {/* Table Rows */}
              {FEATURES.map((feature, index) => (
                <div
                  key={index}
                  className={`flex border-b border-[#E4E4E4] min-w-[800px] ${
                    index === 0 ? 'h-[65px]' : 'h-[50px]'
                  }`}
                >
                  <div className="w-[362px] min-w-[200px] px-[31.42px] flex items-center">
                    <p className="font-outfit font-medium text-[#636363] text-[15.71px] tracking-[0.1571px]">
                      {feature}
                    </p>
                  </div>
                  <div className="flex-1 flex items-center justify-center border-l border-[#E4E4E4] min-w-[150px]">
                    <CheckmarkIcon />
                  </div>
                  <div className="flex-1 flex items-center justify-center border-l border-[#E4E4E4] min-w-[150px]">
                    <CheckmarkIcon />
                  </div>
                  <div className="flex-1 flex items-center justify-center border-l border-[#E4E4E4] min-w-[150px]">
                    <CheckmarkIcon />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
