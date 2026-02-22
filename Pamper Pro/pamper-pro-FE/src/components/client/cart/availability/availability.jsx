import React, { useState, useEffect, useMemo } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import {
  setSelectedDate as setSelectedDateAction,
  setSelectedTimeSlot as setSelectedTimeSlotAction,
  selectSelectedDate,
  selectSelectedTimeSlot,
  selectBookingData,
} from '../../../../store/slices/clientBookingSlice';
import { useGetProfessionalAvailabilityQuery } from '../../../../store/api/client/professionalApi';
import DateSwiper from './dateSwiper';
import TimeSlots from './timeSlots';

const formatDateForAPI = date => {
  if (!date) return null;
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
};

const parseReduxDate = reduxDate => {
  if (!reduxDate) return null;
  try {
    const date = typeof reduxDate === 'string' ? new Date(reduxDate) : reduxDate;
    return !isNaN(date.getTime()) ? date : null;
  } catch {
    return null;
  }
};

const datesMatch = (date1, date2) => {
  if (!date1 || !date2) return false;
  const d1 = typeof date1 === 'string' ? new Date(date1) : date1;
  const d2 = typeof date2 === 'string' ? new Date(date2) : date2;
  return d1.toDateString() === d2.toDateString();
};

export default function Availability({
  professionalId,
  workingHours = [],
  onTimeSlotSelect,
  onValidationError,
  professionalImage,
}) {
  const dispatch = useDispatch();
  const reduxSelectedDate = useSelector(selectSelectedDate);
  const reduxSelectedTimeSlot = useSelector(selectSelectedTimeSlot);
  const bookingData = useSelector(selectBookingData);
  const [selectedDate, setSelectedDate] = useState(null);
  const [selectedTimeSlot, setSelectedTimeSlot] = useState(null);
  
  // Check if we're editing an existing booking
  const isEditingBooking = !!bookingData?._id;

  const formattedDate = useMemo(() => formatDateForAPI(selectedDate), [selectedDate]);

  const { data: availabilityData, isLoading: isLoadingAvailability } =
    useGetProfessionalAvailabilityQuery(
      {
        professionalId,
        date: formattedDate,
      },
      {
        skip: !professionalId || !formattedDate,
      }
    );

  const availableSlots = availabilityData?.data?.availableSlots || [];

  const selectedDayWorkingHours = useMemo(() => {
    if (!selectedDate || !workingHours?.length) return null;
    const dayName = selectedDate.toLocaleDateString('en-US', { weekday: 'long' });
    return workingHours.find(wh => wh.day.toLowerCase() === dayName.toLowerCase());
  }, [selectedDate, workingHours]);

  const timeSlots = useMemo(() => {
    if (!selectedDayWorkingHours?.isOpen) return [];

    const slots = [];
    const [openingHour, openingMinute] = selectedDayWorkingHours.openingTime.split(':').map(Number);
    const [closingHour, closingMinute] = selectedDayWorkingHours.closingTime.split(':').map(Number);

    let currentHour = openingHour;

    while (currentHour < closingHour || (currentHour === closingHour && closingMinute > 0)) {
      const timeString = `${currentHour.toString().padStart(2, '0')}:00`;
      const nextHour = currentHour + 1;
      const nextTimeString = `${nextHour.toString().padStart(2, '0')}:00`;

      let isSlotAvailable = true;
      if (availabilityData) {
        isSlotAvailable = availableSlots.some(slot => {
          const slotTime = slot.time || slot.startTime || slot.start;
          if (!slotTime) return false;
          return (
            slotTime === timeString ||
            slotTime.startsWith(`${currentHour.toString().padStart(2, '0')}:`)
          );
        });
      }

      slots.push({
        time: timeString,
        nextTime: nextTimeString,
        isBooked: !isSlotAvailable,
      });

      currentHour++;
    }

    return slots;
  }, [selectedDayWorkingHours, availableSlots, availabilityData]);

  // Initialize date on mount or when restoring from booking data
  useEffect(() => {
    // If user has manually selected a date (not from Redux), don't override it
    if (selectedDate) {
      const isFromRedux = 
        (reduxSelectedTimeSlot?.date && datesMatch(reduxSelectedTimeSlot.date, selectedDate)) ||
        (reduxSelectedDate && datesMatch(reduxSelectedDate, selectedDate));
      
      // Only allow restoration if the current date matches Redux (user hasn't manually changed it)
      if (!isFromRedux) {
        return;
      }
    }

    const initialDate = new Date();
    initialDate.setHours(0, 0, 0, 0);

    // Try to restore from reduxSelectedTimeSlot.date first (from booking data)
    let restoredDate = null;
    if (reduxSelectedTimeSlot?.date) {
      restoredDate = parseReduxDate(reduxSelectedTimeSlot.date);
    }
    
    // Fallback to reduxSelectedDate if available
    if (!restoredDate && reduxSelectedDate) {
      restoredDate = parseReduxDate(reduxSelectedDate);
    }

    if (restoredDate) {
      // Restoring from booking data or Redux
      if (!selectedDate || datesMatch(selectedDate, restoredDate)) {
      setSelectedDate(restoredDate);
      }
    } else if (!selectedDate) {
      // Set to today's date on initial mount for new bookings
      setSelectedDate(initialDate);
    }
  }, [reduxSelectedTimeSlot, reduxSelectedDate]); // Only react to Redux changes, not selectedDate

  useEffect(() => {
    if (selectedDate) {
      const isRestoredDate = 
        datesMatch(reduxSelectedDate, selectedDate) ||
        (reduxSelectedTimeSlot?.date && datesMatch(reduxSelectedTimeSlot.date, selectedDate));

      // Only clear time slot if date changed and it's not a restoration from booking data
      if (!isRestoredDate) {
        setSelectedTimeSlot(null);
        if (reduxSelectedTimeSlot) {
          dispatch(setSelectedTimeSlotAction(null));
        }
      }
      // Only update Redux if the date actually changed
      const currentReduxDate = reduxSelectedTimeSlot?.date || reduxSelectedDate;
      if (!datesMatch(currentReduxDate, selectedDate)) {
      dispatch(setSelectedDateAction(selectedDate.toISOString()));
      }
    }
  }, [selectedDate, dispatch, reduxSelectedDate, reduxSelectedTimeSlot]);

  useEffect(() => {
    // Check if we should restore the time slot
    const shouldRestore = 
      reduxSelectedTimeSlot?.time &&
      selectedDate &&
      formattedDate &&
      timeSlots.length > 0 &&
      !selectedTimeSlot;
    
    // Check if the date matches (either from reduxSelectedDate or reduxSelectedTimeSlot.date)
    const dateMatches = 
      datesMatch(reduxSelectedDate, selectedDate) ||
      (reduxSelectedTimeSlot?.date && datesMatch(reduxSelectedTimeSlot.date, selectedDate));

    if (shouldRestore && dateMatches) {
      // When editing, allow selecting booked slots if they match the booking's time
      const matchingSlot = timeSlots.find(
        slot => slot.time === reduxSelectedTimeSlot.time
      );

      if (matchingSlot) {
        // Create a slot object that's selectable even if booked (when editing)
        const selectableSlot = {
          ...matchingSlot,
          isBooked: isEditingBooking ? false : matchingSlot.isBooked, // Make it selectable when editing
        };
        
        setSelectedTimeSlot(selectableSlot);
        dispatch(
          setSelectedTimeSlotAction({
            date: formattedDate,
            time: selectableSlot.time,
            nextTime: selectableSlot.nextTime,
          })
        );
      }
    }
  }, [
    timeSlots,
    selectedDate,
    formattedDate,
    reduxSelectedTimeSlot,
    reduxSelectedDate,
    selectedTimeSlot,
    dispatch,
    isEditingBooking,
  ]);

  useEffect(() => {
    if (selectedTimeSlot && onValidationError) {
      onValidationError('');
    }
  }, [selectedTimeSlot, onValidationError]);

  const handleDateSelect = date => {
    setSelectedDate(date);
  };

  const handleTimeSlotClick = slot => {
    // Allow clicking booked slots if we're editing and it matches the booking's time
    const isBookingTimeSlot = isEditingBooking && 
      reduxSelectedTimeSlot?.time === slot.time &&
      datesMatch(reduxSelectedTimeSlot?.date, formattedDate);
    
    if (slot.isBooked && !isBookingTimeSlot) return;

    setSelectedTimeSlot(slot);
    const timeSlotData = {
      date: formattedDate,
      time: slot.time,
      nextTime: slot.nextTime,
    };

    dispatch(setSelectedTimeSlotAction(timeSlotData));

    if (onTimeSlotSelect) {
      onTimeSlotSelect(timeSlotData);
    }
  };

  return (
    <div className="flex flex-col gap-6 sm:gap-8 md:gap-[40px]">
      <h2 className="text-[#1C1C1C] font-['Outfit'] font-medium text-xl sm:text-2xl md:text-[32px] leading-[1.26]">
        Select Your Availability
      </h2>

      <DateSwiper
        selectedDate={selectedDate}
        onDateSelect={handleDateSelect}
        workingHours={workingHours}
      />

      <div className="flex flex-col gap-3 sm:gap-4 md:gap-[15px]">
        <TimeSlots
          timeSlots={timeSlots}
          selectedTimeSlot={selectedTimeSlot}
          selectedDate={selectedDate}
          formattedDate={formattedDate}
          isLoading={isLoadingAvailability}
          professionalImage={professionalImage}
          onTimeSlotClick={handleTimeSlotClick}
          isEditingBooking={isEditingBooking}
          bookingTimeSlot={reduxSelectedTimeSlot}
        />
      </div>
    </div>
  );
}

