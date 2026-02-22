import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { useLogoutMutation } from '../../../store/api/authApi';
import { logout } from '../../../store/slices/authSlice';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import CloseIcon from '../../../components/svgIcons/close';

export default function DeactivateDeleteAccount() {
  const navigate = useNavigate();
  const dispatch = useDispatch();
  const [logoutMutation] = useLogoutMutation();
  const [selectedOption, setSelectedOption] = useState(null); // 'deactivate' or 'delete'
  const [isDisclaimerModalOpen, setIsDisclaimerModalOpen] = useState(false);
  const [isSuccessModalOpen, setIsSuccessModalOpen] = useState(false);
  const [actionType, setActionType] = useState(null); // 'deactivate' or 'delete'

  const handleContinue = () => {
    if (selectedOption) {
      setActionType(selectedOption);
      setIsDisclaimerModalOpen(true);
    }
  };

  const handleDisclaimerContinue = async () => {
    setIsDisclaimerModalOpen(false);
    try {
      // TODO: Add API call to deactivate/delete account
      // if (actionType === 'deactivate') {
      //   await deactivateAccount();
      // } else {
      //   await deleteAccount();
      // }

      // Show success modal
      setIsSuccessModalOpen(true);
    } catch (error) {
      console.error('Error:', error);
      // TODO: Show error toast/notification
    }
  };

  const handleSuccessAction = async () => {
    try {
      // Logout the user
      await logoutMutation().unwrap();
      dispatch(logout());

      // Navigate based on action type
      if (actionType === 'deactivate') {
        navigate('/login');
      } else {
        navigate('/signup');
      }
    } catch (error) {
      console.error('Error during logout:', error);
      // Still logout locally and navigate even if API call fails
      dispatch(logout());
      if (actionType === 'deactivate') {
        navigate('/login');
      } else {
        navigate('/signup');
      }
    }
  };

  const handleCancel = () => {
    setSelectedOption(null);
  };

  return (
    <div className="w-full">
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-2xl p-4 sm:p-5 md:p-6 relative lg:max-w-xl">
        {/* Header */}
        <div className="mb-4 sm:mb-6 md:mb-8">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Deactivate / Delete Account
          </h2>
        </div>

        {/* Description */}
        <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#595959] font-outfit tracking-[-0.48px] mb-4 sm:mb-6 md:mb-8 wrap-break-word">
          If you want to take a break, you can deactivate your account. If you think you don't will
          use again, you can permanently delete your account
        </p>

        {/* Options */}
        <div className="space-y-4 sm:space-y-6 md:space-y-8 mb-4 sm:mb-6 md:mb-8">
          {/* Deactivate Option */}
          <div className="flex items-start gap-2 sm:gap-3">
            <div className="relative mt-1 shrink-0">
              <input
                type="radio"
                id="deactivate"
                name="accountAction"
                value="deactivate"
                checked={selectedOption === 'deactivate'}
                onChange={() => setSelectedOption('deactivate')}
                className="w-4 h-4 sm:w-5 sm:h-5 md:w-[20px] md:h-[20px] cursor-pointer rounded-[6px] border border-black/20 bg-[#E6EDED] accent-[#004D4D] focus:outline-none focus:ring-0"
              />
            </div>
            <div className="flex-1 min-w-0">
              <label
                htmlFor="deactivate"
                className="block text-base sm:text-lg md:text-[18px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.54px] mb-1 sm:mb-2 cursor-pointer"
              >
                Deactivate your account
              </label>
              <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#595959] font-outfit tracking-[-0.42px] wrap-break-word">
                This can be temporary. Your profile and photo will be removed from PamperPro.
                Reactivate your account at any time.
              </p>
            </div>
          </div>

          {/* Delete Option */}
          <div className="flex items-start gap-2 sm:gap-3">
            <div className="relative mt-1 shrink-0">
              <input
                type="radio"
                id="delete"
                name="accountAction"
                value="delete"
                checked={selectedOption === 'delete'}
                onChange={() => setSelectedOption('delete')}
                className="w-4 h-4 sm:w-5 sm:h-5 md:w-[20px] md:h-[20px] cursor-pointer rounded-[6px] border border-black/20 bg-[#E6EDED] accent-[#004D4D] focus:outline-none focus:ring-0"
              />
            </div>
            <div className="flex-1 min-w-0">
              <label
                htmlFor="delete"
                className="block text-base sm:text-lg md:text-[18px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.54px] mb-1 sm:mb-2 cursor-pointer"
              >
                Delete your account
              </label>
              <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#595959] font-outfit tracking-[-0.42px] wrap-break-word">
                This is permanent. The account will no longer be available and all data on PamperPro
                will be permanently deleted. This can't be undone.
              </p>
            </div>
          </div>
        </div>

        {/* Buttons */}
        <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-5 justify-center">
          <Button
            variant="outline"
            size="xxl"
            onClick={() => navigate('/professional/settings')}
            className="flex-1 sm:mt-0 mt-4 sm:mt-8 text-sm sm:text-base"
          >
            Cancel
          </Button>
          <Button variant="tertiary" size="xxl" onClick={handleContinue} className="flex-1 text-sm sm:text-base mt-0! md:mt-8!">
            Continue
          </Button>
        </div>
      </div>

      {/* Disclaimer Modal */}
      <Modal
        open={isDisclaimerModalOpen}
        onClose={() => setIsDisclaimerModalOpen(false)}
        maxWidth="587px"
        hideDefaultHeader={false}
        title="Disclaimer"
        className="p-0"
      >
        <div className="relative px-4 sm:px-6 md:px-0">
          <div className="flex flex-col gap-6 sm:gap-8 md:gap-[38px]">
            <div className="flex flex-col gap-3 sm:gap-4 pr-0 sm:pr-4 md:pr-6 max-w-full sm:max-w-[529px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#2E2E2E] font-outfit leading-6 sm:leading-7 md:leading-[25px] max-w-full sm:max-w-[482px] wrap-break-word">
                {actionType === 'deactivate'
                  ? 'By deactivating your account, your profile will no longer be visible to other users and you will not be able to receive new bookings. However, your account data, past bookings, and payment history will be retained. You may reactivate your account at any time by logging back in.'
                  : 'By deleting your account, all of your data, including your profile, services, booking history, reviews, and earnings records, will be permanently removed from PamperPro. This action cannot be undone. Any pending bookings will be automatically cancelled, and you will lose access to your account immediately.'}
              </p>
            </div>

            {/* Continue Button */}
            <Button
              variant="tertiary"
              size="md"
              onClick={handleDisclaimerContinue}
              className="w-full bg-[#004D4D] hover:bg-[#003D3D] text-white font-outfit font-medium text-sm sm:text-base md:text-[16px] rounded-[12px] sm:rounded-[14px] h-[50px] sm:h-[55px] md:h-[60px] py-3 sm:py-4 md:py-5 px-4 sm:px-5 md:px-6"
            >
              Continue
            </Button>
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
            <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-[#1C1C1C] font-outfit tracking-[-0.66px] text-center mb-2 wrap-break-word px-2">
              {actionType === 'deactivate'
                ? 'Account Deactive Successfully'
                : 'Account Deleted Successfully'}
            </h2>
            <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#595959] font-outfit leading-5 sm:leading-6 md:leading-[22px] tracking-[-0.42px] text-center mb-6 sm:mb-7 md:mb-8 wrap-break-word px-2">
              {actionType === 'deactivate'
                ? 'Your account is successfully deactive, you can active your account on your Login details at any time.'
                : "Your account is successfully deleted, you'll need to signup and verify again."}
            </p>

            {/* Action Button */}
            <Button variant="tertiary" size="md" onClick={handleSuccessAction} className="w-full text-sm sm:text-base">
              {actionType === 'deactivate' ? 'Back to Login' : 'Back to Signup'}
            </Button>
          </div>
        </div>
      </Modal>
    </div>
  );
}
