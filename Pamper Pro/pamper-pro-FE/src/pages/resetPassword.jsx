import React, { useState, useEffect } from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import IconInput from '../modules/molecules/iconInput';
import Button from '../modules/atoms/button';
import { useNavigate } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import resetPasswordSchema from '../validations/auth/resetPassword';
import {
  useVerifyResetPasswordTokenMutation,
  useResetPasswordMutation,
} from '../store/api/authApi';
import { useSearchParams } from 'react-router-dom';
import NotFound from './status/notFound';
import Loader from '../modules/atoms/loader';
import Check from '../components/svgIcons/check';

export default function ResetPasswordPage() {
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const token = searchParams.get('token');
  const email = searchParams.get('email');
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [
    verifyResetPasswordToken,
    { isLoading, error: errorFromVerifyResetPasswordToken, data: dataFromVerifyResetPasswordToken },
  ] = useVerifyResetPasswordTokenMutation({
    token,
    email,
  });
  useEffect(() => {
    if (token && email) {
      verifyResetPasswordToken({ token, email })
        .unwrap()
        .then(response => {})
        .catch(error => {
          console.log(error, 'errorfromverifyresetpasswordtoken');
        });
    }
  }, [token, email]);

  const [resetPassword, { isLoading: isResetPasswordLoading, isSuccess }] =
    useResetPasswordMutation();
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(resetPasswordSchema),
    defaultValues: { password: '', confirmPassword: '' },
  });

  const onSubmit = data => {
    resetPassword({ token, email, newPassword: data.password })
      .unwrap()
      .then(response => {
        // navigate('/login');
      })
      .catch(error => {
        console.log(error, 'errorfromresetpassword');
      });
  };

  if (!token || !email || errorFromVerifyResetPasswordToken) {
    return (
      <div className="w-full min-h-screen bg-[#004C4C]! z-999 absolute top-0 left-0]">
        <NotFound />
      </div>
    );
  }
  if (isLoading) {
    return (
      <div className="bg-[#FAFAFA]">
        <Loader size={48} color="#004C4C" fullPage={true} />
      </div>
    );
  }

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="max-w-7xl mx-auto flex items-center justify-center w-full gap-10 lg:gap-16">
        <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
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
                Congratulations! Your password has been successfully updated. Click Continue to
                login
              </p>
              <Button
                onClick={() => navigate('/login')}
                className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
              >
                Continue
              </Button>
            </div>
          ) : (
            <div className="flex flex-col items-center justify-center w-full lg:max-w-[546px]">
              <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
                <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                  Set a New Password
                </h2>

                <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
                  <IconInput
                    label="New Password"
                    type={showPassword ? 'text' : 'password'}
                    placeholder="Enter password"
                    variant="outline"
                    size="lg"
                    error={!!errors.password}
                    errorMessage={errors.password?.message}
                    rightIcon={
                      <button
                        type="button"
                        onClick={() => setShowPassword(!showPassword)}
                        className="text-gray-500 hover:text-gray-700"
                        aria-label={showPassword ? 'Hide password' : 'Show password'}
                      >
                        {showPassword ? (
                          <svg
                            className="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                          </svg>
                        ) : (
                          <svg
                            className="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                            />
                          </svg>
                        )}
                      </button>
                    }
                    {...register('password')}
                  />
                  <IconInput
                    label="Confirm Password"
                    type={showConfirmPassword ? 'text' : 'password'}
                    placeholder="Confirm password"
                    variant="outline"
                    size="lg"
                    error={!!errors.confirmPassword}
                    errorMessage={errors.confirmPassword?.message}
                    rightIcon={
                      <button
                        type="button"
                        onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                        className="text-gray-500 hover:text-gray-700"
                        aria-label={showConfirmPassword ? 'Hide password' : 'Show password'}
                      >
                        {showConfirmPassword ? (
                          <svg
                            className="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                          </svg>
                        ) : (
                          <svg
                            className="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                            />
                          </svg>
                        )}
                      </button>
                    }
                    {...register('confirmPassword')}
                  />
                  <Button
                    type="submit"
                    disabled={isResetPasswordLoading}
                    onClick={() => onSubmit()}
                    className="w-full mt-8 text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                  >
                    {isResetPasswordLoading ? (
                      <Loader size={18} color="#ffffff" />
                    ) : (
                      'Update Password'
                    )}
                  </Button>
                </form>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
