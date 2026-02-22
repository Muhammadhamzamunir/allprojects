import React, { useEffect, useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useSelector } from 'react-redux';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import { toast } from 'sonner';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { selectProfile } from '../../../store/slices/professionalProfileSlice';
import Input from '../../../modules/atoms/input';
import PhoneInput from '../../../modules/molecules/phoneInput';
import Select from '../../../modules/atoms/select';
import Textarea from '../../../modules/atoms/textarea';
import Button from '../../../modules/atoms/button';
import MultiSelect from '../../../modules/molecules/multiSelect';
import LocationInput from '../../../modules/atoms/locationInput';
import { User } from '../../../components/svgIcons/user';
import { profileCompletionSchema } from '../../../validations/professional/profileCompletionValidation';
import { useUpdateProfessionalProfileMutation } from '../../../store/api/professional/professionalApi';
import { useLazyGetCurrentUserManuallyQuery } from '../../../store/api/authApi';
import { parseDateOfBirth, formatDateOfBirth } from '../../../utils/dateUtils';
import Loader from '../../../modules/atoms/loader';
import { useGetMainServicesQuery } from '../../../store/api/public/publicApi';
import { getCountryOptions } from '../../../utils/countryUtils';

const daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

const timeOptions = Array.from({ length: 96 }, (_, i) => {
  const totalMinutes = i * 15;
  const hours = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
  const minutes = String(totalMinutes % 60).padStart(2, '0');
  return `${hours}:${minutes}`;
});

const genderOptions = [
  { label: 'Male', value: 'male' },
  { label: 'Female', value: 'female' },
  { label: 'Other', value: 'other' },
];

const days = Array.from({ length: 31 }, (_, i) => String(i + 1).padStart(2, '0'));
const months = Array.from({ length: 12 }, (_, i) => String(i + 1).padStart(2, '0'));
const currentYear = new Date().getFullYear();
const years = Array.from({ length: 80 }, (_, i) => String(currentYear - i));
const countryOptions = getCountryOptions();

