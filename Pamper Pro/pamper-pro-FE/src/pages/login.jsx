// import React from 'react';
// import ImageCarousel from '../modules/molecules/imageCarousel';
// import LoginForm from '../components/auth/login/form';

// export default function LoginPage() {
//   return (
//     <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-10 xl:px-30 mt-[calc(50px+2rem)]">
//       <div className="flex items-center justify-center w-full 2xl:px-24">
//         <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
//           <div className="hidden md:block w-full lg:w-1/2">
//             <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
//           </div>

//           <div className="w-full lg:max-w-[546px] bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
//             <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-4">
//               Login
//             </h2>
//             <LoginForm />
//           </div>
//         </div>
//       </div>
//     </div>
//   );
// }

import React from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import LoginForm from '../components/auth/login/form';

export default function LoginPage() {
  return (
    <div className="min-h-screen w-full bg-[#FAFAFA] flex items-center justify-center py-10 px-4 mt-[calc(50px+2rem)]">
      <div className="w-full max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-center gap-10 lg:gap-16">
        {/* Left - Carousel */}
        <div className="hidden md:block w-full lg:w-1/2">
          <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
        </div>

        {/* Right - Login Box */}
        <div className="w-full max-w-lg bg-white border border-[#004C4C] rounded-3xl p-6 sm:p-8 lg:p-10 shadow-sm">
          <h2 className="text-[#0a2e2e] font-outfit text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight mb-6">
            Login
          </h2>
          <LoginForm />
        </div>
      </div>
    </div>
  );
}
