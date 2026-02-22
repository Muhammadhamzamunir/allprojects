import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import Input from '../../../modules/atoms/input';
import IconInput from '../../../modules/molecules/iconInput';
import Button from '../../../modules/atoms/button';
import AuthTabs from '../../../modules/molecules/AuthTabs';
import loginSchema from '../../../validation/auth/login';
import { login as loginApi } from '../../../apis/routes/auth';
import useLoadingStatus from '../../../hooks/useLoadingStatus';
import { useNavigate } from 'react-router-dom';
import Loader from '../../../modules/atoms/loader';
const LoginForm = () => {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);
  const { isLoading } = useLoadingStatus('login');

  const {
    register,
    handleSubmit,
    setValue,
    setError,
    formState: { errors },
    watch,
  } = useForm({
    resolver: yupResolver(loginSchema),
    defaultValues: { role: 'client', rememberMe: false },
  });

  const onSubmit = data => {
    if (isLoading) return;
    loginApi(data)
      .then(() => {
        sessionStorage.setItem('apiRedirect', 'maintenance');
        navigate('/maintenance');
      })
      .catch(err => {
        const status = err?.response?.status;
        const serverErrors = err?.response?.data?.errors;
        if (
          status &&
          (status === 400 || status === 422) &&
          serverErrors &&
          typeof serverErrors === 'object'
        ) {
          Object.entries(serverErrors).forEach(([field, message]) => {
            if (typeof message === 'string') {
              setError(field, { type: 'server', message });
            }
          });
        }
      });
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

      <div>
        <Input
          label="Email"
          type="email"
          placeholder="mark@email.com"
          variant="outline"
          size="lg"
          error={!!errors?.email}
          errorMessage={errors?.email?.message}
          {...register('email')}
        />
      </div>

      <div>
        <IconInput
          label="Password"
          type={showPassword ? 'text' : 'password'}
          placeholder="Enter password"
          variant="outline"
          size="lg"
          error={!!errors?.password}
          errorMessage={errors?.password?.message}
          rightIcon={
            <button
              type="button"
              onClick={() => setShowPassword(!showPassword)}
              className="text-gray-500 hover:text-gray-700"
            >
              {showPassword ? (
                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
          onRightIconClick={() => setShowPassword(!showPassword)}
          {...register('password')}
        />
      </div>

      <div className="flex items-center justify-between gap-4">
        <label className="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" className="sr-only" {...register('rememberMe')} />
          <div
            className={`relative w-10 h-5 rounded-full transition-colors ${watch('rememberMe') ? 'bg-[#ad971f]' : 'bg-gray-200'}`}
          >
            <div
              className={`absolute top-1/2 -translate-y-1/2 w-4 h-4 bg-white rounded-full shadow-md transition-transform ${
                watch('rememberMe') ? 'left-[22px]' : 'left-0.5'
              }`}
            />
          </div>
          <span className="text-sm font-outfit font-normal text-foundation-greendarker">
            Remember me
          </span>
        </label>

        <a
          onClick={() => navigate('/forgot-password')}
          className="text-sm font-outfit font-normal text-[#004C4C] hover:underline cursor-pointer"
        >
          Forgot password?
        </a>
      </div>

      <Button
        type="submit"
        disabled={isLoading}
        aria-disabled={isLoading}
        className="w-full text-base! h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
      >
        {isLoading && <Loader size={18} color="#ffffff" />}
        <span>{isLoading ? 'Logging in…' : 'Login'}</span>
      </Button>

      <div className="text-center text-sm mt-2 font-outfit font-normal text-foundation-greendarker">
        Don't have an account?{' '}
        <a
          onClick={() => navigate('/signup')}
          className="text-[#004C4C] hover:underline cursor-pointer"
        >
          Sign up now
        </a>
      </div>
    </form>
  );
};

export default LoginForm;
