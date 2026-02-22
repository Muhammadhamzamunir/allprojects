import React, { useState } from 'react';
import Button from '../../../modules/atoms/button';
import ChangePasswordModal from './changePasswordModal';

export default function ChangePassword() {
  const [isModalOpen, setIsModalOpen] = useState(false);

  const handleOpenModal = () => {
    setIsModalOpen(true);
  };

  const handleCloseModal = () => {
    setIsModalOpen(false);
  };

  return (
    <>
      <div className="bg-[#F3F3F3] rounded-[20px] sm:rounded-[28px] px-4 sm:px-6 md:px-[34px] py-4 sm:py-6 md:py-[30px] w-full">
        {/* Header */}
        <div className="mb-4 sm:mb-6 md:mb-[30px]">
          <h2 className="text-lg sm:text-xl md:text-[20px] font-medium text-[#172736] font-outfit mb-1">
            Change password
          </h2>
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Update your PamperPro password
          </p>
        </div>

        {/* Update Password Button */}
        <div className="flex items-center justify-between">
          <Button
            variant="tertiary"
            size="xxl"
            onClick={handleOpenModal}
            className="max-w-[200px]"
          >
            Update Password
          </Button>
        </div>
      </div>

      {/* Change Password Modal */}
      <ChangePasswordModal open={isModalOpen} onClose={handleCloseModal} />
    </>
  );
}

