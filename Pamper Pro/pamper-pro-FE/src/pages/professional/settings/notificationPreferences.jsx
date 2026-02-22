import React, { useState, useEffect } from 'react';
import { useSelector } from 'react-redux';
import { useGetCurrentUserQuery } from '../../../store/api/authApi';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import Button from '../../../modules/atoms/button';
import Toggle from '../../../modules/atoms/toggle';

export default function NotificationPreferences() {
  const currentUser = useSelector(selectCurrentUser);
  const { data: userData, refetch } = useGetCurrentUserQuery();

  // Get the latest user data
  const user = userData?.data?.user || currentUser || {};

  // Parse phone number for display
  const displayPhone = user.phone || user.mobile || user.phoneNumber || '+1 123 111 2222';
  const displayEmail = user.email || 'marjaved@gmail.com';

  const [preferences, setPreferences] = useState({
    sms: false,
    email: false,
    pushNotification: false,
    newBooking: false,
    reviewNotification: false,
  });

  // Load preferences from user data or API
  useEffect(() => {
    if (user.notificationPreferences) {
      setPreferences(user.notificationPreferences);
    }
    // If no preferences in user data, you can set defaults here
    // or load from a separate API endpoint
  }, [user]);

  const handleToggleChange = key => {
    setPreferences(prev => ({
      ...prev,
      [key]: !prev[key],
    }));
  };

  const handleSave = async () => {
    try {
      // TODO: Add API call to update notification preferences
      // const updateMutation = useUpdateNotificationPreferencesMutation();
      // await updateMutation.mutateAsync(preferences);

      // Example API call:
      // const response = await fetch('/api/user/notification-preferences', {
      //   method: 'PATCH',
      //   headers: {
      //     'Content-Type': 'application/json',
      //     'Authorization': `Bearer ${token}`,
      //   },
      //   body: JSON.stringify(preferences),
      // });

      // Refetch user data after update
      await refetch();
    } catch (error) {
      console.error('Error updating notification preferences:', error);
      // TODO: Show error toast/notification
    }
  };

  return (
    <div className="w-full">
      <div className="bg-[#E6EDED] rounded-[16px] sm:rounded-2xl p-4 sm:p-5 md:p-6 relative lg:max-w-xl">
        {/* Header */}
        <div className="mb-4 sm:mb-6 md:mb-8">
          <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px]">
            Notification Preferences
          </h2>
        </div>

        {/* Notification Options */}
        <div className="space-y-4 sm:space-y-6 md:space-y-[30px] mb-4 sm:mb-6 md:mb-8">
          {/* SMS */}
          <div className="flex gap-2 sm:gap-3 md:gap-[10px] items-start">
            <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[5px] flex-1 min-w-0">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px]">
                SMS
              </p>
              <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#8B8B8B] font-outfit tracking-[-0.42px] wrap-break-word">
                {displayPhone}
              </p>
            </div>
            <Toggle
              checked={preferences.sms}
              onChange={() => handleToggleChange('sms')}
              size="md"
              className="shrink-0"
            />
          </div>

          {/* Email */}
          <div className="flex gap-2 sm:gap-3 md:gap-[10px] items-start">
            <div className="flex flex-col gap-1 sm:gap-1.5 md:gap-[5px] flex-1 min-w-0">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px]">
                Email
              </p>
              <p className="text-xs sm:text-sm md:text-[14px] font-normal text-[#8B8B8B] font-outfit tracking-[-0.42px] wrap-break-word">
                {displayEmail}
              </p>
            </div>
            <Toggle
              checked={preferences.email}
              onChange={() => handleToggleChange('email')}
              size="md"
              className="shrink-0"
            />
          </div>

          {/* Push Notification */}
          <div className="flex gap-2 sm:gap-3 md:gap-[10px] items-start">
            <div className="flex flex-col flex-1 min-w-0">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px]">
                Push Notification
              </p>
            </div>
            <Toggle
              checked={preferences.pushNotification}
              onChange={() => handleToggleChange('pushNotification')}
              size="md"
              className="shrink-0"
            />
          </div>

          {/* New Booking */}
          <div className="flex gap-2 sm:gap-3 md:gap-[10px] items-start">
            <div className="flex flex-col flex-1 min-w-0">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px]">
                New Booking
              </p>
            </div>
            <Toggle
              checked={preferences.newBooking}
              onChange={() => handleToggleChange('newBooking')}
              size="md"
              className="shrink-0"
            />
          </div>

          {/* Review Notification */}
          <div className="flex gap-2 sm:gap-3 md:gap-[10px] items-start">
            <div className="flex flex-col flex-1 min-w-0">
              <p className="text-sm sm:text-base md:text-[16px] font-normal text-[#1C1C1C] font-outfit tracking-[-0.48px]">
                Review notification
              </p>
            </div>
            <Toggle
              checked={preferences.reviewNotification}
              onChange={() => handleToggleChange('reviewNotification')}
              size="md"
              className="shrink-0"
            />
          </div>
        </div>

        {/* Save Button */}
        <Button
          variant="tertiary"
          size="md"
          onClick={handleSave}
          className="w-full bg-[#004D4D] hover:bg-[#003D3D] text-white font-outfit font-medium text-sm sm:text-base md:text-[16px] rounded-[10.698px] py-3 sm:py-3.5 md:py-[14px] px-4 sm:px-4.5 md:px-5"
        >
          Save
        </Button>
      </div>
    </div>
  );
}
