import React from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import Input from '../modules/atoms/input';
import Button from '../modules/atoms/button';
import { useNavigate } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import forgotPasswordSchema from '../validation/auth/forgotPassword';

export default function ForgotPasswordPage() {
  const navigate = useNavigate();
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(forgotPasswordSchema),
    defaultValues: { identifier: '' },
  });

  const onSubmit = () => {
    navigate('/forgot-password/verify');
  };

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="flex items-center justify-center w-full 2xl:px-36">
        <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
          </div>
          <div className="flex flex-col items-center justify-center w-full lg:max-w-[546px]">
            <div className="mb-8 flex items-start justify-start w-full">
              <button
                onClick={() => navigate('/login')}
                className="font-normal cursor-pointer text-[#0a2e2e] text-2xl underline whitespace-nowrap"
              >
                Back
              </button>
            </div>
            <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
              <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                Forgot Password
              </h2>
              <h2 className="font-outfit text-foundation-greendarker text-[28px] leading-[33.6px]">
                Enter your registered phone number
              </h2>
              <p className="font-outfit text-[#1c1c1c] text-base ">
                We’ll send you a code to help you recover your password.
              </p>

              <form onSubmit={handleSubmit(onSubmit)} className="space-y-6 mt-10">
                <Input
                  label="Email/Phone Number"
                  type="text"
                  placeholder="Enter email or phone number"
                  variant="outline"
                  size="lg"
                  error={!!errors.identifier}
                  errorMessage={errors.identifier?.message}
                  {...register('identifier')}
                />
                <Button
                  type="submit"
                  className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                >
                  Continue
                </Button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
