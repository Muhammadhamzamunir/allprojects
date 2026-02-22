import React from 'react';
import { useSelector, useDispatch } from 'react-redux';
import {
    selectSelectedTimeSlot,
    selectSelectedAddress,
    setBookingStep,
    resetTimeAndDate,
} from '../../../store/slices/clientBookingSlice';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import GoldStar from '../../svgIcons/goldStar';
import Location from '../../svgIcons/location';
import Phone from '../../svgIcons/phone';
import Mail from '../../svgIcons/mail';
import LocationMap from '../../admin/professionalDetail/locationMap';
import Button from '../../../modules/atoms/button';
import { ArrowBackFront } from '../../svgIcons/arrowbackFront';
const formatDateDisplay = dateString => {
    if (!dateString) return '';
    try {
        // Handle YYYY-MM-DD format
        let date;
        if (typeof dateString === 'string' && dateString.includes('-')) {
            const [year, month, day] = dateString.split('-');
            date = new Date(parseInt(year, 10), parseInt(month, 10) - 1, parseInt(day, 10));
        } else {
            date = new Date(dateString);
        }
        if (isNaN(date.getTime())) return '';
        const dayName = date.toLocaleDateString('en-US', { weekday: 'short' });
        const day = date.getDate();
        const month = date.toLocaleDateString('en-US', { month: 'short' });
        return `${dayName}, ${day}${getDaySuffix(day)} ${month}`;
    } catch {
        return '';
    }
};

const getDaySuffix = day => {
    if (day > 3 && day < 21) return 'th';
    switch (day % 10) {
        case 1:
            return 'st';
        case 2:
            return 'nd';
        case 3:
            return 'rd';
        default:
            return 'th';
    }
};

