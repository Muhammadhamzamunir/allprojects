import React, { useState } from 'react';
import { useCompleteBookingMutation } from '../../../store/api/professional/bookingApi';
import { formatDate, formatTime } from '../../../utils/dateUtils';
import { openClientLocation } from '../../../utils/mapUtils';
import BookingDetailModal from '../../../modules/molecules/bookingDetailModal';
import MarkBookingCompleteModal from './markBookingCompleteModal';

export default function TodayBookingItem({ booking }) {
  const { _id, client, services, subServices, start_time, end_time, date } = booking;
  const [isDetailModalOpen, setIsDetailModalOpen] = useState(false);
  const [isCompleteModalOpen, setIsCompleteModalOpen] = useState(false);
  const [completeBooking, { isLoading: isCompleting }] = useCompleteBookingMutation();

  const handleViewLocation = () => {
    openClientLocation(client);
  };

  const handleOpenDetailModal = () => {
    setIsDetailModalOpen(true);
  };

  const handleDetailComplete = async () => {
    try {
      await completeBooking({ bookingId: _id }).unwrap();
      setIsDetailModalOpen(false);
      setIsCompleteModalOpen(true);
    } catch (error) {
      console.error('Failed to complete booking:', error);
    }
  };
  // const status = booking?.status.split('_')[0];
  // console.log(status);
  const fallbackSrc = `https://ui-avatars.com/api/?name=${encodeURIComponent(client?.name || 'User')}&background=E5EDED&color=0A2E2E`;
  return (
    <div className="bg-white rounded-[10px] sm:rounded-[14px] flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-[16.981px] min-h-[120px] sm:min-h-[140px] md:h-[164px] items-start sm:items-center pl-3 pr-3 sm:pl-4 sm:pr-4 md:pr-[27.17px] py-3 sm:py-4 md:py-[15.526px]">
      <div className="w-12 h-12 sm:w-16 sm:h-16 md:w-[71.807px] md:h-[71.807px] rounded-full bg-[#E5E5E5] shrink-0 flex items-center justify-center">
        {client?.profile?.profilePicture ? (
          <img
            src={client?.profile?.profilePicture}
            alt={client?.name}
            className="w-full h-full rounded-full object-cover"
          />
        ) : (
          <img
            src={fallbackSrc}
            alt={client?.name}
            className="w-full h-full rounded-full object-cover"
          />
        )}
      </div>

      <div className="flex flex-1 items-start sm:items-center justify-between min-w-0 gap-3 sm:gap-4 md:gap-0 w-full sm:w-auto">
        <div className="flex flex-col gap-1.5 sm:gap-2 md:gap-[9.219px] min-w-0 flex-1">
          <div className="relative flex flex-wrap items-center gap-1.5 sm:gap-2">
            {services.concat(subServices)?.map((service, idx) => (
              <span
                key={idx}
                className="bg-[rgba(0,76,76,0.1)] px-2 py-1 sm:px-2.5 sm:py-1.5 md:px-3 rounded-[100px] text-[#004C4C] text-[10px] sm:text-xs md:text-[12px] lg:text-[15px] font-outfit font-normal whitespace-nowrap"
              >
                {service?.title}
              </span>
            ))}
          </div>
          <p className="text-base sm:text-lg md:text-xl lg:text-[24.259px] font-outfit font-normal text-[#1C1C1C] tracking-[0.2426px] leading-[1.208] truncate">
            {client?.name}
          </p>
          <p className="text-xs sm:text-sm md:text-base font-outfit font-normal text-[#898989] tracking-[0.16px] leading-[1.208] wrap-break-word">
          {formatDate(booking.date)} {formatTime(booking.start_time)} -{' '}
          {formatTime(booking.end_time)}
          </p>
        </div>

        <div className="flex flex-row lg:flex-col items-center justify-start sm:justify-end gap-2 sm:gap-3 md:gap-[12px] shrink-0 sm:ml-4">
          <button
            onClick={handleViewLocation}
            className="bg-[#004D4D] cursor-pointer rounded-[6px] sm:rounded-[8px] px-2.5 sm:px-3 py-2 sm:py-2.5 md:py-[13px] text-[10px] sm:text-xs md:text-[12.933px] font-outfit font-normal text-white hover:bg-[#003a3a] transition-colors whitespace-nowrap min-w-[90px] sm:min-w-[110px] md:min-w-[129px]"
          >
            View Location
          </button>
          <button
            onClick={handleOpenDetailModal}
            className="bg-[#2CA860] cursor-pointer rounded-[6px] sm:rounded-[8px] px-2.5 sm:px-3 py-2 sm:py-2.5 md:py-[13px] text-[10px] sm:text-xs md:text-[12.933px] font-outfit font-normal text-white hover:bg-[#259050] transition-colors whitespace-nowrap min-w-[90px] sm:min-w-[110px] md:min-w-[129px]"
          >
            Mark as Complete
          </button>
        </div>
      </div>
      <BookingDetailModal
        open={isDetailModalOpen}
        onClose={() => setIsDetailModalOpen(false)}
        bookingData={booking}
        actionMode="complete"
        onComplete={handleDetailComplete}
        isLoadingComplete={isCompleting}
      />
      <MarkBookingCompleteModal
        isModalOpen={isCompleteModalOpen}
        setIsModalOpen={setIsCompleteModalOpen}
      />
    </div>
  );
}
