import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../modules/atoms/input';
import IconInput from '../../../modules/molecules/iconInput';
import Button from '../../../modules/atoms/button';
import AuthTabs from '../../../modules/molecules/AuthTabs';
import MultiSelect from '../../../modules/molecules/multiSelect';
import signupSchema from '../../../validation/auth/signup';
import { registerUser, registerProfessional } from '../../../apis/routes/auth';
import useLoadingStatus from '../../../hooks/useLoadingStatus';
import Loader from '../../../modules/atoms/loader';
import { useNavigate } from 'react-router-dom';
const specialties = ['Men Grooming', 'Facial', 'Men Grooming+'];
import { VerifcationCard } from '../../svgIcons/verifcationCard';
import { toast } from 'sonner';

const SignUpForm = () => {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const {
    register,
    handleSubmit,
    setValue,
    setError,
    formState: { errors },
    watch,
  } = useForm({
    resolver: yupResolver(signupSchema),
    defaultValues: {
      role: 'client',
      name: '',
      email: '',
      phone: '',
      password: '',
      confirmPassword: '',
      specialty: [],
    },
  });

  const role = watch('role');
  const { isLoading: isUserLoading } = useLoadingStatus('registerUser');
  const { isLoading: isProfLoading } = useLoadingStatus('registerProfessional');
  const isLoading = role === 'professional' ? isProfLoading : isUserLoading;

  const onSubmit = data => {
    if (isLoading) return;
    const payload = { ...data };
    if (role === 'professional') {
      registerProfessional(payload)
        .then(res => {
          const msg = res?.data?.message || 'Registered successfully';
          toast.success(msg);
          navigate('/verify-otp');
        })
        .catch(err => {
          const msg = err?.response?.data?.message;
          if (msg) toast.error(msg);
          const status = err?.response?.status;
          const serverErrors = err?.response?.data?.errors;
          if (
            status &&
            (status === 400 || status === 422) &&
            serverErrors &&
            typeof serverErrors === 'object'
          ) {
            Object.entries(serverErrors).forEach(([field, message]) => {
              if (typeof message === 'string') setError(field, { type: 'server', message });
            });
          }
        });
    } else {
      registerUser(payload)
        .then(res => {
          const msg = res?.data?.message || 'Registered successfully';
          toast.success(msg);
          navigate('/verify-otp');
        })
        .catch(err => {
          const msg = err?.response?.data?.message;
          if (msg) toast.error(msg);
          const status = err?.response?.status;
          const serverErrors = err?.response?.data?.errors;
          if (
            status &&
            (status === 400 || status === 422) &&
            serverErrors &&
            typeof serverErrors === 'object'
          ) {
            Object.entries(serverErrors).forEach(([field, message]) => {
              if (typeof message === 'string') setError(field, { type: 'server', message });
            });
          }
        });
    }
  };

  return (
    <form onSubmit={handleSubmit(onSubmit)} className="space-y-1">
      <AuthTabs
        value={watch('role')}
        onChange={value => setValue('role', value)}
        options={[
          { value: 'client', label: 'User' },
          { value: 'professional', label: 'Professional' },
        ]}
      />

      <Input
        label="Full Name"
        placeholder="i.e, Mark Javed"
        variant="outline"
        size="lg"
        error={!!errors.name}
        errorMessage={errors.name?.message}
        {...register('name')}
      />

      <Input
        label="Email"
        type="email"
        placeholder="mark@email.com"
        variant="outline"
        size="lg"
        error={!!errors.email}
        errorMessage={errors.email?.message}
        {...register('email')}
      />

      <Input
        label="Phone Number"
        placeholder="+1 234 456 4891"
        variant="outline"
        size="lg"
        error={!!errors.phone}
        errorMessage={errors.phone?.message}
        {...register('phone')}
      />

      {role === 'professional' && (
        <MultiSelect
          label="Specialty"
          options={specialties}
          value={watch('specialty')}
          onChange={vals => setValue('specialty', vals, { shouldValidate: true })}
          placeholder="Select specialties"
          error={!!errors.specialty}
          errorMessage={errors.specialty?.message}
        />
      )}

      <IconInput
        label="Password"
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
                className="w-5 h-5 cursor-pointer"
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
                className="w-5 h-5 cursor-pointer"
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
        placeholder="Confirm your password"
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
                className="w-5 h-5 cursor-pointer"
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
                className="w-5 h-5 cursor-pointer"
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
        disabled={isLoading}
        className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed mt-4"
      >
        {isLoading && <Loader size={18} color="#ffffff" />}
        <span>
          {role === 'professional' ? (
            <span className="flex items-center gap-2">
              <VerifcationCard className="w-6 h-6" /> Continue to Verification
            </span>
          ) : (
            'Sign Up'
          )}
        </span>
      </Button>
      <div className="text-center text-sm mt-2 font-outfit font-normal text-foundation-greendarker">
        Already have an {role === 'professional' ? 'Professional' : ''} account?{' '}
        <a
          onClick={() => navigate('/login')}
          className="text-[#004C4C] hover:underline cursor-pointer"
        >
          Login
        </a>
      </div>
    </form>
  );
};

export default SignUpForm;
