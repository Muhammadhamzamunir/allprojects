import React, { useState, useEffect, useRef } from 'react';
import { useGetCurrentUserQuery } from '../../store/api/authApi';
import Button from '../../modules/atoms/button';
import Input from '../../modules/atoms/input';
import PhoneInput from '../../modules/molecules/phoneInput';
import Select from '../../modules/atoms/select';
// Image imports
import avatarIcon from '../../assets/images/figma/avatar-icon.svg';
import editCameraIcon from '../../assets/images/figma/edit-camera-icon.svg';
import Textarea from '../../modules/atoms/textarea';

export default function EditBusinessInfo({ user, onCancel, onSave }) {
  const { refetch } = useGetCurrentUserQuery();
  const [profileImagePreview, setProfileImagePreview] = useState(null);
  const [profileImageFile, setProfileImageFile] = useState(null);
  const fileInputRef = useRef(null);
  const genderOptions = [
    { label: 'Male', value: 'Male' },
    { label: 'Female', value: 'Female' },
    { label: 'Other', value: 'Other' },
  ];
  const [gender, setGender] = useState(user?.gender || 'Male');
  const handleGenderChange = value => {
    setFormData(prev => ({
      ...prev,
      gender: value,
    }));
  };
  // Parse user name into first and last name
  const parseName = (fullName = '') => {
    const parts = fullName.trim().split(/\s+/);
    return {
      firstName: parts[0] || '',
      lastName: parts.slice(1).join(' ') || '',
    };
  };

  // Parse phone number into country code and number
  const parsePhone = (phone = '') => {
    if (!phone) return { countryCode: '+92', mobile: '' };

    const match = phone.match(/^(\+\d{1,3})\s*(.+)$/);
    if (match) {
      return { countryCode: match[1], mobile: match[2] };
    }

    return { countryCode: '+92', mobile: phone.replace(/^\+92\s*/, '') };
  };

  const { firstName: initialFirstName, lastName: initialLastName } = parseName(user?.name || '');
  const { countryCode: initialCountryCode, mobile: initialMobile } = parsePhone(
    user?.phone || user?.mobile || user?.phoneNumber
  );
  const initialAboutInfo = user?.about || user?.bio || user?.aboutInfo || '';

  const [formData, setFormData] = useState({
    firstName: initialFirstName,
    lastName: initialLastName,
    email: user?.email || '',
    mobile: initialMobile,
    countryCode: initialCountryCode,
    location: user?.location || user?.city || user?.address?.city || '',
    aboutInfo: initialAboutInfo,
  });

  // Update form data when user data changes
  useEffect(() => {
    const { firstName, lastName } = parseName(user?.name || '');
    const { countryCode, mobile } = parsePhone(user?.phone || user?.mobile || user?.phoneNumber);

    setFormData({
      firstName,
      lastName,
      email: user?.email || '',
      mobile,
      countryCode,
      location: user?.location || user?.city || user?.address?.city || '',
      aboutInfo: user?.about || user?.bio || user?.aboutInfo || '',
    });
  }, [user]);

  // Set profile image preview if user has an image
  useEffect(() => {
    if (user?.profilePicture || user?.avatar) {
      setProfileImagePreview(user.profilePicture || user.avatar);
    }
  }, [user]);

  const handleInputChange = (field, value) => {
    setFormData(prev => ({
      ...prev,
      [field]: value,
    }));
  };

  const handleImageClick = () => {
    fileInputRef.current?.click();
  };

  const handleImageChange = e => {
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
      const formDataToSend = new FormData();

      // Append form fields
      formDataToSend.append('firstName', formData.firstName);
      formDataToSend.append('lastName', formData.lastName);
      formDataToSend.append('email', formData.email);
      formDataToSend.append('phone', `${formData.countryCode} ${formData.mobile}`);
      formDataToSend.append('location', formData.location);
      formDataToSend.append('about', formData.aboutInfo);

      // Append image if selected
      if (profileImageFile) {
        formDataToSend.append('profilePicture', profileImageFile);
      }

      // TODO: Add API call to update business info
      // const response = await fetch('/api/professional/business-info', {
      //   method: 'PATCH',
      //   headers: {
      //     'Authorization': `Bearer ${token}`,
      //   },
      //   body: formDataToSend,
      // });

      // Refetch user data after update
      await refetch();

      // Call onSave callback
      onSave();
    } catch (error) {
      console.error('Error updating business info:', error);
      // TODO: Show error toast/notification
    }
  };

  return (
    <div className="w-full">
      <div className="bg-[#E6EDED] rounded-2xl p-6 relative lg:max-w-4xl">
        {/* Header */}
        <div className="mb-8">
          <h2 className="text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Edit Business Info
          </h2>
        </div>

        {/* Profile Picture Section */}
        <div className="flex items-center gap-6 mb-8">
          <div className="relative">
            <div
              className="w-[104px] h-[104px] rounded-[52px] bg-white flex items-center justify-center relative overflow-hidden cursor-pointer hover:opacity-90 transition-opacity"
              onClick={handleImageClick}
            >
              {profileImagePreview ? (
                <img
                  src={profileImagePreview}
                  alt="Profile"
                  className="w-full h-full object-cover rounded-[52px]"
                />
              ) : (
                <img src={avatarIcon} alt="Avatar" className="w-[40px] h-[40px]" />
              )}
            </div>
            <input
              ref={fileInputRef}
              type="file"
              accept="image/*"
              onChange={handleImageChange}
              className="hidden"
            />
          </div>
          <Button variant="outline" size="md" onClick={handleImageClick}>
            Upload Image
          </Button>
        </div>

        {/* Form Fields */}
        <div className="space-y-6">
          {/* First Name and Last Name Row */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
            <Input
              label="First Name"
              placeholder="Mark"
              variant="filled"
              size="md"
              value={formData.firstName}
              onChange={e => handleInputChange('firstName', e.target.value)}
              className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
            />
            <Input
              label="Last Name"
              placeholder="Javed"
              variant="filled"
              size="md"
              value={formData.lastName}
              onChange={e => handleInputChange('lastName', e.target.value)}
              className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
            />
          </div>

          {/* Mobile and Email Row */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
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
            <Input
              label="Email"
              type="email"
              placeholder="markjaved@email.com"
              variant="filled"
              size="md"
              value={formData.email}
              onChange={e => handleInputChange('email', e.target.value)}
              className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
            />
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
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

            {/* Location */}
            <Input
              label="Location"
              placeholder="Ibadan"
              variant="filled"
              size="md"
              value={formData.location}
              onChange={e => handleInputChange('location', e.target.value)}
              className="bg-white border-[0.5px] border-black/20 rounded-[6px] h-[54px] px-4"
            />
          </div>

          {/* About Info */}
          <div className="space-y-2">
            <Textarea
              label="About Info"
              value={formData.aboutInfo}
              onChange={e => handleInputChange('aboutInfo', e.target.value)}
              placeholder="Enter your business information..."
              rows={6}
              className="w-full bg-white rounded-[6px] border-0! px-4 py-3 text-[15px] text-[#2E2E2E] font-outfit "
            />
          </div>

          {/* Buttons */}
          <div className="flex gap-4 pt-4">
            <Button variant="outline" size="xxl" onClick={onCancel} className="flex-1 mt-8">
              Cancel
            </Button>
            <Button variant="tertiary" size="md" onClick={handleSave} className="flex-1">
              Save
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
