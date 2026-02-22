import React, { useState, useEffect } from 'react';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import Textarea from '../../../modules/atoms/textarea';
import Loader from '../../../modules/atoms/loader';

export default function CancelBookingModal({
  isModalOpen,
  setIsModalOpen,
  handleCancelBooking,
  isLoading,
}) {
  const [selectedReason, setSelectedReason] = useState(null);
  const [otherReason, setOtherReason] = useState('');
  const [error, setError] = useState('');

  const CANCEL_REASONS = [
    'I booked with someone else',
    'I found a better price',
    'The time doesn\'t work for me anymore',
    'I no longer need this service',
    'Other',
  ];

  const reset = () => {
    setSelectedReason(null);
    setOtherReason('');
    setError('');
  };

  useEffect(() => {
    if (!isModalOpen) {
      reset();
    }
  }, [isModalOpen]);

  const handleSubmit = () => {
    if (!selectedReason) {
      setError('Please select a reason');
      return;
    }
    if (selectedReason === 'Other' && !otherReason.trim()) {
      setError('Please provide additional details');
      return;
    }
    const reason = selectedReason === 'Other' ? otherReason : selectedReason;
    handleCancelBooking(reason);
  };

  return (
    <Modal
      open={isModalOpen}
      onClose={() => setIsModalOpen(false)}
      title="Reason for Cancel"
      maxWidth="576px"
    >
      <div className="mt-2">
        <div className="space-y-3">
          {CANCEL_REASONS.map((option, index) => (
            <label
              key={index}
              className="flex items-center gap-[6px] text-base text-[#2E2E2E] font-outfit font-normal leading-[1.56em] tracking-[-0.02em] cursor-pointer"
            >
              <input
                type="radio"
                name="cancel-reason"
                value={option}
                checked={selectedReason === option}
                onChange={e => {
                  setSelectedReason(e.target.value);
                  setError('');
                }}
                className="w-[20px] h-[20px] cursor-pointer rounded-[6px] border border-black/20 bg-[#E6EDED] accent-[#004D4D] focus:outline-none focus:ring-0"
                style={{ accentColor: '#004D4D' }}
              />
              <span className="text-[13.079px] tracking-[-0.2616px]">{option}</span>
            </label>
          ))}
        </div>

        {selectedReason === 'Other' && (
          <div className="space-y-2 mt-4">
            <label className="block text-base text-[#001B1B] font-outfit font-normal leading-[1.25em]">
              Provide additional details to help our team review your cancellation.
            </label>
            <Textarea
              placeholder="Type here"
              value={otherReason}
              onChange={e => {
                setOtherReason(e.target.value);
                setError('');
              }}
              rows={3}
              variant="outline"
              className="rounded-[6px]! border-black/20! bg-[#E6EDED]! px-4! py-[14px]! text-base! text-[#808080]! font-outfit! font-normal! leading-[1.25em]!"
            />
          </div>
        )}

        {error && <p className="text-sm text-red-500 mt-2">{error}</p>}

        <div className="flex justify-end mt-6">
          <Button
            variant="tertiary"
            size="sm"
            onClick={handleSubmit}
            disabled={isLoading}
            className="w-full rounded-[14px] py-5 px-6 bg-[#004D4D] text-white font-outfit font-medium text-base leading-[1.26em] hover:bg-[#003D3D] disabled:opacity-50"
          >
            {isLoading ? <Loader size={18} color="#ffffff" /> : 'Cancel Booking'}
          </Button>
        </div>
      </div>
    </Modal>
  );
}

