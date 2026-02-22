import React, { useState, useEffect } from 'react';
import Toggle from '../../../modules/atoms/toggle';

export default function NotificationSettings() {
  const [preferences, setPreferences] = useState({
    appointmentTextMessage: true,
    appointmentWhatsApp: false,
    marketingEmail: true,
    marketingTextMessage: true,
    marketingWhatsApp: false,
  });

  const handleToggleChange = key => {
    setPreferences(prev => ({
      ...prev,
      [key]: !prev[key],
    }));
  };

  return (
    <div className="bg-[#F3F3F3] rounded-[20px] sm:rounded-[28px] px-4 sm:px-6 md:px-[34px] py-4 sm:py-6 md:py-[30px] w-full">
      {/* Header */}
      <div className="mb-6 sm:mb-8 md:mb-[40px]">
        <h2 className="text-lg sm:text-xl md:text-[20px] font-medium text-[#172736] font-outfit mb-1">
          My notifications
        </h2>
        <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#565A73] font-outfit tracking-[-0.42px]">
          We will send you updates about your appointments, news and offers.
        </p>
      </div>

      {/* Notification Options */}
      <div className="flex flex-col gap-4 sm:gap-6 md:gap-[30px]">
        {/* Appointment Notifications */}
        <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
          <h3 className="text-base sm:text-lg md:text-[18px] font-medium text-[#172736] font-outfit">
            Appointment notifications
          </h3>
          <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
            <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px] flex-1">
                Text message
              </p>
              <Toggle
                checked={preferences.appointmentTextMessage}
                onChange={() => handleToggleChange('appointmentTextMessage')}
                size="md"
              />
            </div>
            <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px] flex-1">
                WhatsApp
              </p>
              <Toggle
                checked={preferences.appointmentWhatsApp}
                onChange={() => handleToggleChange('appointmentWhatsApp')}
                size="md"
              />
            </div>
          </div>
        </div>

        {/* Marketing Notifications */}
        <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
          <h3 className="text-base sm:text-lg md:text-[18px] font-medium text-[#172736] font-outfit">
            Marketing notifications
          </h3>
          <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
            <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px] flex-1">
                Email
              </p>
              <Toggle
                checked={preferences.marketingEmail}
                onChange={() => handleToggleChange('marketingEmail')}
                size="md"
              />
            </div>
            <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px] flex-1">
                Text message
              </p>
              <Toggle
                checked={preferences.marketingTextMessage}
                onChange={() => handleToggleChange('marketingTextMessage')}
                size="md"
              />
            </div>
            <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px] flex-1">
                WhatsApp
              </p>
              <Toggle
                checked={preferences.marketingWhatsApp}
                onChange={() => handleToggleChange('marketingWhatsApp')}
                size="md"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

