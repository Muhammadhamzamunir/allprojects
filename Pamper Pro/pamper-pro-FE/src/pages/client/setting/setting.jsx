import React from 'react';
import { Setting as SettingIcon } from '../../../components/svgIcons/setting';
import NotificationSettings from '../../../components/client/settings/notificationSettings';
import ChangePassword from '../../../components/client/settings/changePassword';
import DeleteAccount from '../../../components/client/settings/deleteAccount';

export default function Settings() {
  return (
    <div className="w-full max-w-4xl">
      <div className="flex items-center gap-2 mb-6">
        <SettingIcon className="w-[22px] h-[22px] text-[#AD971F]" />
        <h1 className="text-[20px] font-medium text-[#172736] font-outfit tracking-[-0.72px]">
          Settings
        </h1>
      </div>

      <div className="flex flex-col gap-4 sm:gap-6 md:gap-[30px]">
        <NotificationSettings />
        <ChangePassword />
        <DeleteAccount />
      </div>
    </div>
  );
}

