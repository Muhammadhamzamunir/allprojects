import Modal from '../../../modules/atoms/modal';
import { useState } from 'react';
import Button from '../../../modules/atoms/button';
export default function CanalBookingConfirmed({ isModalOpen, setIsModalOpen }) {
  const [actionType, setActionType] = useState('deactivate');
  const handleSuccessAction = () => {
    setIsModalOpen(false);
  };
  const handleCancel = () => {
    setIsModalOpen(false);
  };
  return (
    <Modal
      open={isModalOpen}
      onClose={handleCancel}
      maxWidth="515px"
      hideDefaultHeader={true}
      className="p-0"
    >
      <div className="bg-white rounded-[20px] p-8">
        <div className="flex flex-col items-center">
          <div className="w-[98px] h-[98px] mb-6 flex items-center justify-center">
            <div className="w-full h-full rounded-full bg-[#004D4D] flex items-center justify-center">
              <svg
                width="48"
                height="48"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="white" />
              </svg>
            </div>
          </div>

          <h2 className="text-[22px] font-medium text-[#1C1C1C] font-outfit tracking-[-0.66px] text-center mb-2">
            Booking Canceled
          </h2>
          <p className="text-[14px] font-normal text-[#595959] font-outfit leading-[22px] tracking-[-0.42px] text-center mb-8">
            Thank you and the amount will be refunded to the customer from your bank or admin etc.
            And also add small cancellation fee will be deducted from your next order
          </p>

          <Button variant="tertiary" size="md" onClick={handleSuccessAction} className="w-full">
            Go Back
          </Button>
        </div>
      </div>
    </Modal>
  );
}
