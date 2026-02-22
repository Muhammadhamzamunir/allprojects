import ImageCarousel from '../modules/molecules/imageCarousel';
import SignUpForm from '../components/auth/signUp/form';
export default function SignUp() {
  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-20 xl:px-30 mt-[calc(50px+2rem)]">
      <div className="max-w-7xl mx-auto flex items-center justify-center w-full gap-10 lg:gap-16">
        <div className="relative w-full flex flex-col justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
          </div>

          <div className="w-full lg:max-w-[546px] bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
            <h2 className="text-[#0a2e2e] font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-4">
              Sign Up
            </h2>
            <SignUpForm />
          </div>
        </div>
      </div>
    </div>
  );
}
