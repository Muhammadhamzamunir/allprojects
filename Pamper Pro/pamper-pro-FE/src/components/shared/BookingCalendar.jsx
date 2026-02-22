import React, { useMemo, useCallback } from 'react';
import { Calender as CalendarIcon } from '../svgIcons/calender';
import ChevronLeft from '../svgIcons/chevronLeft';
import ChevronRight from '../svgIcons/chevronRight';
import { formatTime } from '../../utils/dateUtils';
import { formatPrice } from '../../utils/currencyUtils';

/**
 * Reusable Booking Calendar Component
 * 
 * @param {Object} props
 * @param {Array} props.dates - Array of date objects/strings to display as columns
 * @param {Array} props.bookings - Array of booking objects with date, start_time, end_time
 * @param {Function} props.onDateChange - Callback when prev/next is clicked, receives { startDate, endDate }
 * @param {Function} props.onBookingClick - Optional callback when a booking is clicked
 * @param {number} props.totalBookings - Total bookings count to display
 * @param {string} props.startTime - Start time for time slots (default: "00:00")
 * @param {string} props.endTime - End time for time slots (default: "23:59")
 * @param {number} props.timeSlotInterval - Interval in minutes (default: 60)
 * @param {Function} props.renderBookingCard - Custom function to render booking card
 * @param {string} props.currentDateDisplay - Current date string to display (e.g., "Thu, 11 Sep 2025")
 * @param {Function} props.onTodayClick - Callback when "Today" button is clicked
 */
