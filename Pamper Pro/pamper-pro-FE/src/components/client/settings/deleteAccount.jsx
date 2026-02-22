import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { useDeleteAccountMutation } from '../../../store/api/client/profileApi';
import { logout } from '../../../store/slices/authSlice';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import Loader from '../../../modules/atoms/loader';

const DELETE_REASONS = [
  "I created this account by mistake",
  "I do not want to use the Pamperpro Marketplace anymore",
  "I can't find the venues or services I want",
  "Other"
];

export default function DeleteAccount() {
  const navigate = useNavigate();
  const dispatch = useDispatch();
  const [deleteAccountMutation, { isLoading }] = useDeleteAccountMutation();
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [isSuccessModalOpen, setIsSuccessModalOpen] = useState(false);
  const [selectedReason, setSelectedReason] = useState('');
  const [otherReason, setOtherReason] = useState('');

  const handleDeleteAccount = () => {
    setIsDeleteModalOpen(true);
    setSelectedReason('');
    setOtherReason('');
  };

  const handleDeleteConfirm = async () => {
    if (!selectedReason) return;
    if (selectedReason === 'Other' && !otherReason.trim()) {
      return;
    }

    try {
      const reason = selectedReason === 'Other' ? otherReason : selectedReason;
      await deleteAccountMutation({ reason }).unwrap().then(() => {
        setIsDeleteModalOpen(false);
        setIsSuccessModalOpen(true);
      }).catch((error) => {
        console.error('Error:', error);
      });
    } catch (error) {
      console.error('Error:', error);
    }
  };

  const handleCloseModal = () => {
    setIsDeleteModalOpen(false);
    setSelectedReason('');
    setOtherReason('');
  };

  const handleSuccessAction = async () => {
    try {
      dispatch(logout());
      navigate('/signup');
    } catch (error) {
      console.error('Error:', error);
    }
  };

  return (
    <>
      <div className="bg-[#F3F3F3] rounded-[20px] sm:rounded-[28px] px-4 sm:px-6 md:px-[34px] py-4 sm:py-6 md:py-[30px] w-full">
        {/* Header */}
        <div className="mb-4 sm:mb-6 md:mb-[30px]">
          <h2 className="text-lg sm:text-xl md:text-[20px] font-medium text-[#172736] font-outfit mb-1">
            Delete account
          </h2>
          <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
            Are you sure you want to leave PamperPro?
          </p>
        </div>

        {/* Delete Button */}
        <div className="flex items-center justify-between">
          <Button
            variant="outline"
            size="xxl"
            onClick={handleDeleteAccount}
            className="w-full sm:w-auto text-[#C91010]! border-[#C91010]! hover:bg-[#C91010]/10! text-sm sm:text-base"
          >
            Delete My Account
          </Button>
        </div>
      </div>

      {/* Delete Account Modal */}
      <Modal
        open={isDeleteModalOpen}
        onClose={handleCloseModal}
        maxWidth="587px"
        hideDefaultHeader={true}
        className="p-0"
      >
        <div className="bg-white flex flex-col gap-[27px] items-start justify-center px-4 sm:px-6 md:px-[34px] py-6 sm:py-8 md:py-[40px] rounded-[20px] sm:rounded-[28px]">
          {/* Title */}
          <p className="font-outfit font-medium leading-normal text-[#172736] text-lg sm:text-xl md:text-[20px]">
            Delete My Account
          </p>

          {/* Farewell Message */}
          <div className="flex flex-col gap-1 items-start w-full">
            <p className="font-outfit font-semibold leading-normal text-[#172736] text-2xl sm:text-3xl md:text-[30px] tracking-[-0.6px]">
              We'll be sorry to see you go
            </p>
            <p className="font-outfit font-normal leading-normal text-[#565a73] text-sm sm:text-base md:text-[16px] tracking-[-0.48px]">
              Can we change your mind? Drop us a line at{' '}
              <a
                href="mailto:hello@pamperpro.com"
                className="text-[#004d4d] hover:underline"
              >
                hello@pamperpro.com
              </a>
            </p>
          </div>

          {/* Reason Selection */}
          <div className="flex flex-col gap-1 items-start leading-normal w-full">
            <p className="font-outfit font-semibold text-[#172736] text-xl sm:text-2xl md:text-[22px] tracking-[-0.44px]">
              Why do you wish to leave Pamperpro?
            </p>
            <p className="font-outfit font-normal text-[#565a73] text-xs sm:text-sm md:text-[14px] tracking-[-0.42px]">
              Please let us know the reason for deleting your account:
            </p>
          </div>

          {/* Radio Options */}
          <div className="flex flex-col gap-5 items-start w-full">
            <div className="flex flex-col gap-5 items-start w-full">
              {DELETE_REASONS.map((reason, index) => (
                <div key={index} className="flex flex-col gap-[15px] items-start w-full">
                  <div className="flex gap-[14px] items-center w-full">
                    {/* Radio Button */}
                    <div
                      onClick={() => setSelectedReason(reason)}
                      className={`relative shrink-0 size-6 rounded-full border border-solid cursor-pointer transition-all ${
                        selectedReason === reason
                          ? 'bg-[#004d4d] border-[#004d4d]'
                          : 'bg-white border-[#d2d5da]'
                      }`}
                    >
                      {selectedReason === reason && (
                        <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-full size-3" />
                      )}
                    </div>
                    <p
                      onClick={() => setSelectedReason(reason)}
                      className="font-outfit font-normal leading-5 text-[#001b1b] text-sm sm:text-base md:text-[16px] cursor-pointer flex-1"
                    >
                      {reason}
                    </p>
                  </div>
                  
                  {/* Textarea for "Other" option */}
                  {reason === 'Other' && selectedReason === 'Other' && (
                    <textarea
                      value={otherReason}
                      onChange={(e) => setOtherReason(e.target.value)}
                      placeholder="Please specify your reason..."
                      className="bg-[#f2f2f2] border-[0.5px] border-[rgba(0,0,0,0.2)] border-solid h-[147px] rounded-[6px] w-full px-3 sm:px-4 py-3 sm:py-4 font-outfit font-normal text-sm sm:text-base text-[#001b1b] resize-none focus:outline-none focus:ring-2 focus:ring-[#004d4d] focus:border-transparent"
                    />
                  )}
                </div>
              ))}
            </div>

            {/* Action Buttons */}
            <div className="flex gap-5 items-center w-full">
              <Button
                variant="outline"
                size="xxl"
                onClick={handleCloseModal}
                className="flex-1 border-[#004d4d] text-[#004d4d] hover:bg-[#004d4d]/10 text-sm sm:text-base md:text-[16px] mt-8"
              >
                Close
              </Button>
              <Button
                variant="tertiary"
                size="xxl"
                onClick={handleDeleteConfirm}
                disabled={!selectedReason || (selectedReason === 'Other' && !otherReason.trim())}
                className="flex-1 bg-[#004d4d] hover:bg-[#003d3d] text-white text-sm sm:text-base md:text-[16px] disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {isLoading ? <Loader size={18} color="#ffffff" /> : 'Delete'}
              </Button>
            </div>
          </div>
        </div>
      </Modal>

      {/* Success Modal */}
      <Modal
        open={isSuccessModalOpen}
        onClose={() => {}} // Prevent closing
        maxWidth="515px"
        hideDefaultHeader={true}
        className="p-0"
        disableBackdropClick={true}
        disableEscapeKeyDown={true}
      >
        <div className="rounded-[16px] sm:rounded-[20px] p-4 sm:p-6 md:p-8">
          <div className="flex flex-col items-center">
            {/* Success Icon */}
            <div className="w-16 h-16 sm:w-20 sm:h-20 md:w-[98px] md:h-[98px] mb-4 sm:mb-5 md:mb-6 flex items-center justify-center">
              <div className="w-full h-full rounded-full bg-[#004D4D] flex items-center justify-center">
                <svg
                  width="48"
                  height="48"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                  className="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12"
                >
                  <path
                    d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"
                    fill="white"
                  />
                </svg>
              </div>
            </div>

            {/* Success Message */}
            <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-[#1C1C1C] font-outfit tracking-[-0.66px] text-center mb-2">
              Account Deleted Successfully
            </h2>
            <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#595959] font-outfit leading-5 sm:leading-6 md:leading-[22px] tracking-[-0.42px] text-center mb-6 sm:mb-8 break-words px-2">
              Your account is successfully deleted, you can signup again to create a new account.
            </p>

            {/* Action Button */}
            <Button
              variant="tertiary"
              size="xxl"
              onClick={handleSuccessAction}
              className="w-full bg-[#004D4D] hover:bg-[#003D3D] text-white text-sm sm:text-base"
            >
              Back to Signup
            </Button>
          </div>
        </div>
      </Modal>
    </>
  );
}

