import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../modules/atoms/input';
import IconInput from '../../../modules/molecules/iconInput';
import PhoneInput from '../../../modules/molecules/phoneInput';
import Button from '../../../modules/atoms/button';
import AuthTabs from '../../../modules/molecules/AuthTabs';
import MultiSelect from '../../../modules/molecules/multiSelect';
import signupSchema from '../../../validations/auth/signup';
import Loader from '../../../modules/atoms/loader';
import { useNavigate } from 'react-router-dom';
import { useSignupMutation } from '../../../store/api/authApi';
import { useGetMainServicesQuery } from '../../../store/api/public/publicApi';
import { VerifcationCard } from '../../svgIcons/verifcationCard';

const SignUpForm = () => {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [signup, { isLoading }] = useSignupMutation();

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
      speciality: [],
    },
  });

  const role = watch('role');
  const { data: mainServices, isLoading: isLoadingMainServices } = useGetMainServicesQuery(undefined, {
    skip: role !== 'professional',
  });

  const onSubmit = async data => {
    if (isLoading) return;

    const payload = { ...data };
    if (payload.role !== 'professional') {
      payload.speciality = [];
    } else {
      // Ensure speciality is an array of _id strings
      payload.speciality = Array.isArray(payload.speciality) 
        ? payload.speciality.map(id => String(id))
        : [];
    }

    try {
      const response = await signup(payload).unwrap();
      console.log('response', response);
      navigate(`/verify-otp/${response.data?.email}`);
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
    <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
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

      <PhoneInput
        label="Phone Number"
        variant="outline"
        size="lg"
        error={!!errors.phone}
        errorMessage={errors.phone?.message}
        containerClassName="bg-[#808080]/10! border! border-gray-300! placeholder:text-[#808080]! text-gray-900! focus:border-[#004D4D]! focus:ring-[#004D4D]/20!"
        className="bg-[#808080]/10! border! border-gray-300! placeholder:text-[#808080]! text-gray-900! focus:border-[#004D4D]! focus:ring-[#004D4D]/20!"
        placeholder="123 1112233"
        {...register('phone')}
      />

      {role === 'professional' && (
        <MultiSelect
          label="Speciality"
          options={
            mainServices?.data
              ? mainServices.data.map(service => ({
                  label: service.name || service.title || service._id,
                  value: service._id,
                }))
              : []
          }
          value={watch('speciality') || []}
          onChange={vals => setValue('speciality', vals, { shouldValidate: true })}
          placeholder={isLoadingMainServices ? 'Loading services...' : 'Select specialties'}
          error={!!errors.speciality}
          errorMessage={errors.speciality?.message}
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
        {isLoading ? <Loader size={18} color="#ffffff" /> : 'Sign Up'}
        {/* <span>
          {role === 'professional' ? (
            <span className="flex items-center gap-2">
              <VerifcationCard className="w-6 h-6" /> Continue to Verification
            </span>
          ) : (
            'Sign Up'
          )}
        </span> */}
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
