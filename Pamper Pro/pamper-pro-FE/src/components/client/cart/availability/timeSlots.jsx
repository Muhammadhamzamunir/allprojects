import React from 'react';
import Loader from '../../../../modules/atoms/loader';

const formatTimeDisplay = time => {
  const [hour, minute] = time.split(':').map(Number);
  const period = hour >= 12 ? 'PM' : 'AM';
  const displayHour = hour === 0 ? 12 : hour > 12 ? hour - 12 : hour;
  return `${displayHour} ${period}`;
};

export default function TimeSlots({
  timeSlots,
  selectedTimeSlot,
  selectedDate,
  formattedDate,
  isLoading,
  professionalImage,
  onTimeSlotClick,
  isEditingBooking = false,
  bookingTimeSlot = null,
}) {
  if (isLoading) {
    return (
      <div className="w-full py-6 sm:py-8 md:py-10 text-center">
        <div className="flex flex-col items-center gap-3 sm:gap-4">
          <Loader size={40} color="#004D4C" />
        </div>
      </div>
    );
  }

  if (timeSlots.length === 0) {
    return (
      <div className="w-full py-6 sm:py-8 md:py-10 text-center flex mt-8 sm:mt-12 md:mt-16 items-center flex-col justify-center border border-[#E4E4E4] rounded-[10px] sm:rounded-[14px] p-3 sm:p-4 md:p-[15px] max-w-[800px] mx-auto">
        <div className="flex items-center justify-center gap-2 mb-3 sm:mb-4">
          <img
            src={professionalImage}
            alt="Professional"
            className="w-16 h-16 sm:w-20 sm:h-20 md:w-[85px] md:h-[85px] rounded-full object-cover"
          />
        </div>
        <p className="text-[#1C1C1C] font-outfit font-medium text-base sm:text-lg md:text-xl px-2">
          Member is fully booked on this date.
        </p>
        <p className="text-[#949494] font-outfit font-medium text-sm sm:text-base px-2">Please select another date.</p>
      </div>
    );
  }

  return (
    <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-1 gap-2 sm:gap-3 md:gap-[15px]">
      {timeSlots.map((slot, index) => {
        const isSelected =
          selectedTimeSlot?.time === slot.time && selectedDate && formattedDate;
        
        // Allow selecting booked slot if editing and it matches the booking's time slot
        const datesMatch = (date1, date2) => {
          if (!date1 || !date2) return false;
          const d1 = typeof date1 === 'string' ? new Date(date1) : date1;
          const d2 = typeof date2 === 'string' ? new Date(date2) : date2;
          return d1.toDateString() === d2.toDateString();
        };
        
        const isBookingTimeSlot = isEditingBooking && 
          bookingTimeSlot?.time === slot.time &&
          datesMatch(bookingTimeSlot?.date, formattedDate);
        const isSelectable = !slot.isBooked || isBookingTimeSlot;

        return (
          <button
            key={index}
            type="button"
            disabled={!isSelectable}
            onClick={() => onTimeSlotClick(slot)}
            className={`w-full h-14 sm:h-16 md:h-[90px] flex items-center group justify-center sm:justify-start gap-2 sm:gap-[10px] py-2 sm:py-[9px] px-3 sm:px-4 md:px-[17px] border rounded-[10px] sm:rounded-[14px] transition-all ${
              !isSelectable
                ? 'opacity-30 cursor-not-allowed border-[#E4E4E4]'
                : isSelected
                  ? 'border-[#004D4D] bg-[#004D4D] cursor-pointer'
                  : 'border-[#E4E4E4] hover:bg-[#004D4D] hover:border-[#004D4D] hover:text-white! cursor-pointer'
            }`}
          >
            <span
              className={`text-base sm:text-lg md:text-[22px] font-outfit font-medium leading-[1.26] tracking-[-0.03em] uppercase ${
                !isSelectable
                  ? 'text-[#777777]'
                  : isSelected
                    ? 'text-[#FAFAFA]'
                    : 'text-[#777777] group-hover:text-white!'
              }`}
            >
              {formatTimeDisplay(slot.time)}
            </span>
          </button>
        );
      })}
    </div>
  );
}