const formatTimeRange = (time, nextTime) => {
    if (!time) return '';
    const formatTime = timeStr => {
        if (!timeStr) return '';
        const [hours, minutes] = timeStr.split(':');
        const hour = parseInt(hours, 10);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}${minutes !== '00' ? `:${minutes}` : ''} ${ampm}`;
    };
    return `${formatTime(time)}-${formatTime(nextTime)}`;
};

export default function Confirmation({ professionalData, currentStep }) {
    const dispatch = useDispatch();
    const selectedTimeSlot = useSelector(selectSelectedTimeSlot);
    const selectedAddress = useSelector(selectSelectedAddress);
    const currentUser = useSelector(selectCurrentUser);

    const arrivalDate = selectedTimeSlot?.date ? formatDateDisplay(selectedTimeSlot.date) : '';
    const arrivalTime = selectedTimeSlot?.time && selectedTimeSlot?.nextTime
        ? formatTimeRange(selectedTimeSlot.time, selectedTimeSlot.nextTime)
        : '';

    const handleReschedule = () => {
        // Only reset time and date, keep services
        dispatch(resetTimeAndDate());
    };

    const handleViewLocation = () => {
        const address = selectedAddress?.location?.address;
        if (address) {
            window.open(`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(address)}`, '_blank');
        }
    };

    const handleHelp = () => {
        console.log('Help clicked');
    };

    return (
        <div className="flex flex-col gap-4 sm:gap-6 md:gap-[30px] items-start w-full">
            {/* Main Confirmation Card */}
            <div className="bg-[#F3F3F3] flex flex-col gap-2 sm:gap-[10px] items-start p-3 sm:p-4 md:p-[34px] rounded-[20px] sm:rounded-[28px] w-full">
                {/* Professional and Client Info Card */}
                <div className="bg-white border border-[rgba(2,2,2,0.15)] flex flex-col gap-2 sm:gap-[10px] pb-4 sm:pb-5 md:pb-[25px] pt-3 sm:pt-4 md:pt-[16px] px-3 sm:px-4 md:px-[22px] rounded-[10px] sm:rounded-[14px] w-full relative">
                    {/* Professional and Client Row */}
                    <div className="flex flex-col md:flex-row justify-between gap-3 sm:gap-4 md:gap-[20px] lg:gap-[40px] items-start md:items-center w-full">
                        {/* Professional Info */}
                        <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center flex-1 min-w-0">
                            <div className="relative shrink-0 w-12 h-12 sm:w-14 sm:h-14 md:size-[52px]">
                                <img
                                    src={professionalData?.profile?.profilePicture || '/dummyUser.png'}
                                    alt={professionalData?.name}
                                    className="block max-w-none size-full rounded-full object-cover"
                                    onError={e => {
                                        e.target.src = '/dummyUser.png';
                                    }}
                                />
                            </div>
                            <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[6px] items-start justify-center min-w-0 flex-1">
                                <p className="font-outfit font-medium leading-normal relative shrink-0 text-base sm:text-lg md:text-[18px] text-[#004D4D] truncate w-full">
                                    {professionalData?.name}
                                </p>
                                <div className="flex gap-1 sm:gap-[4px] items-start flex-wrap">
                                    <div className="flex gap-[0.595px] items-center">
                                        <p className="font-outfit font-normal leading-[95.84%] relative shrink-0 text-[#565A73] text-[10px] sm:text-[11px] md:text-[11.906px] tracking-[-0.9525px]">
                                            {Number(professionalData?.reviewStats?.averageRating || 0).toFixed(1)}
                                        </p>
                                        <div className="relative shrink-0 w-2.5 h-2.5 sm:w-3 sm:h-3 md:size-[10.12px]">
                                            <GoldStar className="w-full h-full text-[#EFBF00]" />
                                        </div>
                                    </div>
                                    <div className="flex items-center">
                                        <p className="font-outfit font-normal leading-[95.84%] relative shrink-0 text-[#565A73] text-[10px] sm:text-[11px] md:text-[11.906px] tracking-[-0.9525px]">
                                            ({(professionalData?.reviewStats?.totalReviews || 0).toLocaleString()})
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Divider - Hidden on mobile, visible on desktop */}
                        <div className="hidden md:flex relative items-center justify-center">
                            <div className="h-[70px] sm:h-[80px] md:h-[89px] relative shrink-0 w-px bg-black/20"></div>
                            <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-full p-1 border border-black/20">
                                <ArrowBackFront className="w-3 h-3 sm:w-4 sm:h-4" />
                            </div>
                        </div>

                        {/* Client Info */}
                        <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center flex-1 min-w-0 md:max-w-none">
                            <div className="relative shrink-0 w-12 h-12 sm:w-14 sm:h-14 md:size-[52px]">
                                <img
                                    src={currentUser?.profilePicture || '/dummyUser.png'}
                                    alt={currentUser?.name}
                                    className="block max-w-none size-full rounded-full object-cover"
                                    onError={e => {
                                        e.target.src = '/dummyUser.png';
                                    }}
                                />
                            </div>
                            <div className="flex flex-col gap-1 sm:gap-[4px] items-start justify-center leading-normal min-w-0 flex-1">
                                <p className="font-outfit font-medium relative shrink-0 text-base sm:text-lg md:text-[18px] text-[#004D4D] truncate w-full">
                                    {currentUser?.name}
                                </p>
                                <p className="font-outfit font-normal relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] wrap-break-word">
                                    You'll receive a confirmation mail shortly!
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* Divider Line */}
                    <div className="h-0 relative shrink-0 w-full border-t border-black/20 mt-2 sm:mt-[10px]"></div>

                    {/* Arrival Time Section */}
                    <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-[20px] items-start sm:items-center w-full">
                        <div className="flex items-center flex-1 min-w-0">
                            <div className="flex flex-col gap-1 sm:gap-[4px] items-start justify-center leading-normal min-w-0">
                                <p className="font-outfit font-normal relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.42px]">
                                    Professional will arrive between
                                </p>
                                <p className="font-outfit font-medium relative shrink-0 text-sm sm:text-base md:text-[16px] text-[#004D4D] wrap-break-word">
                                    {arrivalTime} {arrivalDate && `on ${arrivalDate}`}
                                </p>
                            </div>
                        </div>
                       {currentStep === 3 && <Button
                            onClick={handleReschedule}
                            variant="outline"
                            size="lg"
                            className="w-full sm:w-auto shrink-0 text-sm sm:text-base"
                        >
                            Reschedule
                        </Button>}
                    </div>
                </div>

                {/* Location Card */}
                <div className="bg-white border border-[rgba(2,2,2,0.15)] flex flex-col items-start justify-center rounded-[10px] sm:rounded-[14px] w-full overflow-hidden">
                    <div className="flex flex-col lg:flex-row gap-4 sm:gap-6 md:gap-[30px] items-start lg:items-center w-full">
            
                        <div className="h-[180px] sm:h-[207px] lg:h-[245px] bg-white rounded-tr-[10px] sm:rounded-tr-[14px] rounded-tl-[10px] sm:rounded-tl-[14px] lg:rounded-tr-none! lg:rounded-bl-none! relative shrink-0 w-full lg:w-[479px] overflow-hidden">
                            {selectedAddress?.location?.coordinates && (
                                <LocationMap
                                    location={selectedAddress.location}
                                    professionalName={professionalData?.name}
                                    className="h-[180px]! sm:h-[207px]! lg:h-[245px]! rounded-tr-[10px]! sm:rounded-tr-[14px]! rounded-tl-[10px]! sm:rounded-tl-[14px]! lg:rounded-tr-none! lg:rounded-br-none!"
                                />
                            ) }
                        </div>

                        {/* Contact Info */}
                        <div className="flex flex-col gap-4 sm:gap-6 md:gap-[30px] items-start shrink-0 w-full lg:w-[265px] px-3 sm:px-4 lg:px-0 pb-3 sm:pb-4">
                            <div className="flex flex-col gap-3 sm:gap-4 md:gap-[15px] items-start w-full py-3 sm:py-4">
                                {/* Address */}
                                <div className="flex gap-3 sm:gap-4 md:gap-[15px] items-start w-full">
                                    <div className="relative shrink-0 w-4 h-4 sm:w-5 sm:h-5 size-[20px] mt-0.5">
                                        <Location className="w-full h-full text-[#565A73]" />
                                    </div>
                                    <p className="font-outfit font-normal leading-[1.208] relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.7px] flex-1 wrap-break-word">
                                        {selectedAddress?.location?.address}
                                    </p>
                                </div>

                                {/* Phone */}
                                <div className="flex gap-3 sm:gap-4 md:gap-[15px] items-center w-full">
                                    <div className="relative shrink-0 w-4 h-4 sm:w-5 sm:h-5 size-[20px] mt-0.5">
                                        <Phone className="w-full h-full text-[#565A73]" />
                                    </div>
                                    <p className="font-outfit font-normal leading-[1.208] relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.7px] flex-1 wrap-break-word">
                                        {professionalData?.phone}
                                    </p>
                                </div>

                                {/* Email */}
                                <div className="flex gap-3 sm:gap-4 md:gap-[15px] items-center w-full">
                                    <div className="relative shrink-0 w-4 h-4 sm:w-5 sm:h-5 size-[20px] mt-0.5">
                                        <Mail className="w-full h-full text-[#565A73]" />
                                    </div>
                                    <p className="font-outfit font-normal leading-[1.208] relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.7px] flex-1 wrap-break-word">
                                        {professionalData?.email}
                                    </p>
                                </div>
                            </div>

                            {/* View Location Button */}
                            <Button
                                onClick={handleViewLocation}
                                variant="outline"
                                size="lg"
                                className="w-full lg:w-auto text-sm sm:text-base"
                            >
                                View Location
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

            {/* Help Section */}
            <div className="bg-[#F3F3F3] flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-[10px] items-start sm:items-center px-3 sm:px-4 md:px-[34px] py-3 sm:py-4 md:py-[25px] rounded-[20px] sm:rounded-[28px] w-full cursor-pointer hover:bg-[#E7EAEA] transition-colors" onClick={handleHelp}>
                <div className="flex flex-col gap-1 sm:gap-[4px] items-start leading-normal shrink-0 flex-1 min-w-0">
                    <p className="font-outfit font-medium relative shrink-0 text-base sm:text-lg md:text-[18px] lg:text-[22px] tracking-[-0.66px] text-[#004D4D]">
                        Need our help?
                    </p>
                    <p className="font-outfit font-normal relative shrink-0 text-[#565A73] text-xs sm:text-sm md:text-[14px] tracking-[-0.42px]">
                        Call us in case you face any issue in the appointment
                    </p>
                </div>
                <div className="h-5 sm:h-[22px] relative shrink-0 w-3 sm:w-[13px] flex items-center justify-center self-end sm:self-auto">
                    <svg width="13" height="22" viewBox="0 0 13 22" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full h-full">
                        <path
                            d="M1 1L11 11L1 21"
                            stroke="#004D4D"
                            strokeWidth="2"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        />
                    </svg>
                </div>
            </div>
        </div>
    );
}
