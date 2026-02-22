import React from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import Input from '../modules/atoms/input';
import Button from '../modules/atoms/button';
import { useNavigate } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import forgotPasswordSchema from '../validations/auth/forgotPassword';
import { useForgotPasswordMutation } from '../store/api/authApi';
import Loader from '../modules/atoms/loader';
import Check from '../components/svgIcons/check';

export default function ForgotPasswordPage() {
  const navigate = useNavigate();
  const [forgotPassword, { isLoading, data: dataFromForgotPassword, isSuccess }] =
    useForgotPasswordMutation();
  const {
    register,
    handleSubmit,
    setError,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(forgotPasswordSchema),
    defaultValues: { email: '' },
  });

  const onSubmit = async data => {
    if (isLoading) return;
    try {
      const response = await forgotPassword(data).unwrap();
    } catch (error) {
      const validationErrors = error.data?.errors || [];
      if (Array.isArray(validationErrors)) {
        validationErrors.forEach(err => {
          setError(err.path, {
            type: 'server',
            message: err.msg,
          });
        });
      }
    }
  };

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="max-w-7xl mx-auto flex items-center justify-center w-full gap-10 lg:gap-16">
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
            {isSuccess ? (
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
                  Email has been sent to your email address. Please check your email to reset your
                  password.
                </p>
                <Button
                  onClick={() => navigate('/login')}
                  className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                >
                  Continue
                </Button>
              </div>
            ) : (
              <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
                <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                  Forgot Password
                </h2>
                <h2 className="font-outfit text-foundation-greendarker text-[28px] leading-[33.6px]">
                  Enter your registered email
                </h2>
                <p className="font-outfit text-[#1c1c1c] text-base ">
                  We’ll send you a code to help you recover your password.
                </p>

                <form onSubmit={handleSubmit(onSubmit)} className="space-y-6 mt-10">
                  <Input
                    label="Email"
                    type="text"
                    placeholder="Enter email"
                    variant="outline"
                    size="lg"
                    error={!!errors.email}
                    errorMessage={errors.email?.message}
                    {...register('email')}
                  />
                  <Button
                    type="submit"
                    className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                  >
                    {isLoading ? <Loader size={18} color="#ffffff" /> : 'Continue'}
                  </Button>
                </form>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
