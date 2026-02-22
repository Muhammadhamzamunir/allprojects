import React, { useState, useMemo } from 'react';
import { useSelector } from 'react-redux';
import { useGetCurrentUserQuery } from '../../../store/api/authApi';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import EditBusinessInfo from '../../../components/professional/editBusinessInfo';
import { useGetProfessionalDetailsQuery } from '../../../store/api/professional/professionalApi';
import avatarIcon from '../../../assets/images/figma/avatar-icon.svg';
import { displayDateOfBirth } from '../../../utils/dateUtils';
import ProfileDetailsForm from '../initials/profileDetailsForm';
import {CategoryCell} from '../../../modules/molecules/tableCells';
import { getCountryName } from '../../../utils/countryUtils';
export default function PersonalInfo() {
  const currentUser = useSelector(selectCurrentUser);
  const { data: profileData, isLoading } = useGetProfessionalDetailsQuery(
    { userId: currentUser?._id },
    { skip: !currentUser?._id }
  );

  const [isEditMode, setIsEditMode] = useState(false);

  const handleEditClick = () => {
    setIsEditMode(true);
  };

  const handleCancel = () => {
    setIsEditMode(false);
  };

  if (isEditMode) {
    return <ProfileDetailsForm from="settings" onClose={handleCancel} />;
  }

  return (
    <div className="w-full ">
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 md:p-6 relative lg:max-w-5xl w-full">
        <div className="flex justify-between items-center mb-4 sm:mb-6 md:mb-8 relative">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Personal Info
          </h2>
          <button
            onClick={handleEditClick}
            className="text-xs sm:text-sm md:text-[14px] font-medium text-[#004D4D] font-outfit underline cursor-pointer hover:text-[#003D3D] decoration-solid underline-offset-2"
          >
            Edit
          </button>
        </div>

        <div className="relative mb-6 sm:mb-8 md:mb-12 flex gap-4 sm:gap-5 md:gap-6 flex-col xl:flex-row">
          <div className="flex items-center gap-3 sm:gap-4 md:gap-6 justify-start relative">
            <div className="relative">
              <div className="w-16 h-16 sm:w-20 sm:h-20 md:w-[104px] md:h-[104px] rounded-full bg-white flex items-center justify-center relative overflow-hidden">
                {profileData?.data?.profile?.profilePicture ? (
                  <img
                    src={profileData?.data?.profile?.profilePicture}
                    alt="Profile"
                    className="w-full h-full object-cover rounded-full"
                  />
                ) : (
                  <img
                    src={avatarIcon}
                    alt="Avatar"
                    className="w-8 h-8 sm:w-10 sm:h-10 md:w-[40px] md:h-[40px]"
                  />
                )}
              </div>
            </div>
            <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px] min-w-0 flex-1">
              <h3 className="text-lg sm:text-xl md:text-[24px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.72px] truncate">
                {currentUser?.name}
              </h3>
              <p className="text-sm sm:text-base md:text-[16px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.48px] break-words">
                {currentUser?.email}
              </p>
            </div>
          </div>
          <div className="hidden md:block w-px bg-black/10"></div>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 md:gap-6 mb-4 sm:mb-6 md:mb-8 relative">
            <div className="flex flex-col gap-4 sm:gap-6 md:gap-8">
              {/* First Name */}
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Name
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
                  {currentUser?.name}
                </p>
              </div>
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Gender
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                  {profileData?.data?.profile?.gender?.slice(0, 1).toUpperCase() +
                    profileData?.data?.profile?.gender?.slice(1)}
                </p>
              </div>
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Country
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                  {getCountryName(profileData?.data?.profile?.country)}
                </p>
              </div>
            </div>
            <div className="flex flex-col gap-4 sm:gap-6 md:gap-8">
              {/* Mobile */}
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Mobile
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
                  {currentUser?.phone}
                </p>
              </div>

              {/* Email */}
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Date of Birth
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
                  {displayDateOfBirth(profileData?.data?.profile?.dob)}
                </p>
              </div>
            </div>
            <div className="flex flex-col gap-4 sm:gap-6 md:gap-8">
              {/* Location */}
              <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px]">
                <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
                  Location
                </p>
                <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
                  {profileData?.data?.profile?.location?.address}
                </p>
              </div>
            </div>
          </div>
        </div>

        <div className="h-px bg-black/10 mb-4 sm:mb-6 md:mb-8" />

        {/* About Info */}
        <div className="flex flex-col gap-1.5 sm:gap-2 md:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            About Info
          </p>
          <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#2E2E2E] font-outfit leading-6 sm:leading-7 md:leading-[28px] tracking-[-0.48px] max-w-[932px] break-words">
            {profileData?.data?.profile?.about}
          </p>
        </div>
        <div className="h-px bg-black/10 my-4 sm:my-6 md:my-8" />

        {/* Speciality */}
        <div className="flex flex-col gap-1.5 sm:gap-2 md:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Speciality
          </p>
          <div className="flex flex-wrap gap-2">
            {currentUser?.speciality?.length > 0 ? (
             currentUser?.speciality?.map((name, index) => (
              <ul key={index} className="flex flex-wrap gap-2">
               <li key={index}>
               <span key={index} className="bg-white rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm md:text-[14px] font-normal text-[#4A4A4A]">
                  {name?.name}
                </span>
               </li>
                </ul>
              ))
              ) : <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#808080] font-outfit">No specialities selected</p>}
          </div>
        </div>
        <div className="h-px bg-black/10 my-4 sm:my-6 md:my-8" />
        <div className="flex flex-col gap-1.5 sm:gap-2 md:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Working Hours
          </p>
          <div className="text-sm sm:text-base md:text-[16px] max-w-sm font-normal text-[#2E2E2E] font-outfit leading-6 sm:leading-7 md:leading-[28px] tracking-[-0.48px]">
            <ul className="space-y-1.5 sm:space-y-2">
              {profileData?.data?.profile?.workingHours?.map(entry => (
                <li
                  key={`${entry.day}-${entry.hours}`}
                  className="flex items-center justify-between gap-2 sm:gap-4 text-xs sm:text-sm md:text-[14px]"
                >
                  <span className="">{entry.day}</span>
                  <span className="text-right break-words">
                    {entry.isOpen ? `${entry.openingTime} - ${entry.closingTime}` : 'Closed'}
                  </span>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </div>
    </div>
  );
}
