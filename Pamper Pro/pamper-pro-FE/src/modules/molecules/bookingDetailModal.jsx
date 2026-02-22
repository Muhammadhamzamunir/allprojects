import React from 'react';
import Modal from '../atoms/modal';
import Button from '../atoms/button';
import LocationMap from '../../components/admin/professionalDetail/locationMap';
import Loader from '../atoms/loader';
import { formatDate, formatTime } from '../../utils/dateUtils';
import { formatPrice } from '../../utils/currencyUtils';
import { openClientLocation } from '../../utils/mapUtils';

export default function BookingDetailModal({
  open,
  onClose,
  bookingData,
  onActionClick,
  actionMode = 'complete', // 'review' | 'complete'
  onAccept,
  onCancel,
  onComplete,
  isLoadingAccept = false,
  isLoadingCancel = false,
  isLoadingComplete = false,
}) {
  const handleActionClick = action => {
    if (onActionClick) {
      onActionClick(action, bookingData);
    }
  };

  const handleViewLocation = () => {
    if (bookingData?.bookingLocation) {
      openClientLocation(bookingData);
    }
    handleActionClick('viewLocation');
  };

  const handleAccept = () => {
    if (onAccept) {
      onAccept(bookingData);
    }
    handleActionClick('accept');
  };

  const handleCancel = () => {
    if (onCancel) {
      onCancel(bookingData);
    }
    handleActionClick('cancel');
  };

  const handleComplete = () => {
    if (onComplete) {
      onComplete(bookingData);
    }
    handleActionClick('markCompleted');
  };

  const fallbackSrc = `https://ui-avatars.com/api/?name=${encodeURIComponent(bookingData?.client?.name || 'User')}&background=E5EDED&color=0A2E2E`;
  return (
    <Modal open={open} title="Client Details" onClose={onClose} maxWidth="580px" className="px-4! sm:px-6!">
      <div className="bg-white relative rounded-[20px] sm:rounded-[28px] font-outfit">
        <div className="">
          {/* Client Info */}
          <div className="flex gap-3 sm:gap-4 md:gap-[15px] items-center mb-4 sm:mb-6 md:mb-8">
            <div className="w-16 h-16 sm:w-20 sm:h-20 md:w-[86px] md:h-[86px] rounded-[10px] sm:rounded-[14px] overflow-hidden shrink-0">
              {bookingData?.client?.profile?.profilePicture ? (
                <img
                  src={bookingData?.client?.profile?.profilePicture || fallbackSrc}
                  alt={bookingData?.client?.name}
                  className="w-full h-full object-cover"
                />
              ) : (
                <div className="w-full h-full bg-[#D9D9D9]" />
              )}
            </div>
            <div className="flex flex-col min-w-0 flex-1">
              <p className="text-lg sm:text-xl md:text-[24px] font-normal text-black font-outfit truncate">
                {bookingData?.client?.name}
              </p>
              <p className="text-xs sm:text-sm md:text-[12.8px] font-normal text-[#ADADAD] font-outfit wrap-break-word">
                {bookingData?.bookingLocation?.address}
              </p>
            </div>
          </div>

          {/* Contact Info */}
          <div className="flex flex-col gap-3 sm:gap-4 md:gap-5 mb-4 sm:mb-6 md:mb-8">
            <p className="text-sm sm:text-base font-bold text-[#1C1C1C] font-outfit tracking-[-0.48px]">
              Contact Info
            </p>
            <div className="flex flex-col sm:flex-row gap-2 sm:gap-4 md:gap-[21px] items-start sm:items-center text-sm sm:text-base md:text-[16px] font-medium text-[#222222] font-outfit">
              <p className="wrap-break-word">
                Email:<span className="text-[#888888]">{` ${bookingData?.client?.email}`}</span>
              </p>
              <p className="wrap-break-word">
                Phone:<span className="text-[#888888]">{` ${bookingData?.client?.phone}`}</span>
              </p>
            </div>
          </div>

          {/* Date and Time */}
          <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-5 mb-4 sm:mb-6 md:mb-8">
            <div className="flex flex-col gap-2 sm:gap-2.5 md:gap-[11px] flex-1">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#222222] font-outfit leading-[19.5px]">
                Date
              </p>
              <div className="bg-white border-[0.5px] border-black/20 rounded-[6px] px-4 sm:px-6 md:px-[38px] py-3 sm:py-4 md:py-[17px] flex items-center justify-center">
                <p className="text-sm sm:text-base md:text-[16px] font-medium text-[#1C1C1C] font-outfit tracking-[-1.12px]">
                  {formatDate(bookingData?.date)}
                </p>
              </div>
            </div>
            <div className="flex flex-col gap-2 sm:gap-2.5 md:gap-[11px] flex-1">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#222222] font-outfit leading-[19.5px]">
                Time
              </p>
              <div className="bg-white border-[0.5px] border-black/20 rounded-[6px] px-4 sm:px-6 md:px-[38px] py-3 sm:py-4 md:py-[17px] flex items-center justify-center">
                <p className="text-sm sm:text-base md:text-[16px] font-medium text-[#1C1C1C] font-outfit tracking-[-1.12px] wrap-break-word">
                  {formatTime(bookingData?.start_time)} - {formatTime(bookingData?.end_time)}
                </p>
              </div>
            </div>
          </div>

          {/* Services Booked */}
          <div className="mb-4 sm:mb-5 md:mb-6">
            <p className="text-sm sm:text-base md:text-[16px] font-bold text-[#1C1C1C] font-outfit tracking-[-0.48px] mb-3 sm:mb-4">
              Services Booked
            </p>
            <div className="flex flex-col gap-2 sm:gap-3">
              {bookingData?.services?.length > 0 || bookingData?.subServices?.length > 0 ? (
                bookingData?.services.concat(bookingData?.subServices)?.map((service, index) => (
                  <div
                    key={index}
                    className="bg-[#E6EDED] rounded-[20px] sm:rounded-[30px] min-h-[45px] sm:h-[53px] px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 md:py-[10px] flex items-center justify-between gap-2 sm:gap-3"
                  >
                    <div className="flex flex-col sm:flex-row gap-0.5 sm:gap-1 items-start min-w-0 flex-1">
                      <p className="text-xs sm:text-sm md:text-[15px] font-medium text-[#4A4A4A] font-outfit tracking-[0.15px] wrap-break-word">
                        {service?.title}
                      </p>
                      {service.duration && (
                        <p className="text-[10px] sm:text-xs md:text-[14px] font-normal text-[grey] font-outfit leading-[20px] whitespace-nowrap">
                          ({service?.duration} minutes)
                        </p>
                      )}
                    </div>
                    <div className="flex gap-3 sm:gap-4 md:gap-5 items-center shrink-0">
                      <p className="text-sm sm:text-base md:text-[16px] font-semibold text-[#004D4D] font-outfit tracking-[-0.48px] whitespace-nowrap">
                        {formatPrice(service?.price, service?.currency)}
                      </p>
                    </div>
                  </div>
                ))
              ) : (
                <div className="text-center text-[#1C1C1C] font-medium text-sm sm:text-base bg-[#E6EDED] rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-6 sm:py-8 md:py-10">
                  No services booked
                </div>
              )}
            </div>
          </div>
          {/* Location Map */}
          {bookingData?.bookingLocation?.coordinates && (
            <>
              <div className="mb-4 sm:mb-5 md:mb-6 relative">
                <div className="h-[180px] sm:h-[220px] md:h-[244px] rounded-[10px] sm:rounded-[14px] overflow-hidden">
                  <LocationMap
                    location={bookingData.bookingLocation}
                    professionalName={bookingData?.client?.name || 'Client'}
                    height="244px"
                  />
                </div>
                <div className="absolute w-full p-2 sm:p-3 bottom-0 right-0 z-99999">
                  <Button
                    variant="tertiary"
                    size="md"
                    onClick={handleViewLocation}
                    className="w-full! text-xs sm:text-sm md:text-base"
                  >
                    View Location
                  </Button>
                </div>
              </div>
            </>
          )}

          {/* Platform Fee Deduction */}
          <div className="mb-4 sm:mb-5 md:mb-6">
            <p className="text-sm sm:text-base md:text-[16px] font-bold text-[#1C1C1C] font-outfit tracking-[-0.48px] mb-3 sm:mb-4">
              Platform Fee Deduction Per Service
            </p>
            <div className="flex flex-col gap-2 sm:gap-3">
              {bookingData?.services?.length > 0 || bookingData?.subServices?.length > 0 ? (
                bookingData?.services.concat(bookingData?.subServices)?.map((service, index) => (
                  <div
                    key={index}
                    className="bg-[#E6EDED] rounded-[20px] sm:rounded-[30px] min-h-[45px] sm:h-[53px] px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 md:py-[10px] flex items-center justify-between gap-2 sm:gap-3"
                  >
                    <p className="text-xs sm:text-sm md:text-[15px] font-medium text-[#4A4A4A] font-outfit tracking-[0.15px] wrap-break-word flex-1 min-w-0">
                      {service?.title}
                    </p>
                    <div className="flex gap-3 sm:gap-4 md:gap-5 items-center shrink-0">
                      <p className="text-sm sm:text-base md:text-[16px] font-semibold text-[#004D4D] font-outfit tracking-[-0.48px] whitespace-nowrap">
                        {formatPrice(service?.platformFee, service?.currency)}
                      </p>
                    </div>
                  </div>
                ))
              ) : (
                <div className="text-center text-[#1C1C1C] font-medium text-sm sm:text-base bg-[#E6EDED] rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 py-6 sm:py-8 md:py-10">
                  No services booked
                </div>
              )}
            </div>
          </div>

          {/* Action Button */}
          <div className="flex items-center justify-center mt-4 sm:mt-6 md:mt-8 mb-2 sm:mb-3 md:mb-4 pt-3 sm:pt-4 border-t border-gray-200">
            {actionMode === 'review' ? (
              <div className="flex flex-col sm:flex-row w-full gap-2 sm:gap-3">
                <Button
                  variant="outline"
                  size="xxl"
                  onClick={handleCancel}
                  disabled={isLoadingCancel || isLoadingAccept}
                  className="w-full border-[#DA4444]! mt-8 hover:bg-[#c03a3a]/20! text-[#DA4444]! disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base"
                >
                  {isLoadingCancel ? <Loader size={20} color="#DA4444" /> : 'Cancel'}
                </Button>
                <Button
                  variant="tertiary"
                  size="xxl"
                  onClick={handleAccept}
                  disabled={isLoadingAccept || isLoadingCancel}
                  className="w-full bg-[#2CA860]! hover:bg-[#228A4F]! text-white disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base"
                >
                  {isLoadingAccept ? <Loader size={20} color="#ffffff" /> : 'Accept Booking'}
                </Button>
              </div>
            ) : (
              <Button
                variant="tertiary"
                size="md"
                onClick={handleComplete}
                disabled={isLoadingComplete}
                className="w-full bg-[#2CA860]! hover:bg-[#228A4F]! text-white disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base"
              >
                {isLoadingComplete ? <Loader size={20} color="#ffffff" /> : 'Mark as Completed'}
              </Button>
            )}
          </div>
        </div>
      </div>
    </Modal>
  );
}
