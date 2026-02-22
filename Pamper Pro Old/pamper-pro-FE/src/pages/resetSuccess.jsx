import React from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import Button from '../modules/atoms/button';
import { useNavigate } from 'react-router-dom';
import Check from '../components/svgIcons/check';
export default function ResetSuccessPage() {
  const navigate = useNavigate();
  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="flex items-center justify-center w-full 2xl:px-36">
        <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
          </div>

          <div className="relative w-full lg:max-w-[546px] bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
            <div className="relative flex items-center justify-center w-24 h-24 mx-auto mb-6">
              <div className="w-24 h-24 bg-[#004c4c] rounded-full border-2 border-solid border-[#004c4c]" />
              <div className="absolute inset-0 flex items-center justify-center">
                <div className="w-6 h-6 text-white">
                  <Check />
                </div>
              </div>
            </div>
            <h2 className="text-[#0a2e2e] text-center font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-4">
              Successful
            </h2>
            <p className="font-outfit text-[#4E4B66] text-base mb-6 text-center">
              Congratulations! Your password has been successfully updated. Click Continue to login
            </p>
            <Button
              onClick={() => navigate('/login')}
              className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
            >
              Continue
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