export default function ProfileDetailsForm({ from = 'dashboard', onClose }) {
  const navigate = useNavigate();
  const user = useSelector(selectCurrentUser);
  const profile = useSelector(selectProfile);
  const fileInputRef = useRef(null);
  const [openingHours, setOpeningHours] = useState([]);
  const [profileImagePreview, setProfileImagePreview] = useState(null);
  const [selectedProfilePicture, setSelectedProfilePicture] = useState(null);
  const { data: mainServices, isLoading: isLoadingMainServices } = useGetMainServicesQuery();
  const [updateProfessionalProfile, { isLoading: isSubmitting }] =
    useUpdateProfessionalProfileMutation();
  const [getCurrentUserManually] = useLazyGetCurrentUserManuallyQuery();
  const {
    register,
    handleSubmit,
    setValue,
    watch,
    reset,
    formState: { errors },
  } = useForm({
    resolver: yupResolver(profileCompletionSchema),
  });

  useEffect(() => {
    const nextParsedDob = parseDateOfBirth(profile?.dob || user?.dob);
    if (profile?.workingHours?.length) {
      const nextOpeningHours = daysOfWeek.reduce((acc, day) => {
        const profileHours = profile.workingHours.find(wh => wh.day === day);
        return {
          ...acc,
          [day]: {
            day,
            isOpen: profileHours?.isOpen ?? true,
            openingTime: profileHours?.openingTime || '09:00',
            closingTime: profileHours?.closingTime || '18:00',
          },
        };
      }, {});

      setOpeningHours(
        nextOpeningHours ||
          daysOfWeek.reduce(
            (acc, day) => ({
              ...acc,
              [day]: { day, isOpen: true, openingTime: '09:00', closingTime: '18:00' },
            }),
            {}
          )
      );
    }

    // Extract speciality IDs from profile data
    const specialityIds = user?.speciality
      ? user.speciality.map(spec => (typeof spec === 'string' ? spec : spec._id || spec))
      : [];

    reset({
      _id: user?._id || '',
      profileId: profile?._id || '',
      name: user?.name || '',
      email: user?.email || '',
      phone: user?.phone || profile?.phone || '',
      gender: user?.gender || profile?.gender || 'male',
      dobDay: nextParsedDob.day,
      dobMonth: nextParsedDob.month,
      dobYear: nextParsedDob.year,
      country: user?.profile?.country || profile?.country || '',
      location: profile?.location || null,
      speciality: specialityIds,
      about: profile?.about || '',
      profilePicture: profile?.profilePicture,
      portfolio: profile?.portfolio || [],
    });
  }, [profile, user, reset]);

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

  const handleOpeningHoursChange = (day, field, value) => {
    setOpeningHours(prev => ({
      ...prev,
      [day]: {
        ...prev[day],
        [field]: value,
      },
    }));
  };

  const handleToggleDay = day => {
    setOpeningHours(prev => {
      const current = prev[day];
      const nextIsOpen = !current?.isOpen;

      return {
        ...prev,
        [day]: {
          ...current,
          isOpen: nextIsOpen,
          openingTime: nextIsOpen ? '09:00' : '',
          closingTime: nextIsOpen ? '18:00' : '',
        },
      };
    });
  };

  const buildPayload = data => {
    const dob = formatDateOfBirth(data.dobDay, data.dobMonth, data.dobYear);

    const workingHours = daysOfWeek.map(day => {
      const config = openingHours[day];
      return {
        day,
        isOpen: config?.isOpen ?? true,
        openingTime: config?.openingTime || '00:00',
        closingTime: config?.closingTime || '00:00',
      };
    });

    const formData = new FormData();
    formData.append('_id', data._id);
    formData.append('profileId', data.profileId);
    formData.append('name', data.name);
    formData.append('email', data.email);
    formData.append('phone', data.phone);
    formData.append('dob', dob);
    formData.append('gender', data.gender);
    formData.append('country', data.country || '');

    formData.append('location', JSON.stringify(data.location || {}));

    formData.append('workingHours', JSON.stringify(workingHours));
    formData.append('about', data.about);
    formData.append('portfolio', JSON.stringify(data.portfolio || []));
    formData.append('speciality', JSON.stringify(data.speciality || []));

    if (selectedProfilePicture instanceof File) {
      formData.append('profilePicture', selectedProfilePicture);
    } else {
      formData.append('profilePicture', data.profilePicture);
    }

    return formData;
  };

  const onSubmit = async values => {
    try {
      const payload = buildPayload(values);
      await updateProfessionalProfile(payload).unwrap();
      
      // Refresh current user data
      await getCurrentUserManually().unwrap();
      
      if (from === 'settings' && onClose) {
        onClose();
      } else if (from === 'settings') {
        navigate('/professional/settings/personal-info');
      } else {
        navigate('/professional');
      }
      setSelectedProfilePicture(null);
      setProfileImagePreview(null);
    } catch (error) {
      console.error('Failed to update profile', error);
    }
  };

  const handleClose = () => {
    if (from === 'settings' && onClose) {
      onClose();
    } else if (from === 'settings') {
      navigate('/professional/settings/personal-info');
    } else {
      navigate('/professional');
    }
  };

  return (
    <div
      className={`${from === 'settings' ? 'justify-start' : 'justify-center'} bg-white flex items-center `}
    >
      <div className="w-full max-w-[1028px]">
        <div className="bg-[#E6EDED] rounded-[28px] p-6 relative">
          {/* Header */}
          <div className="mb-8">
            <h1
              className={`${from === 'settings' ? 'text-[22px] font-medium text-black font-outfit tracking-[-0.44px] mb-4' : 'text-[32px]'} font-medium text-[#202224] font-outfit tracking-[-1px] mb-4`}
            >
              {watch('profileId') ? 'Edit' : 'Add'} your{' '}
              {watch('profileId') ? 'Personal Info' : 'Professional Detail'}
            </h1>
            {from !== 'settings' && (
              <p className="text-[16px] font-normal text-black font-outfit leading-[27.923px] tracking-[-0.32px]">
                Complete these tasks to set up your account
              </p>
            )}
          </div>

          {/* Profile Image Upload */}
          <div className="flex md:flex-row flex-col gap-6 items-center mb-8">
            <div className="flex flex-col items-center">
              <div className="w-[104px] h-[104px] rounded-[52px] bg-white flex items-center justify-center  relative overflow-hidden">
                {profileImagePreview ? (
                  <img
                    src={profileImagePreview}
                    alt="Profile"
                    className="w-full h-full object-cover rounded-[52px]"
                  />
                ) : profile?.profilePicture || user?.profilePicture || user?.avatar ? (
                  <img
                    src={profile?.profilePicture || user.profilePicture || user.avatar}
                    alt="Profile"
                    className="w-full h-full object-cover rounded-[52px]"
                  />
                ) : (
                  <User className="w-[40px] h-[40px]" />
                )}
              </div>
            </div>
            <Button variant="outline" size="lg" onClick={() => fileInputRef.current?.click()}>
              Upload Image
            </Button>
            <input
              ref={fileInputRef}
              type="file"
              accept="image/*"
              onChange={handleImageUpload}
              className="hidden"
            />
          </div>

          {/* Form Fields */}
          <div className="flex flex-col gap-[33px]">
            <div className="flex flex-col gap-6">
              {/* Full Name and Email */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                <div>
                  <Input
                    label="Full Name"
                    placeholder="i.e, Mark"
                    error={!!errors.name}
                    errorMessage={errors.name?.message}
                    variant="filled"
                    size="lg"
                    {...register('name')}
                  />
                </div>
                <div>
                  <Input
                    disabled={true}
                    label="Email Address"
                    type="email"
                    placeholder="markjaved@email.com"
                    error={!!errors.email}
                    errorMessage={errors.email?.message}
                    variant="filled"
                    size="lg"
                    {...register('email')}
                  />
                </div>
              </div>

              {/* Mobile and Gender */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                <div>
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
                </div>
                <div>
                  <Select
                    label="Gender"
                    placeholder="Select Option"
                    options={genderOptions}
                    value={watch('gender') || ''}
                    onChange={value => setValue('gender', value, { shouldValidate: true })}
                    variant="filled"
                    size="lg"
                  />
                  {errors.gender && (
                    <p className="mt-1.5 text-sm text-red-500">{errors.gender?.message}</p>
                  )}
                </div>
              </div>

              {/* DOB */}
              <div className="space-y-2 w-full">
                <label className="block text-[15px] font-normal text-[#001B1B] font-outfit">
                  Date of Birth
                </label>
                <div className="grid grid-cols-3 gap-4 w-full">
                  <div>
                    <Select
                      value={watch('dobDay') || ''}
                      onChange={value => setValue('dobDay', value, { shouldValidate: true })}
                      options={days}
                      placeholder="Day"
                      variant="filled"
                      size="lg"
                      error={!!errors.dobDay}
                      errorMessage={errors.dobDay?.message}
                      className="w-full!"
                    />
                  </div>
                  <div>
                    <Select
                      value={watch('dobMonth') || ''}
                      onChange={value => setValue('dobMonth', value, { shouldValidate: true })}
                      options={months}
                      placeholder="Month"
                      variant="filled"
                      size="lg"
                      error={!!errors.dobMonth}
                      errorMessage={errors.dobMonth?.message}
                      className="w-full!"
                    />
                  </div>
                  <div>
                    <Select
                      value={watch('dobYear') || ''}
                      onChange={value => setValue('dobYear', value, { shouldValidate: true })}
                      options={years}
                      placeholder="Year"
                      variant="filled"
                      size="lg"
                      error={!!errors.dobYear}
                      errorMessage={errors.dobYear?.message}
                      className="w-full!"
                    />
                  </div>
                </div>
              </div>

              {/* Country */}
              <div className="grid grid-cols-1 w-full">
                <Select
                  label="Country"
                  placeholder="Select Country"
                  options={countryOptions}
                  value={watch('country') || ''}
                  onChange={value => setValue('country', value, { shouldValidate: true })}
                  variant="filled"
                  size="lg"
                  error={!!errors.country}
                  errorMessage={errors.country?.message}
                />
              </div>

              {/* Location */}
              <div className="grid grid-cols-1 w-full">
                <LocationInput
                  label="Address"
                  placeholder="e.g. London, UK"
                  value={watch('location')}
                  onChange={e => {
                    const locationValue = e.target.value;
                    setValue('location', locationValue, { shouldValidate: true });
                  }}
                  error={!!errors.location}
                  errorMessage={errors.location?.message}
                  variant="filled"
                />
              </div>

              {/* Speciality */}
              <div className="grid grid-cols-1 w-full">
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
                  onChange={value => setValue('speciality', value, { shouldValidate: true })}
                  placeholder="Select specialities"
                  error={!!errors.speciality}
                  errorMessage={errors.speciality?.message}
                  inputClassName="bg-white border-none!"
                />
              </div>

              {/* Opening Hours */}
              <div className="flex flex-col gap-6">
                <p className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
                  Opening and Closing Time
                </p>
                {daysOfWeek.map(day => {
                  const config = openingHours[day];
                  const isOpen = config?.isOpen ?? true;

                  return (
                    <div key={day} className="grid grid-cols-12 gap-2 w-full items-center">
                      <div className="col-span-4 lg:col-span-3">
                        <Input
                          value={day}
                          disabled
                          variant="filled"
                          size="lg"
                          className="px-3! md:px-5"
                        />
                      </div>
                      <div className="lg:col-span-4 col-span-5 flex min-[380px]:flex-row flex-col items-center  gap-2">
                        <Select
                          placeholder="09:00"
                          options={timeOptions}
                          value={config?.openingTime}
                          onChange={value => handleOpeningHoursChange(day, 'openingTime', value)}
                          variant="filled"
                          size="lg"
                          disabled={!isOpen}
                          className={`h-[54px] rounded-[6px] px-3! md:px-5 border-[0.5px] border-[rgba(0,0,0,0.2)] ${
                            !isOpen ? 'opacity-50 cursor-not-allowed' : ''
                          }`}
                        />
                        <Select
                          placeholder="18:00"
                          options={timeOptions}
                          value={config?.closingTime}
                          onChange={value => handleOpeningHoursChange(day, 'closingTime', value)}
                          variant="filled"
                          size="lg"
                          disabled={!isOpen}
                          className={`h-[54px] rounded-[6px] px-3! md:px-5 border-[0.5px] border-[rgba(0,0,0,0.2)] ${
                            !isOpen ? 'opacity-50 cursor-not-allowed' : ''
                          }`}
                        />
                      </div>
                      <span className="col-span-3 lg:col-span-3 md:block flex items-end justify-end">
                        <button
                          type="button"
                          onClick={() => handleToggleDay(day)}
                          className={`w-8 h-8 shrink-0 cursor-pointer rounded-full flex items-center justify-center text-lg font-semibold border transition-colors ${
                            isOpen
                              ? 'border-red-200 text-red-500 hover:bg-red-50'
                              : 'border-[#004D4D]/40 text-[#004D4D] hover:bg-[#004D4D]/5'
                          }`}
                          aria-label={isOpen ? `Close ${day}` : `Re-open ${day}`}
                        >
                          {isOpen ? '×' : '+'}
                        </button>
                      </span>
                    </div>
                  );
                })}
              </div>

              {/* About */}
              <div>
                <Textarea
                  label="About"
                  value={watch('about') || ''}
                  placeholder="Type your about information here..."
                  error={!!errors.about}
                  errorMessage={errors.about?.message}
                  variant="filled"
                  size="md"
                  rows={6}
                  {...register('about')}
                />
              </div>
            </div>

            {/* Action Buttons */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <Button variant="outline" size="xxl" onClick={handleClose} className="w-full">
                Close
              </Button>
              <Button
                variant="secondary"
                size="xxl"
                onClick={handleSubmit(onSubmit)}
                disabled={isSubmitting}
                className="w-full"
              >
                {isSubmitting ? (
                  <Loader size={18} color="#ffffff" />
                ) : watch('profileId') ? (
                  'Update'
                ) : (
                  'Save'
                )}
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
