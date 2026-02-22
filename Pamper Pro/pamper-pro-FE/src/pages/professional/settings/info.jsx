import React, { useState, useEffect, useRef } from 'react';
import { useSelector } from 'react-redux';
import { useGetCurrentUserQuery } from '../../../store/api/authApi';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import Button from '../../../modules/atoms/button';
import Input from '../../../modules/atoms/input';
import Select from '../../../modules/atoms/select';
import PhoneInput from '../../../modules/molecules/phoneInput';

// Image imports - using local paths for downloaded assets
import avatarIcon from '../../../assets/images/figma/avatar-icon.svg';
import editCameraIcon from '../../../assets/images/figma/edit-camera-icon.svg';
import dividerLine from '../../../assets/images/figma/divider-line.svg';

export default function PersonalInfo() {
  const currentUser = useSelector(selectCurrentUser);
  const { data: userData, refetch } = useGetCurrentUserQuery();
  const [isEditMode, setIsEditMode] = useState(false);
  const [profileImagePreview, setProfileImagePreview] = useState(null);
  const [profileImageFile, setProfileImageFile] = useState(null);
  const fileInputRef = useRef(null);

  // Get the latest user data
  const user = userData?.data?.user || currentUser || {};

  // Parse user name into first and last name
  const parseName = (fullName = '') => {
    const parts = fullName.trim().split(/\s+/);
    return {
      firstName: parts[0] || '',
      lastName: parts.slice(1).join(' ') || '',
    };
  };

  // Parse date of birth (assuming format: YYYY-MM-DD or DD-MM-YYYY)
  const parseDateOfBirth = dob => {
    if (!dob) return { day: '', month: '', year: '' };

    let day, month, year;
    if (dob.includes('-')) {
      const parts = dob.split('-');
      // Try to determine format
      if (parts[0].length === 4) {
        // YYYY-MM-DD
        [year, month, day] = parts;
      } else {
        // DD-MM-YYYY
        [day, month, year] = parts;
      }
    } else if (dob.includes('/')) {
      const parts = dob.split('/');
      if (parts[0].length === 4) {
        [year, month, day] = parts;
      } else {
        [day, month, year] = parts;
      }
    }

    return {
      day: day?.padStart(2, '0') || '',
      month: month?.padStart(2, '0') || '',
      year: year || '',
    };
  };

  // Parse phone number into country code and number
  const parsePhone = (phone = '') => {
    if (!phone) return { countryCode: '+92', mobile: '' };

    const match = phone.match(/^(\+\d{1,3})\s*(.+)$/);
    if (match) {
      return { countryCode: match[1], mobile: match[2] };
    }

    // Default to +92 if no country code found
    return { countryCode: '+92', mobile: phone.replace(/^\+92\s*/, '') };
  };

  const { firstName: initialFirstName, lastName: initialLastName } = parseName(user.name || '');
  const initialDateOfBirth = parseDateOfBirth(user.dateOfBirth || user.dob || user.date_of_birth);
  const { countryCode: initialCountryCode, mobile: initialMobile } = parsePhone(
    user.phone || user.mobile || user.phoneNumber
  );

  const [formData, setFormData] = useState({
    firstName: initialFirstName,
    lastName: initialLastName,
    email: user.email || '',
    mobile: initialMobile,
    countryCode: initialCountryCode,
    dateOfBirth: initialDateOfBirth,
    gender: user.gender || '',
  });

  // Update form data when user data changes
  useEffect(() => {
    const { firstName, lastName } = parseName(user.name || '');
    const dob = parseDateOfBirth(user.dateOfBirth || user.dob || user.date_of_birth);
    const { countryCode, mobile } = parsePhone(user.phone || user.mobile || user.phoneNumber);

    setFormData({
      firstName,
      lastName,
      email: user.email || '',
      mobile,
      countryCode,
      dateOfBirth: dob,
      gender: user.gender || '',
    });
  }, [user]);

  const handleEditClick = () => {
    setIsEditMode(true);
  };

  const handleCancel = () => {
    // Reset to original user data
    const { firstName, lastName } = parseName(user.name || '');
    const dob = parseDateOfBirth(user.dateOfBirth || user.dob || user.date_of_birth);
    const { countryCode, mobile } = parsePhone(user.phone || user.mobile || user.phoneNumber);

    setFormData({
      firstName,
      lastName,
      email: user.email || '',
      mobile,
      countryCode,
      dateOfBirth: dob,
      gender: user.gender || '',
    });
    setIsEditMode(false);
    setProfileImagePreview(null);
    setProfileImageFile(null);
    if (fileInputRef.current) {
      fileInputRef.current.value = '';
    }
  };

  const handleProfileImageClick = () => {
    if (isEditMode && fileInputRef.current) {
      fileInputRef.current.click();
    }
  };

  const handleFileChange = e => {
    const file = e.target.files[0];
    if (file) {
      // Validate file type
      if (!file.type.startsWith('image/')) {
        alert('Please select an image file');
        return;
      }

      // Validate file size (e.g., max 5MB)
      if (file.size > 5 * 1024 * 1024) {
        alert('Image size should be less than 5MB');
        return;
      }

      setProfileImageFile(file);

      // Create preview
      const reader = new FileReader();
      reader.onloadend = () => {
        setProfileImagePreview(reader.result);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSave = async () => {
    try {
      // TODO: Add API call to update user profile
      // Prepare form data for upload
      const formDataToSend = new FormData();
      formDataToSend.append('name', `${formData.firstName} ${formData.lastName}`.trim());
      formDataToSend.append('email', formData.email);
      formDataToSend.append('phone', `${formData.countryCode} ${formData.mobile}`);
      formDataToSend.append(
        'dateOfBirth',
        `${formData.dateOfBirth.year}-${formData.dateOfBirth.month}-${formData.dateOfBirth.day}`
      );
      formDataToSend.append('gender', formData.gender);

      // Append profile image if uploaded
      if (profileImageFile) {
        formDataToSend.append('profilePicture', profileImageFile);
      }

      // Example API call (replace with your actual endpoint):
      // const response = await fetch('/api/user/profile', {
      //   method: 'PATCH',
      //   body: formDataToSend,
      //   headers: {
      //     'Authorization': `Bearer ${token}`,
      //   },
      // });

      // Refetch user data after update
      await refetch();
      setIsEditMode(false);
      setProfileImagePreview(null);
      setProfileImageFile(null);
      if (fileInputRef.current) {
        fileInputRef.current.value = '';
      }
    } catch (error) {
      console.error('Error updating profile:', error);
      // TODO: Show error toast/notification
    }
  };

  const handleInputChange = (field, value) => {
    if (field.includes('.')) {
      const [parent, child] = field.split('.');
      setFormData(prev => ({
        ...prev,
        [parent]: {
          ...prev[parent],
          [child]: value,
        },
      }));
    } else {
      setFormData(prev => ({
        ...prev,
        [field]: value,
      }));
    }
  };

  const genderOptions = [
    { label: 'Male', value: 'Male' },
    { label: 'Female', value: 'Female' },
    { label: 'Other', value: 'Other' },
  ];

  const days = Array.from({ length: 31 }, (_, i) => ({
    label: String(i + 1).padStart(2, '0'),
    value: String(i + 1).padStart(2, '0'),
  }));

  const months = [
    { label: '01', value: '01' },
    { label: '02', value: '02' },
    { label: '03', value: '03' },
    { label: '04', value: '04' },
    { label: '05', value: '05' },
    { label: '06', value: '06' },
    { label: '07', value: '07' },
    { label: '08', value: '08' },
    { label: '09', value: '09' },
    { label: '10', value: '10' },
    { label: '11', value: '11' },
    { label: '12', value: '12' },
  ];

  const currentYear = new Date().getFullYear();
  const years = Array.from({ length: 100 }, (_, i) => ({
    label: String(currentYear - i),
    value: String(currentYear - i),
  }));

  return (
    <div className="w-full px-3 sm:px-4 md:px-0">
      {/* Personal Info Display/Edit */}
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-2xl p-4 sm:p-5 md:p-6 relative lg:max-w-xl">
        {/* Header */}
        <div className="flex items-center justify-between mb-4 sm:mb-6 md:mb-8">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Account Setting
          </h2>
          {!isEditMode && (
            <button
              onClick={handleEditClick}
              className="text-xs sm:text-sm md:text-[14px] cursor-pointer font-medium text-[#004D4D] font-outfit underline"
            >
              Edit
            </button>
          )}
        </div>

        {/* Profile Section */}
        <div className="flex flex-col items-center mb-4 sm:mb-6 md:mb-8">
          <div className="relative mb-4 sm:mb-5 md:mb-6">
            <div
              className={`w-20 h-20 sm:w-24 sm:h-24 md:w-[104px] md:h-[104px] rounded-full bg-white flex items-center justify-center relative ${
                isEditMode ? 'cursor-pointer hover:opacity-90 transition-opacity' : ''
              }`}
              onClick={handleProfileImageClick}
            >
              {profileImagePreview ? (
                <img
                  src={profileImagePreview}
                  alt="Profile Preview"
                  className="w-full h-full rounded-full object-cover"
                />
              ) : user.profilePicture || user.profile?.profilePicture ? (
                <img
                  src={user.profilePicture || user.profile?.profilePicture}
                  alt="Profile"
                  className="w-full h-full rounded-full object-cover"
                />
              ) : (
                <img src={avatarIcon} alt="Avatar" className="w-8 h-8 sm:w-10 sm:h-10" />
              )}
              {isEditMode && (
                <div className="absolute left-[58px] top-[66px] sm:left-[70px] sm:top-[78px] w-5 h-5 sm:w-[26px] sm:h-[26px] cursor-pointer z-10">
                  <img src={editCameraIcon} alt="Edit" className="w-full h-full" />
                </div>
              )}
            </div>
            {isEditMode && (
              <input
                type="file"
                ref={fileInputRef}
                onChange={handleFileChange}
                accept="image/*"
                className="hidden"
              />
            )}
          </div>
          <div className="text-center">
            <p className="text-lg sm:text-xl md:text-[24px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.72px] mb-1.5">
              {formData.firstName} {formData.lastName}
            </p>
            <p className="text-sm sm:text-base md:text-[16px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.48px] wrap-break-word">
              {formData.email}
            </p>
          </div>
        </div>

        {/* Divider */}
        <div className="flex justify-center mb-4 sm:mb-6 md:mb-8">
          <img src={dividerLine} alt="Divider" className="w-full max-w-[280px] sm:max-w-[320px] md:w-[340px] h-px" />
        </div>

        {/* Info Fields */}
        <div className="space-y-4 sm:space-y-5 md:space-y-6 px-2 sm:px-4 md:px-0">
          {isEditMode ? (
            <>
              {/* Edit Mode - Inputs */}
              <Input
                label="First Name"
                placeholder="i.e, Mark"
                value={formData.firstName}
                onChange={e => handleInputChange('firstName', e.target.value)}
                variant="filled"
                size="md"
                className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
              />

              <Input
                label="Last Name"
                placeholder="i.e, Javed"
                value={formData.lastName}
                onChange={e => handleInputChange('lastName', e.target.value)}
                variant="filled"
                size="md"
                className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
              />

              <Input
                label="Email Address"
                placeholder="markjaved@email.com"
                type="email"
                value={formData.email}
                onChange={e => handleInputChange('email', e.target.value)}
                variant="filled"
                size="md"
                className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
              />

              {/* Mobile Number with Country Code */}
              <PhoneInput
                label="Mobile Number"
                countryCode={formData.countryCode}
                value={formData.mobile}
                onCountryCodeChange={value => handleInputChange('countryCode', value)}
                onPhoneChange={value => handleInputChange('mobile', value)}
                variant="filled"
                size="md"
                placeholder="123 1112233"
              />

              {/* Date of Birth */}
              <div className="space-y-2">
                <label className="block text-[15px] font-normal text-[#001B1B] font-outfit">
                  Date of Birth
                </label>
                <div className="flex gap-4">
                  <div className="flex-1">
                    <Select
                      value={formData.dateOfBirth.day}
                      onChange={value => handleInputChange('dateOfBirth.day', value)}
                      options={days}
                      placeholder="Day"
                      variant="filled"
                      size="md"
                      className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px]"
                    />
                  </div>
                  <div className="min-w-[103px]">
                    <Select
                      value={formData.dateOfBirth.month}
                      onChange={value => handleInputChange('dateOfBirth.month', value)}
                      options={months}
                      placeholder="Month"
                      variant="filled"
                      size="md"
                      className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px]"
                    />
                  </div>
                  <div className="min-w-[90px]">
                    <Select
                      value={formData.dateOfBirth.year}
                      onChange={value => handleInputChange('dateOfBirth.year', value)}
                      options={years}
                      placeholder="Year"
                      variant="filled"
                      size="md"
                      className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px]"
                    />
                  </div>
                </div>
              </div>

              {/* Gender */}
              <Select
                label="Gender"
                value={formData.gender}
                onChange={value => handleInputChange('gender', value)}
                options={genderOptions}
                placeholder="Select Gender"
                variant="filled"
                size="md"
                className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px]"
              />

              {/* Save and Cancel Buttons */}
              <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 mt-4 sm:mt-6 md:mt-8">
                <Button variant="outline" size="xxl" onClick={handleCancel} className="sm:mt-0 mt-4 sm:mt-8 flex-1 text-sm sm:text-base">
                  Cancel
                </Button>
                <Button variant="tertiary" size="md" onClick={handleSave} className="flex-1 text-sm sm:text-base">
                  Save
                </Button>
              </div>
            </>
          ) : (
            <>
              {/* Display Mode */}
              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  First Name
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] wrap-break-word">
                  {formData.firstName || '-'}
                </p>
              </div>

              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Last Name
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] wrap-break-word">
                  {formData.lastName || '-'}
                </p>
              </div>

              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Mobile
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] wrap-break-word">
                  {formData.countryCode} {formData.mobile || '-'}
                </p>
              </div>

              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Email
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] wrap-break-word">
                  {formData.email || '-'}
                </p>
              </div>

              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Date of Birth
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                  {formData.dateOfBirth.day &&
                  formData.dateOfBirth.month &&
                  formData.dateOfBirth.year
                    ? `${formData.dateOfBirth.day}-${formData.dateOfBirth.month}-${formData.dateOfBirth.year}`
                    : '-'}
                </p>
              </div>

              <div className="flex flex-col gap-1 sm:gap-1.5">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Gender
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                  {formData.gender || '-'}
                </p>
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}
