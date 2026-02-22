import React from 'react';
import DiscoverServicesBg from '../../svgIcons/discoverServicesBg';
export default function VoucherPromotions({ onClaimClick, className = '' }) {
  return (
    <div className={`mb-8 relative overflow-hidden rounded-[16px] ${className}`}>
      <div className="bg-[#1C1C1C] h-[240px] rounded-[16px] relative overflow-hidden">
        <div className="absolute inset-0 pointer-events-none flex items-center justify-end overflow-hidden z-20">
          <DiscoverServicesBg className="h-full w-auto rotate-180" />
        </div>
        <div className="relative z-10 h-full flex flex-col-reverse md:flex-row items-center">
          <div className="flex-1 text-white pl-6 lg:pl-12 pr-4 z-10 pb-16 md:pb-0">
            <div className="max-w-[480px]">
              <h2 className="font-['Poppins',sans-serif] font-bold text-[32px] leading-normal mb-0">
                Get Discount Voucher
              </h2>
              <h3 className="font-['Poppins',sans-serif] font-bold text-[32px] leading-normal mb-4">
                Up To 20%
              </h3>
              <p className="font-['Poppins',sans-serif] font-normal text-[14px] leading-[24px] text-white">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                incididunt.
              </p>
            </div>
          </div>
          <div className="relative w-full h-[240px] md:w-[440px] md:h-full overflow-hidden rounded-r-[16px] z-0">
            <img
              src="/promotion.png"
              alt="Promotion"
              className="absolute inset-0 w-full h-full object-cover object-center"
              loading="lazy"
            />
          </div>
        </div>
      </div>
    </div>
  );
}
