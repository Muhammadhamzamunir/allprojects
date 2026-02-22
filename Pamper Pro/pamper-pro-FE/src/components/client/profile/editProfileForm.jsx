import React, { useEffect, useRef, useState } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { useUpdateProfileMutation } from '../../../store/api/client/profileApi';
import Input from '../../../modules/atoms/input';
import PhoneInput from '../../../modules/molecules/phoneInput';
import Select from '../../../modules/atoms/select';
import Button from '../../../modules/atoms/button';
import Loader from '../../../modules/atoms/loader';
import { parseDateOfBirth, formatDateOfBirth } from '../../../utils/dateUtils';
import profileSchema from '../../../validations/client/profileValidation';
import avatarIcon from '../../../assets/images/figma/avatar-icon.svg';

const days = Array.from({ length: 31 }, (_, i) => String(i + 1).padStart(2, '0'));
const months = Array.from({ length: 12 }, (_, i) => String(i + 1).padStart(2, '0'));
const currentYear = new Date().getFullYear();
const years = Array.from({ length: 80 }, (_, i) => String(currentYear - i));

const genderOptions = [
  { label: 'Male', value: 'male' },
  { label: 'Female', value: 'female' },
  { label: 'Other', value: 'other' },
];

export default function EditProfileForm({ onCancel, user, onUpdateSuccess }) {
  const [updateProfile, { isLoading: isSubmitting }] = useUpdateProfileMutation();
  const fileInputRef = useRef(null);
  const [profileImagePreview, setProfileImagePreview] = useState(null);
  const [selectedProfilePicture, setSelectedProfilePicture] = useState(null);

  const {
    register,
    handleSubmit,
    setValue,
    watch,
    reset,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(profileSchema),
  });

  useEffect(() => {
    const dob = user?.profile?.dob || user?.dob;
    const parsedDob = parseDateOfBirth(dob);
    reset({
      name: user?.name || '',
      phone: user?.phone || '',
      dobDay: parsedDob.day,
      dobMonth: parsedDob.month,
      dobYear: parsedDob.year,
      gender: user?.profile?.gender || user?.gender || 'male',
    });
  }, [user, reset]);

  const handleImageUpload = event => {
    const file = event.target.files[0];
    if (file) {
      setSelectedProfilePicture(file);
      if (profileImagePreview) {
        URL.revokeObjectURL(profileImagePreview);
      }
      const objectUrl = URL.createObjectURL(file);
      setProfileImagePreview(objectUrl);
    }
  };

  const onSubmit = async data => {
    try {
      const dob = formatDateOfBirth(data.dobDay, data.dobMonth, data.dobYear);
      const formData = new FormData();
      
      formData.append('name', data.name);
      formData.append('phone', data.phone);
      formData.append('dob', dob);
      formData.append('gender', data.gender);

      if (selectedProfilePicture instanceof File) {
        formData.append('profilePicture', selectedProfilePicture);
      }else{
        formData.append('profilePicture', user?.profile?.profilePicture);
      }

      await updateProfile(formData).unwrap().then(() => {
        onUpdateSuccess();
      });
    } catch (error) {
      console.error('Failed to update profile', error);
    } finally {
      onCancel();
      setSelectedProfilePicture(null);
      setProfileImagePreview(null);
    }
  };

  return (
    <div className="bg-[#F3F3F3] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 md:p-6 w-full">
      <div className="flex justify-between items-center mb-4 sm:mb-6 md:mb-8">
        <div></div>
        <button
          onClick={onCancel}
          className="text-xs sm:text-sm md:text-[14px] font-medium text-[#004D4D] font-outfit underline cursor-pointer hover:text-[#003D3D] decoration-solid underline-offset-2"
        >
          Cancel
        </button>
      </div>

      <div className="flex flex-col items-center mb-4 sm:mb-6 md:mb-8">
        <div className="relative">
          <div className="w-20 h-20 sm:w-24 sm:h-24 md:w-[104px] md:h-[104px] rounded-full bg-white flex items-center justify-center relative overflow-hidden">
            {profileImagePreview ? (
              <img
                src={profileImagePreview}
                alt="Profile"
                className="w-full h-full object-cover rounded-full"
              />
            ) : user?.profile?.profilePicture || user?.avatarUrl || user?.avatar || user?.profilePicture ? (
              <img
                src={user?.profile?.profilePicture || user?.avatarUrl || user?.avatar || user?.profilePicture}
                alt="Profile"
                className="w-full h-full object-cover rounded-full"
              />
            ) : (
              <img src={avatarIcon} alt="Avatar" className="w-8 h-8 sm:w-10 sm:h-10 md:w-[40px] md:h-[40px]" />
            )}
          </div>
          <button
            onClick={() => fileInputRef.current?.click()}
            className="absolute bottom-0 right-0 w-7 h-7 sm:w-8 sm:h-8 md:w-[32px] md:h-[32px] bg-[#004D4D] rounded-full flex items-center justify-center cursor-pointer hover:bg-[#003D3D] transition-colors"
            aria-label="Upload profile picture"
          >
            <svg
              className="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-white"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
              />
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
              />
            </svg>
          </button>
          <input
            ref={fileInputRef}
            type="file"
            accept="image/*"
            onChange={handleImageUpload}
            className="hidden"
          />
        </div>
      </div>

      <form onSubmit={handleSubmit(onSubmit)} className="flex flex-col gap-4 sm:gap-5 md:gap-6">
        <Input
          label="Full Name"
          placeholder="i.e, Mark Javed"
          variant="filled"
          size="lg"
          error={!!errors.name}
          errorMessage={errors.name?.message}
          {...register('name')}
        />

        <PhoneInput
          label="Mobile Number"
          variant="filled"
          size="md"
          placeholder="123 1112233"
          error={!!errors.phone}
          errorMessage={errors.phone?.message}
          value={watch('phone') || ''}
          {...register('phone')}
          containerClassName="border-none!"
        />

        <div className="space-y-2">
          <label className="block text-sm sm:text-base md:text-[15px] font-normal text-[#001B1B] font-outfit">
            Date of Birth
          </label>
          <div className="grid grid-cols-3 gap-2 sm:gap-3 md:gap-4">
            <Select
              value={watch('dobDay') || ''}
              onChange={value => setValue('dobDay', value, { shouldValidate: true })}
              options={days}
              placeholder="Day"
              variant="filled"
              size="lg"
              error={!!errors.dobDay}
              errorMessage={errors.dobDay?.message}
            />
            <Select
              value={watch('dobMonth') || ''}
              onChange={value => setValue('dobMonth', value, { shouldValidate: true })}
              options={months}
              placeholder="Month"
              variant="filled"
              size="lg"
              error={!!errors.dobMonth}
              errorMessage={errors.dobMonth?.message}
            />
            <Select
              value={watch('dobYear') || ''}
              onChange={value => setValue('dobYear', value, { shouldValidate: true })}
              options={years}
              placeholder="Year"
              variant="filled"
              size="lg"
              error={!!errors.dobYear}
              errorMessage={errors.dobYear?.message}
            />
          </div>
        </div>

        <Select
          label="Gender"
          placeholder="Select Option"
          options={genderOptions}
          value={watch('gender') || ''}
          onChange={value => setValue('gender', value, { shouldValidate: true })}
          variant="filled"
          size="lg"
          error={!!errors.gender}
          errorMessage={errors.gender?.message}
        />

        <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 mt-2 sm:mt-4">
          <Button variant="outline" size="xxl" onClick={onCancel} className="flex-1 w-full sm:w-auto text-sm sm:text-base">
            Cancel
          </Button>
          <Button
            variant="secondary"
            size="xxl"
            type="submit"
            disabled={isSubmitting}
            className="flex-1 w-full sm:w-auto text-sm sm:text-base"
          >
            {isSubmitting ? <Loader size={18} color="#ffffff" /> : 'Save'}
          </Button>
        </div>
      </form>
    </div>
  );
}

