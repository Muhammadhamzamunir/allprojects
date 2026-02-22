import React, { useState } from 'react';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import ProfileInfo from '../../../components/client/profile/profileInfo';
import AddressSection from '../../../components/client/profile/addressSection';
import EditProfileForm from '../../../components/client/profile/editProfileForm';
import Loader from '../../../modules/atoms/loader';
import { useLazyGetCurrentUserManuallyQuery } from '../../../store/api/authApi';
import { User as UserIcon } from '../../../components/svgIcons/user';

export default function Profile() {
  const currentUser = useSelector(selectCurrentUser);
  const [getCurrentUser, { data: userData, isLoading, refetch }] = useLazyGetCurrentUserManuallyQuery();
  const [isEditMode, setIsEditMode] = useState(false);

  const user = userData?.data?.user || currentUser;

  const handleEditClick = () => {
    setIsEditMode(true);
  };

  const handleCancel = () => {
    setIsEditMode(false);
  };

  const handleUpdateSuccess = async () => {
    getCurrentUser({ _t: Date.now() }, { forceRefetch: true });
  };

  return (
    <div className="w-full">
      <div className="flex items-center gap-2 mb-4 sm:mb-6">
        <UserIcon className="w-5 h-5 sm:w-[22px] sm:h-[22px] text-[#AD971F]" />
        <h1 className="text-lg sm:text-xl md:text-[20px] font-medium text-[#172736] font-outfit tracking-[-0.72px]">
        {isEditMode ? 'Edit profile details' : 'Profile'}
        </h1>
      </div>
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
        <div className={`${isEditMode? 'lg:col-span-6' : 'lg:col-span-4'}`}>
          {isEditMode ? (
            <EditProfileForm onCancel={handleCancel} user={user} onUpdateSuccess={handleUpdateSuccess} />
          ) : (
            <ProfileInfo user={user} onEditClick={handleEditClick} />
          )}
        </div>
        {!isEditMode && <div className="lg:col-span-6">
          <AddressSection />
        </div>}
      </div>
    </div>
  );
}
