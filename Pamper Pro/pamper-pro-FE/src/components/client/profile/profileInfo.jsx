import React from 'react';
import avatarIcon from '../../../assets/images/figma/avatar-icon.svg';
import { displayDateOfBirth } from '../../../utils/dateUtils';

export default function ProfileInfo({ user, onEditClick }) {
  return (
    <div className="bg-[#F3F3F3] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 md:p-6 w-full">
      <div className="flex justify-between items-center mb-4 sm:mb-6 md:mb-8">
        <div></div>
        <button
          onClick={onEditClick}
          className="text-xs sm:text-sm md:text-[14px] font-medium text-[#004D4D] font-outfit underline cursor-pointer hover:text-[#003D3D] decoration-solid underline-offset-2"
        >
          Edit
        </button>
      </div>

      <div className="flex flex-col items-center mb-2 sm:mb-4">
        <div className="w-20 h-20 sm:w-24 sm:h-24 md:w-[104px] md:h-[104px] rounded-full bg-white flex items-center justify-center relative overflow-hidden">
          {user?.profile?.profilePicture ? (
            <img
              src={user?.profile?.profilePicture}
              alt="Profile"
              className="w-full h-full object-cover rounded-full"
            />
          ) : (
            <img src={avatarIcon} alt="Avatar" className="w-8 h-8 sm:w-10 sm:h-10 md:w-[40px] md:h-[40px]" />
          )}
        </div>
      </div>

      <div className="mb-4 sm:mb-5 md:mb-6">
        <h3 className="text-lg sm:text-xl md:text-[24px] text-center font-medium text-[#2E2E2E] font-outfit tracking-[-0.72px] mb-3 sm:mb-4">
          {user?.name || '-'}
        </h3>
        <div className="h-px bg-black/10 mb-4 sm:mb-5 md:mb-6" />
      </div>

      <div className="flex flex-col gap-4 sm:gap-5 md:gap-6">
        <div className="flex flex-col gap-1 sm:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Full Name
          </p>
          <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
            {user?.name || '-'}
          </p>
        </div>

        <div className="flex flex-col gap-1 sm:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Mobile
          </p>
          <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
            {user?.phone || '-'}
          </p>
        </div>

        <div className="flex flex-col gap-1 sm:gap-[6px]">
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Email
          </p>
          <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px] break-words">
            {user?.email || '-'}
          </p>
        </div>

        {true && (
          <div className="flex flex-col gap-1 sm:gap-[6px]">
            <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
              Date of Birth
            </p>
            <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
              {displayDateOfBirth(user?.profile?.dob)|| '-'}
            </p>
          </div>
        )}

        {true && (
          <div className="flex flex-col gap-1 sm:gap-[6px]">
            <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
              Gender
            </p>
            <p className="text-base sm:text-lg md:text-[18px] font-medium text-[#2E2E2E] font-outfit tracking-[-0.54px]">
              {user?.profile?.gender?.charAt(0).toUpperCase() + user?.profile?.gender?.slice(1) || '-'}
            </p>
          </div>
        )}
      </div>
    </div>
  );
}

