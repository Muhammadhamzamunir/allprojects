import React from 'react';
import { formatDate, formatTime } from '../../../utils/dateUtils';
export default function AcceptedBookingItem({ booking }) {
  const { client, services, subServices, start_time, end_time, date } = booking;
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

        <div className="flex items-center sm:justify-end justify-start shrink-0 sm:ml-4">
          <div className="bg-[#2CA860] rounded-[6px] sm:rounded-[8px] px-2 sm:px-3 md:px-4 py-2 sm:py-3 md:py-4 h-[50px] sm:h-[60px] md:h-[68px] flex items-center justify-center min-w-[90px] sm:min-w-[110px] md:min-w-[127px]">
            <span className="text-xs sm:text-sm md:text-[16px] font-outfit font-normal text-[#FAFAFA]">
              {formatDate(date)}
            </span>
          </div>
        </div>
      </div>
    </div>
  );
}
