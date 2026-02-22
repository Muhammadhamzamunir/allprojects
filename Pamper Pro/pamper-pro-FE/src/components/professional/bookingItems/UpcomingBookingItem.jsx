import React, { useState } from 'react';
import Check from '../../../components/svgIcons/check';
import Close from '../../../components/svgIcons/close';
import CancelConfirmationModal from './cancelConfirmationModal';
import CanalBookingConfirmed from './canalBookingConfirmed';
import MarkBookingCompleteModal from './markBookingCompleteModal';
import BookingDetailModal from '../../../modules/molecules/bookingDetailModal';
import { formatDate, formatTime } from '../../../utils/dateUtils';
import {
  useCancelBookingMutation,
  useAcceptBookingMutation,
} from '../../../store/api/professional/bookingApi';

export default function UpcomingBookingItem({ booking, onAccept, onCancel }) {
  const { _id: id, name, date, time, tags = [], avatar, status: initialStatus } = booking;
  const [status, setStatus] = useState(initialStatus || booking?.status || null);
  const [isCancelConfirmationModalOpen, setIsCancelConfirmationModalOpen] = useState(false);
  const [isCanalBookingConfirmedModalOpen, setIsCanalBookingConfirmedModalOpen] = useState(false);
  const [isDetailModalOpen, setIsDetailModalOpen] = useState(false);
  const [detailMode, setDetailMode] = useState('review'); // 'review' | 'complete'
  const [isCompleteModalOpen, setIsCompleteModalOpen] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [cancelBooking, { isLoading: isCanceling }] = useCancelBookingMutation();
  const [acceptBooking, { isLoading: isAccepting }] = useAcceptBookingMutation();

  // Update status when booking prop changes
  React.useEffect(() => {
    const currentStatus = booking?.status || initialStatus;
    if (currentStatus && currentStatus !== status) {
      setStatus(currentStatus);
    }
  }, [booking?.status, initialStatus]);

  const handleCancelAndRefund = async reason => {
    cancelBooking({ bookingId: id, reason })
      .unwrap()
      .then(() => {
        setIsCancelConfirmationModalOpen(false);
        setIsCanalBookingConfirmedModalOpen(true);
      })
      .catch(error => {
        console.error('Failed to cancel booking:', error);
      });
  };

  const openDetailModal = () => {
    if (status === 'accepted') {
      setDetailMode('complete');
    } else {
      setDetailMode('review');
    }
    setIsDetailModalOpen(true);
  };

  const handleDetailAccept = async () => {
    if (!id) {
      console.error('Booking ID not found');
      return;
    }
    acceptBooking({ bookingId: id })
      .unwrap()
      .then(() => {
        setIsDetailModalOpen(false);
        setIsCompleteModalOpen(true);
      })
      .catch(error => {
        console.error('Failed to accept booking:', error);
      });
  };

  const handleDetailCancel = () => {
    setIsDetailModalOpen(false);
    setIsCancelConfirmationModalOpen(true);
  };

  const handleDetailComplete = () => {
    setStatus('completed');
    setIsDetailModalOpen(false);
    setIsCompleteModalOpen(true);
  };
  const fallbackSrc = `https://ui-avatars.com/api/?name=${encodeURIComponent(booking?.client?.name || 'User')}&background=E5EDED&color=0A2E2E`;

  return (
    <div className="bg-white rounded-[10px] sm:rounded-[14px] flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-[16.981px] min-h-[120px] sm:min-h-[140px] md:h-[164px] items-start sm:items-center pl-3 pr-3 sm:pl-4 sm:pr-4 md:pr-[27.17px] py-3 sm:py-4 md:py-[15.526px]">
      <div className="w-12 h-12 sm:w-16 sm:h-16 md:w-[71.807px] md:h-[71.807px] rounded-full bg-[#E5E5E5] shrink-0 flex items-center justify-center">
        {booking?.client?.profile?.profilePicture ? (
          <img
            src={booking?.client?.profile?.profilePicture}
            alt={name}
            className="w-full h-full rounded-full object-cover"
          />
        ) : (
          <img
            src={fallbackSrc}
            alt={booking?.client?.name}
            className="w-full h-full rounded-full object-cover"
          />
        )}
      </div>
      <div className="flex flex-1 items-start sm:items-center justify-between min-w-0 gap-3 sm:gap-4 md:gap-0 w-full sm:w-auto">
        <div className="flex flex-col gap-1.5 sm:gap-2 md:gap-[9.219px] min-w-0 flex-1">
          <div className="relative flex flex-wrap items-center gap-1.5 sm:gap-2">
            {booking?.services.concat(booking?.subServices)?.map((service, idx) => (
              <span
                key={idx}
                className="bg-[rgba(0,76,76,0.1)] px-2 py-1 sm:px-2.5 sm:py-1.5 md:px-3 rounded-[100px] text-[#004C4C] text-[10px] sm:text-xs md:text-[12px] lg:text-[15px] font-outfit font-normal whitespace-nowrap"
              >
                {service?.title}
              </span>
            ))}
          </div>
          <p className="text-base sm:text-lg md:text-xl lg:text-[24.259px] font-outfit font-normal text-[#1C1C1C] tracking-[0.2426px] leading-[1.208] truncate">
            {booking?.client?.name}
          </p>
          <p className="text-xs sm:text-sm md:text-base font-outfit font-normal text-[#898989] tracking-[0.16px] leading-[1.208] wrap-break-word">
            {formatDate(booking.date)} {formatTime(booking.start_time)} -{' '}
            {formatTime(booking.end_time)}
          </p>
        </div>

        <div className="flex items-center sm:justify-end justify-start gap-1.5 sm:gap-2 shrink-0 sm:ml-4">
          {status === 'accepted' ? (
            <div className="bg-[#2CA860] rounded-[6px] sm:rounded-[7px] px-2 sm:px-3 md:px-4 py-2 sm:py-3 md:py-4 h-[50px] sm:h-[60px] md:h-[68px] flex items-center justify-center min-w-[90px] sm:min-w-[110px] md:min-w-[127px]">
              <span className="text-xs sm:text-sm md:text-[16px] font-outfit font-normal text-[#FAFAFA]">Accepted</span>
            </div>
          ) : status === 'declined' ? (
            <div className="bg-[#DA4444] rounded-[6px] sm:rounded-[7px] px-2 sm:px-3 md:px-4 py-2 sm:py-3 md:py-4 h-[50px] sm:h-[60px] md:h-[68px] flex items-center justify-center min-w-[90px] sm:min-w-[110px] md:min-w-[127px]">
              <span className="text-xs sm:text-sm md:text-[16px] font-outfit font-normal text-[#FAFAFA]">Declined</span>
            </div>
          ) : (
            <>
              <button
                onClick={() => setIsCancelConfirmationModalOpen(true)}
                disabled={isLoading}
                className="w-12 h-12 sm:w-14 sm:h-14 md:w-[68px] md:h-[68px] cursor-pointer rounded-full bg-[#DA4444] flex items-center justify-center hover:bg-[#c03a3a] transition-colors disabled:opacity-50 disabled:cursor-not-allowed shrink-0"
                aria-label="Decline booking"
              >
                <Close className="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" />
              </button>
              <button
                onClick={openDetailModal}
                disabled={isLoading}
                className="w-12 h-12 sm:w-14 sm:h-14 md:w-[68px] md:h-[68px] cursor-pointer rounded-full bg-[#2CA860] flex items-center justify-center hover:bg-[#259050] transition-colors disabled:opacity-50 disabled:cursor-not-allowed shrink-0"
                aria-label="Accept booking"
              >
                <Check className="w-4 h-4 sm:w-5 sm:h-5 md:w-[22px] md:h-[17px]" />
              </button>
            </>
          )}
        </div>
      </div>
      <CancelConfirmationModal
        isModalOpen={isCancelConfirmationModalOpen}
        setIsModalOpen={setIsCancelConfirmationModalOpen}
        handleCancelAndRefund={handleCancelAndRefund}
        isLoading={isCanceling}
      />
      <CanalBookingConfirmed
        isModalOpen={isCanalBookingConfirmedModalOpen}
        setIsModalOpen={setIsCanalBookingConfirmedModalOpen}
      />
      {/* <MarkBookingCompleteModal
        isModalOpen={isCompleteModalOpen}
        setIsModalOpen={setIsCompleteModalOpen}
      /> */}
      <BookingDetailModal
        open={isDetailModalOpen}
        onClose={() => setIsDetailModalOpen(false)}
        bookingData={booking}
        actionMode={detailMode}
        onAccept={handleDetailAccept}
        onCancel={handleDetailCancel}
        onComplete={handleDetailComplete}
        isLoadingAccept={isAccepting}
        isLoadingCancel={isCanceling}
        isLoadingComplete={false}
      />
    </div>
  );
}
