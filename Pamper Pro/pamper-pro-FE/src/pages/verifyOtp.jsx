import React, { useRef, useState, useEffect } from 'react';
import ImageCarousel from '../modules/molecules/imageCarousel';
import Button from '../modules/atoms/button';
import { useNavigate } from 'react-router-dom';
import { toast } from 'sonner';
import {
  useVerifyRegisterOtpMutation,
  useResendVerifyRegisterOtpMutation,
} from '../store/api/authApi';
import { useParams } from 'react-router-dom';
import NotFound from './status/notFound';
import Loader from '../modules/atoms/loader';

export default function VerifyOtpPage() {
  const navigate = useNavigate();
  const [otpDigits, setOtpDigits] = useState(Array(6).fill(''));
  const [verifyOtp, { isLoading }] = useVerifyRegisterOtpMutation();
  const [resendVerifyRegisterOtp, { isLoading: isResendVerifyRegisterOtpLoading }] =
    useResendVerifyRegisterOtpMutation();
  const inputsRef = useRef([]);
  const { email } = useParams();
  const [timer, setTimer] = useState(60); // 60 seconds = 1 minute

  const focusInput = idx => {
    const el = inputsRef.current[idx];
    if (el) el.focus();
  };

  const onChangeDigit = (idx, val) => {
    const digit = (val || '').replace(/\D/g, '').slice(0, 1);
    setOtpDigits(prev => {
      const next = [...prev];
      next[idx] = digit;
      return next;
    });
    if (digit && idx < 5) focusInput(idx + 1);
  };

  const onKeyDown = (idx, e) => {
    if (e.key === 'Backspace') {
      if (otpDigits[idx]) {
        // clear current
        setOtpDigits(prev => {
          const next = [...prev];
          next[idx] = '';
          return next;
        });
      } else if (idx > 0) {
        focusInput(idx - 1);
      }
    } else if (e.key === 'ArrowLeft' && idx > 0) {
      focusInput(idx - 1);
    } else if (e.key === 'ArrowRight' && idx < 5) {
      focusInput(idx + 1);
    }
  };

  // Timer countdown effect
  useEffect(() => {
    if (timer > 0) {
      const interval = setInterval(() => {
        setTimer(prev => prev - 1);
      }, 1000);
      return () => clearInterval(interval);
    }
  }, [timer]);

  const formatTime = seconds => {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
  };

  const handleResend = async () => {
    if (isResendVerifyRegisterOtpLoading || timer > 0) return;
    try {
      await resendVerifyRegisterOtp({ email }).unwrap();
      toast.success('OTP has been resent to your email');
      setTimer(60); // Reset timer to 60 seconds
    } catch (error) {
      const message =
        error?.data?.message || error?.response?.data?.message || 'Failed to resend OTP';
      toast.error(message);
    }
  };

  const onSubmit = async e => {
    e.preventDefault();
    if (isLoading) return;
    try {
      const response = await verifyOtp({ otp: otpDigits.join(''), email }).unwrap();
      console.log(response, 'responsefromotp');
      const message = response?.message || 'OTP verified successfully';
      navigate('/login');
    } catch (error) {
      const message =
        error?.data?.message || error?.response?.data?.message || 'OTP verification failed';
    }
  };

  return (
    <div className="w-full min-h-screen bg-[#FAFAFA] py-8 px-4 sm:px-6 lg:px-12 mt-[calc(50px+2rem)]">
      <div className="max-w-7xl flex items-center justify-center w-full mx-auto gap-10 lg:gap-16">
        <div className="relative w-full flex flex-col items-center justify-center lg:flex-row gap-6 lg:gap-20 xl:gap-36">
          <div className="hidden md:block w-full lg:w-1/2">
            <ImageCarousel className="w-full h-[400px] sm:h-[500px] lg:h-[876px]" />
          </div>
          <div className="flex flex-col items-center justify-center w-full lg:max-w-[546px]">
            <div className="mb-8 flex items-start justify-start w-full">
              <button
                onClick={() => navigate('/signup')}
                className="font-normal cursor-pointer text-[#0a2e2e] text-2xl underline whitespace-nowrap"
              >
                Back
              </button>
            </div>
            <div className="w-full bg-white rounded-[28px] border border-solid border-[#004C4C] p-6 sm:p-8 lg:p-10">
              <h2 className="text-[#0a2e2e] font-outfit font-normal text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-[1.2] mb-9">
                Verify Your Email
              </h2>
              <h2 className="font-outfit text-foundation-greendarker text-[28px] leading-[33.6px]">
                Enter OTP Code
              </h2>
              <p className="font-outfit text-[#1c1c1c] text-base ">
                Enter the 6 digit code just sent to <span className="font-bold">{email}</span>
              </p>

              <form onSubmit={onSubmit} className="space-y-6 mt-10">
                <div className="flex items-center justify-between gap-1">
                  {otpDigits.map((d, idx) => (
                    <input
                      key={idx}
                      ref={el => (inputsRef.current[idx] = el)}
                      type="text"
                      inputMode="numeric"
                      pattern="[0-9]*"
                      maxLength={1}
                      className="w-12 h-12 sm:w-16 sm:h-16 text-center rounded-lg bg-[#808080]/10 border border-gray-300 text-[#1c1c1c] focus:border-[#004D4D] focus:ring-[#004D4D]/20 outline-none"
                      value={d}
                      onChange={e => onChangeDigit(idx, e.target.value)}
                      onKeyDown={e => onKeyDown(idx, e)}
                    />
                  ))}
                </div>
                <div className="flex items-center justify-between gap-1">
                  <p className="font-outfit text-[#4E4B66] text-base ">Didn't receive the code?</p>
                  {timer > 0 ? (
                    <p className="font-outfit text-[#4E4B66] text-base ">
                      Resend in {formatTime(timer)}
                    </p>
                  ) : (
                    <button
                      type="button"
                      onClick={handleResend}
                      disabled={isResendVerifyRegisterOtpLoading}
                      className="font-outfit text-[#004D4D] cursor-pointer text-base hover:underline disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      {isResendVerifyRegisterOtpLoading ? 'Sending...' : 'Resend'}
                    </button>
                  )}
                </div>
                <Button type="submit" disabled={isLoading} variant="tertiary">
                  {isLoading ? <Loader size={18} color="#ffffff" /> : 'Continue'}
                </Button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