export default function BookingCalendar({
  dates = [],
  bookings = [],
  onDateChange,
  onBookingClick,
  totalBookings = 0,
  startTime = '00:00',
  endTime = '23:59',
  timeSlotInterval = 60,
  renderBookingCard,
  currentDateDisplay,
  onTodayClick,
}) {
  // Generate time slots based on start/end time and interval
  const timeSlots = useMemo(() => {
    const slots = [];
    const [startHour, startMin] = startTime.split(':').map(Number);
    const [endHour, endMin] = endTime.split(':').map(Number);
    
    let currentHour = startHour;
    let currentMin = startMin;
    
    while (
      currentHour < endHour ||
      (currentHour === endHour && currentMin <= endMin)
    ) {
      const timeString = `${String(currentHour).padStart(2, '0')}:${String(currentMin).padStart(2, '0')}`;
      slots.push(timeString);
      
      currentMin += timeSlotInterval;
      while (currentMin >= 60) {
        currentMin -= 60;
        currentHour += 1;
      }
    }
    
    return slots;
  }, [startTime, endTime, timeSlotInterval]);

  // Format time for display (e.g., "9:00 am")
  const formatTimeDisplay = useCallback((timeString) => {
    if (!timeString) return '';
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours, 10);
    const ampm = hour >= 12 ? 'pm' : 'am';
    const displayHour = hour % 12 || 12;
    return `${displayHour}.${minutes || '00'} ${ampm}`;
  }, []);

  // Get bookings for a specific date and time slot
  const getBookingsForSlot = useCallback((date, timeSlot, timeSlotIndex) => {
    if (!bookings || bookings.length === 0) return [];
    
    // Normalize date string (YYYY-MM-DD)
    const dateStr = typeof date === 'string' 
      ? date.split('T')[0] 
      : date.toISOString().split('T')[0];
    
    // Get slot time in minutes
    const [slotHour, slotMin] = timeSlot.split(':').map(Number);
    const slotStartMinutes = slotHour * 60 + (slotMin || 0);
    
    // Calculate next slot time (for range checking)
    const slotEndMinutes = slotStartMinutes + timeSlotInterval;
    
    return bookings.filter(booking => {
      // Extract date from booking.date (ISO string like "2026-01-03T19:00:00.000Z")
      const bookingDate = booking.date;
      const bookingStartTime = booking.start_time || booking.startTime;
      
      if (!bookingDate || !bookingStartTime) return false;
      
      // Extract date part from ISO string
      let bookingDateStr = '';
      if (typeof bookingDate === 'string') {
        // Handle ISO format: "2026-01-03T19:00:00.000Z" -> "2026-01-03"
        bookingDateStr = bookingDate.split('T')[0];
      } else if (bookingDate instanceof Date) {
        bookingDateStr = bookingDate.toISOString().split('T')[0];
      } else {
        return false;
      }
      
      // Check if booking is on this date
      if (dateStr !== bookingDateStr) return false;
      
      // Extract time from booking.start_time (format: "10:30" or "HH:MM")
      // booking.start_time is already in "HH:MM" format, not ISO
      const [startHour, startMin] = bookingStartTime.split(':').map(Number);
      
      if (isNaN(startHour) || isNaN(startMin)) return false;
      
      const bookingStartMinutes = startHour * 60 + startMin;
      
      // Show booking in the slot where it starts (booking starts within this slot's time range)
      // Only show in the first slot it appears in to avoid duplicates
      return bookingStartMinutes >= slotStartMinutes && bookingStartMinutes < slotEndMinutes;
    });
  }, [bookings, timeSlotInterval]);

  // Calculate booking height based on duration
  const getBookingHeight = useCallback((booking, baseHeight = 79) => {
    const startTime = booking.start_time || booking.startTime;
    const endTime = booking.end_time || booking.endTime;
    
    if (!startTime || !endTime) return baseHeight; // Default height (1 hour)
    
    // booking.start_time and booking.end_time are in "HH:MM" format
    const [startHour, startMin] = startTime.split(':').map(Number);
    const [endHour, endMin] = endTime.split(':').map(Number);
    
    if (isNaN(startHour) || isNaN(endHour)) return baseHeight;
    
    const startMinutes = startHour * 60 + (startMin || 0);
    const endMinutes = endHour * 60 + (endMin || 0);
    const durationMinutes = endMinutes - startMinutes;
    
    // Calculate proportional height based on base height
    const height = Math.max(baseHeight, Math.ceil((durationMinutes / 60) * baseHeight));
    return height;
  }, []);

  // Format date for column header
  const formatDateHeader = useCallback((date) => {
    if (!date) return { day: '', month: '' };
    
    const dateObj = typeof date === 'string' ? new Date(date) : date;
    const day = dateObj.getDate();
    const month = dateObj.toLocaleDateString('en-US', { month: 'short' });
    
    return { day, month };
  }, []);

  // Check if date is today
  const isToday = useCallback((date) => {
    if (!date) return false;
    const dateObj = typeof date === 'string' ? new Date(date) : date;
    const today = new Date();
    return (
      dateObj.getDate() === today.getDate() &&
      dateObj.getMonth() === today.getMonth() &&
      dateObj.getFullYear() === today.getFullYear()
    );
  }, []);

  // Default booking card renderer
  const defaultRenderBookingCard = useCallback((booking) => {
    const status = booking.status || 'booked';
    const isCancelled = status.includes('cancel') || status === 'cancelled';
    const bgColor = isCancelled ? '#fff8f8' : '#eefff1';
    const statusColor = isCancelled ? '#df0000' : '#00bc00';
    const statusText = isCancelled ? 'Canceled' : 'Booked';
    
    const name = booking?.professional?.name || booking?.client?.name || 'Unknown';
    const price = booking?.totalAmount || booking?.price || 0;
    const services = booking?.services || [];
    const currency = booking?.currency || 'NGN';
    const avatar = booking?.professional?.profile?.profilePicture || 
                   booking?.client?.profile?.profilePicture || 
                   '/dummyUser.png';

    return (
      <div
        className="border border-[#ebebeb] border-solid rounded-[4px] p-2 sm:p-2.5 md:p-[12px] flex flex-col justify-between cursor-pointer hover:shadow-md transition-shadow"
        style={{ backgroundColor: bgColor }}
        onClick={() => onBookingClick?.(booking)}
      >
        <div className="flex items-start justify-between w-full mb-1 sm:mb-1.5 md:mb-2 gap-1 sm:gap-2">
          <div className="flex gap-1 sm:gap-1.5 md:gap-[4px] items-start min-w-0 flex-1">
            <div className="bg-[#dfeded] flex items-center p-1 sm:p-1.5 md:p-[8.923px] rounded-[10px] sm:rounded-[12px] md:rounded-[14.5px] shrink-0 w-6 h-6 sm:w-7 sm:h-7 md:w-[29px] md:h-[29px]">
              <img
                src={avatar}
                alt={name}
                className="w-full h-full rounded-full object-cover"
                onError={(e) => {
                  e.target.src = '/dummyUser.png';
                }}
              />
            </div>
            <div className="flex flex-col gap-0.5 sm:gap-1 md:gap-[4px] items-start min-w-0 flex-1">
              <p className="font-inter font-medium text-black text-xs sm:text-sm md:text-[14px] truncate w-full">
                {name}
              </p>
              <p className="font-outfit font-bold text-[#1c1c1c] text-xs sm:text-sm md:text-[14px]">
               {formatPrice(price, currency)}
              </p>
            </div>
          </div>
          <div className="bg-[#00bc00] flex items-center justify-center px-1.5 sm:px-2 md:px-[10.087px] py-0.5 sm:py-1 md:py-[3.152px] rounded-[50px] sm:rounded-[55px] md:rounded-[63.043px] shrink-0" style={{ backgroundColor: statusColor }}>
            <p className="capitalize font-outfit font-medium text-[#fafafa] text-[6px] sm:text-[6.5px] md:text-[6.935px] text-center whitespace-nowrap">
              {statusText}
            </p>
          </div>
        </div>
        {/* <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[5px] items-start w-full">
          <p className="font-inter font-medium text-[#565c69] text-[10px] sm:text-[11px] md:text-[12px]">
            Services Booked:
          </p>
          <div className="flex gap-1 sm:gap-2 md:gap-[10px] min-h-[20px] sm:min-h-[24px] md:min-h-[26px] items-start flex-wrap">
            {services.slice(0, 2).map((service, index) => (
              <div
                key={index}
                className="bg-[#004d4d] flex items-center justify-center px-2 sm:px-3 md:px-[16px] py-0.5 sm:py-1 md:py-[5px] rounded-[100px] shrink-0"
              >
                <p className="capitalize font-outfit font-medium text-[#fafafa] text-[9px] sm:text-[10px] md:text-[11px] text-center whitespace-nowrap">
                  {service?.name || service?.serviceName || service?.title || service || 'Service'}
                </p>
              </div>
            ))}
            {services.length > 2 && (
              <div className="bg-[#004d4d] flex items-center justify-center px-2 sm:px-3 md:px-[16px] py-0.5 sm:py-1 md:py-[5px] rounded-[100px] shrink-0">
                <p className="capitalize font-outfit font-medium text-[#fafafa] text-[9px] sm:text-[10px] md:text-[11px] text-center">
                  +{services.length - 2}
                </p>
              </div>
            )}
          </div>
        </div> */}
      </div>
    );
  }, [onBookingClick]);

  const handlePrevClick = useCallback(() => {
    if (!dates || dates.length === 0 || !onDateChange) return;
    const firstDate = typeof dates[0] === 'string' ? new Date(dates[0]) : dates[0];
    const lastDate = typeof dates[dates.length - 1] === 'string' 
      ? new Date(dates[dates.length - 1]) 
      : dates[dates.length - 1];
    
    // Go back by one week (7 days)
    const newStartDate = new Date(firstDate);
    newStartDate.setDate(newStartDate.getDate() - 7);
    const newEndDate = new Date(lastDate);
    newEndDate.setDate(newEndDate.getDate() - 7);
    
    onDateChange({ startDate: newStartDate, endDate: newEndDate });
  }, [dates, onDateChange]);

  const handleNextClick = useCallback(() => {
    if (!dates || dates.length === 0 || !onDateChange) return;
    const firstDate = typeof dates[0] === 'string' ? new Date(dates[0]) : dates[0];
    const lastDate = typeof dates[dates.length - 1] === 'string' 
      ? new Date(dates[dates.length - 1]) 
      : dates[dates.length - 1];
    
    // Go forward by one week (7 days)
    const newStartDate = new Date(firstDate);
    newStartDate.setDate(newStartDate.getDate() + 7);
    const newEndDate = new Date(lastDate);
    newEndDate.setDate(newEndDate.getDate() + 7);
    
    onDateChange({ startDate: newStartDate, endDate: newEndDate });
  }, [dates, onDateChange]);

  return (
    <div className="w-full max-w-full flex flex-col overflow-hidden">
      {/* Header */}
      <div className="border-b border-[#ebebeb] flex flex-col sm:flex-row items-start sm:items-center justify-between px-3 sm:px-4 md:px-[13px] py-2 sm:py-3 md:py-[12px] w-full shrink-0 min-w-0 gap-3 sm:gap-2">
        <div className="flex gap-1.5 sm:gap-2 md:gap-[6px] items-center shrink-0">
          <div className="relative shrink-0 w-4 h-4 sm:w-5 sm:h-5 md:w-[22px] md:h-[22px]">
            <CalendarIcon className="block max-w-none w-full h-full text-[#AD971F]" />
          </div>
          <div className="flex gap-1 sm:gap-2 md:gap-[4px] items-center leading-normal">
            <p className="font-outfit font-semibold text-[#172736] text-sm sm:text-base md:text-[18px]">
              {totalBookings}
            </p>
            <p className="font-outfit font-medium text-[#565a73] text-xs sm:text-sm md:text-[14px]">
              Total Bookings
            </p>
          </div>
        </div>
        <div className="flex gap-2 sm:gap-3 md:gap-[13px] items-center shrink-0 flex-wrap w-full sm:w-auto justify-between sm:justify-end">
          <div className="flex items-center gap-1.5 sm:gap-2">
            <button
              onClick={handlePrevClick}
              className="flex items-center justify-center cursor-pointer hover:opacity-70 transition-opacity shrink-0"
              aria-label="Previous"
            >
              <ChevronLeft className="w-4 h-4 sm:w-5 sm:h-5 text-[#a0a4ae]" />
            </button>
            <button
              onClick={handleNextClick}
              className="flex items-center justify-center cursor-pointer hover:opacity-70 transition-opacity shrink-0"
              aria-label="Next"
            >
              <ChevronRight className="w-4 h-4 sm:w-5 sm:h-5 text-[#a0a4ae]" />
            </button>
          </div>
          {currentDateDisplay && (
            <p className="font-outfit font-medium text-black shrink-0 text-xs sm:text-sm md:text-[14px] truncate max-w-[200px] sm:max-w-none">
              {currentDateDisplay}
            </p>
          )}
          {onTodayClick && (
            <button
              onClick={onTodayClick}
              className="bg-[#004d4d] flex items-center justify-center px-2 sm:px-3 md:px-[8px] py-1.5 sm:py-2 md:py-[8px] rounded-[4px] cursor-pointer hover:bg-[#003d3d] transition-colors shrink-0"
            >
              <p className="font-inter font-medium text-white text-xs sm:text-sm md:text-[14px]">
                Today
              </p>
            </button>
          )}
        </div>
      </div>

      {/* Calendar Grid */}
      <div className="w-full max-w-full overflow-x-auto overflow-y-visible">
        <div className="inline-flex min-w-0">
          {/* Time Column - Fixed */}
          <div className="flex flex-col shrink-0 sticky left-0 z-10 bg-white w-12 sm:w-16 md:w-[77px]">
            {/* Empty header cell */}
            <div className="bg-white border border-[#ebebeb] border-solid h-16 sm:h-20 md:h-[80px] shrink-0" />
            
            {/* Time slots */}
            {timeSlots.map((timeSlot, index) => (
              <div
                key={index}
                className="bg-white border border-[#ebebeb] border-solid flex flex-col items-center justify-center px-1 sm:px-2 md:px-[13px] py-2 sm:py-3 md:py-[14px] shrink-0 h-[60px] sm:h-[70px] md:h-[79px] min-h-[60px] sm:min-h-[70px] md:min-h-[79px]"
              >
                <p className="font-inter font-medium whitespace-nowrap text-[#172736] text-center text-[10px] sm:text-xs md:text-[12px] leading-tight">
                  {formatTimeDisplay(timeSlot)}
                </p>
              </div>
            ))}
          </div>

          {/* Date Columns */}
          {dates.map((date, dateIndex) => {
            const { day, month } = formatDateHeader(date);
            const isTodayDate = isToday(date);
            
            return (
              <div
                key={dateIndex}
                className="flex flex-col shrink-0 w-40 sm:w-56 md:w-[270px] min-w-[160px] sm:min-w-[224px] md:min-w-[270px]"
              >
                {/* Date Header */}
                <div
                  className={`bg-white border border-[#ebebeb] border-solid flex items-center justify-center px-2 sm:px-3 md:px-[16px] py-2 sm:py-3 md:py-[20px] shrink-0 h-16 sm:h-20 md:h-[80px] ${
                    dateIndex === dates.length - 1 ? 'border-r-0' : ''
                  }`}
                >
                  <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px] items-center justify-center text-center px-1 sm:px-2 md:px-[7px] py-0.5 sm:py-1 md:py-[5px]">
                    <p className="font-inter font-medium text-black text-xl sm:text-2xl md:text-[32px]">
                      {day}
                    </p>
                    <p className="font-inter font-normal text-[#565a73] text-xs sm:text-sm md:text-[15px] leading-4 sm:leading-5 md:leading-[20px]">
                      {month}
                    </p>
                  </div>
                </div>

                {/* Time Slot Cells */}
                {timeSlots.map((timeSlot, timeIndex) => {
                  const slotBookings = getBookingsForSlot(date, timeSlot, timeIndex);
                  const hasBooking = slotBookings.length > 0;
                  
                  return (
                    <div
                      key={timeIndex}
                      className={`bg-white border border-[#ebebeb] border-solid flex flex-col items-start shrink-0 relative h-[60px] sm:h-[70px] md:h-[79px] min-h-[60px] sm:min-h-[70px] md:min-h-[79px] ${
                        dateIndex === dates.length - 1 ? 'border-r-0' : ''
                      }`}
                    >
                      {hasBooking && slotBookings.map((booking, bookingIndex) => {
                        const renderCard = renderBookingCard || defaultRenderBookingCard;
                        // Calculate base height for mobile (60px), then scale proportionally
                        const baseDesktopHeight = 79;
                        const baseMobileHeight = 60;
                        const desktopHeight = getBookingHeight(booking, baseDesktopHeight);
                        // Scale proportionally for mobile
                        const scaleFactor = desktopHeight / baseDesktopHeight;
                        const mobileHeight = Math.max(baseMobileHeight, Math.ceil(baseMobileHeight * scaleFactor));
                        
                        return (
                          <div
                            key={bookingIndex}
                            className="w-full"
                            style={{ 
                              height: `${mobileHeight}px`,
                              minHeight: `${baseMobileHeight}px`
                            }}
                          >
                            {renderCard(booking)}
                          </div>
                        );
                      })}
                    </div>
                  );
                })}
              </div>
            );
          })}
        </div>
      </div>
    </div>
  );
}

