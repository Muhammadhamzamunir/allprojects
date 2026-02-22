import React from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import LoginForm from '../components/auth/login/form';

export default function LoginPage() {
  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="flex items-center justify-center w-full  2xl:px-36">
        <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
          </div>

          <div className="w-full lg:max-w-[546px] bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
            <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-4">
              Login
            </h2>
            <LoginForm />
          </div>
        </div>
      </div>
    </div>
  );
}
