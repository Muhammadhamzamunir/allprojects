import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { useSelector } from 'react-redux';
import { toast } from 'sonner';
import Button from '../../../modules/atoms/button';
import IconInput from '../../../modules/molecules/iconInput';
import { useUpdatePasswordMutation } from '../../../store/api/authApi';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import updatePasswordSchema from '../../../validations/auth/updatePassword';
import Loader from '../../../modules/atoms/loader';

export default function SecuritySettings() {
  const user = useSelector(selectCurrentUser);
  const [showUpdatePassword, setShowUpdatePassword] = useState(false);
  const [showCurrentPassword, setShowCurrentPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const [updatePassword, { isLoading }] = useUpdatePasswordMutation();

  const {
    register,
    handleSubmit,
    formState: { errors },
    reset,
    setError,
  } = useForm({
    resolver: yupResolver(updatePasswordSchema),
    defaultValues: {
      currentPassword: '',
      newPassword: '',
      confirmPassword: '',
    },
  });

  const handleUpdatePassword = () => {
    setShowUpdatePassword(true);
  };

  const onSubmit = async data => {
    if (!user?._id) {
      toast.error('User information not available');
      return;
    }

    try {
      await updatePassword({
        id: user._id,
        oldPassword: data.currentPassword,
        newPassword: data.newPassword,
      }).unwrap();
      reset();
      setShowUpdatePassword(false);
    } catch (error) {
      if (error?.data?.errors && Array.isArray(error.data.errors)) {
        error.data.errors.forEach(err => {
          setError(err.path || 'root', {
            type: 'server',
            message: err.msg || err.message,
          });
        });
      } else {
        const errorMessage =
          error?.data?.message || error?.message || 'Failed to update password. Please try again.';
      }
    }
  };

  const handleCancel = () => {
    reset();
    setShowUpdatePassword(false);
  };

  return (
    <div className="w-full">
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-2xl p-4 sm:p-5 md:p-6 relative lg:max-w-xl">
        {/* Header */}
        <div className="mb-4 sm:mb-6 md:mb-8">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Security Settings
          </h2>
        </div>

        {/* Password Reset Section */}
        <div className="mb-4 sm:mb-6 md:mb-8">
          <h3 className="text-base sm:text-lg md:text-[18px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.54px] mb-2">
            Password reset
          </h3>
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#595959] font-outfit tracking-[-0.42px] mb-4">
            Learn more about strong and secure passwords on our{' '}
            <a href="/support" className="text-[#004D4D] hover:underline">
              support page
            </a>
          </p>

          {!showUpdatePassword ? (
            <Button variant="outline" size="xxl" onClick={handleUpdatePassword} className="w-full sm:w-auto text-sm sm:text-base">
              Update Password
            </Button>
          ) : (
            <form onSubmit={handleSubmit(onSubmit)} className="space-y-4 sm:space-y-5 md:space-y-6">
              <IconInput
                label="Current Password"
                type={showCurrentPassword ? 'text' : 'password'}
                placeholder="Enter current password"
                variant="filled"
                size="lg"
                error={!!errors.currentPassword}
                errorMessage={errors.currentPassword?.message}
                rightIcon={<EyeIcon isVisible={showCurrentPassword} />}
                onRightIconClick={() => setShowCurrentPassword(!showCurrentPassword)}
                className="bg-white"
                {...register('currentPassword')}
              />

              <IconInput
                label="New Password"
                type={showNewPassword ? 'text' : 'password'}
                placeholder="Enter new password"
                variant="filled"
                size="lg"
                error={!!errors.newPassword}
                errorMessage={errors.newPassword?.message}
                rightIcon={<EyeIcon isVisible={showNewPassword} />}
                onRightIconClick={() => setShowNewPassword(!showNewPassword)}
                className="bg-white"
                {...register('newPassword')}
              />

              <IconInput
                label="Confirm New Password"
                type={showConfirmPassword ? 'text' : 'password'}
                placeholder="Confirm new password"
                variant="filled"
                size="lg"
                error={!!errors.confirmPassword}
                errorMessage={errors.confirmPassword?.message}
                rightIcon={<EyeIcon isVisible={showConfirmPassword} />}
                onRightIconClick={() => setShowConfirmPassword(!showConfirmPassword)}
                className="bg-white"
                {...register('confirmPassword')}
              />

              <div className="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <Button
                  variant="outline"
                  size="xxl"
                  onClick={handleCancel}
                  className="flex-1 sm:mt-0 mt-4 sm:mt-8 text-sm sm:text-base"
                  type="button"
                  disabled={isLoading}
                >
                  Cancel
                </Button>
                <Button
                  variant="tertiary"
                  size="xxl"
                  className="flex-1 mt-0! md:mt-8!"
                  type="submit"
                  disabled={isLoading}
                >
                  {isLoading ? <Loader size={20} color="#ffffff" /> : 'Save'}
                </Button>
              </div>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}

const EyeIcon = ({ isVisible }) => (
  <svg className="w-5 h-5 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    {isVisible ? (
      <>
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
      </>
    ) : (
      <path
        strokeLinecap="round"
        strokeLinejoin="round"
        strokeWidth={2}
        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
      />
    )}
  </svg>
);
