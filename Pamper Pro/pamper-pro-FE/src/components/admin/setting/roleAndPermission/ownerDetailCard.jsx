import React from 'react';
import Button from '../../../../modules/atoms/button';
import Loader from '../../../../modules/atoms/loader';

const OwnerDetailCard = ({ admins = [], onAddAdmin, isLoading, onEditAdmin }) => {
  const getInitials = name => {
    return name
      .split(' ')
      .map(n => n[0])
      .join('')
      .toUpperCase();
  };

  return (
    <div className="">
      <div className="mb-4">
        <h3 className="text-[22px] font-medium text-black font-outfit mb-2">Owner Detail</h3>
        <p className="text-sm text-[#595959] font-light font-outfit">
          Owner has full permissions that can&apos;t be changed by staff.
        </p>
      </div>
      {isLoading && (
        <div className="flex items-center justify-center">
          <Loader size={48} />
        </div>
      )}
      <div className="space-y-4 mb-6  ">
        {admins?.map(admin => (
          <div
            key={admin.id}
            className="flex items-center gap-4 p-6 bg-white rounded-2xl cursor-pointer"
            onClick={() => onEditAdmin?.(admin)}
          >
            <div className="flex-shrink-0">
              {admin?.profile?.profileImage ? (
                <img
                  src={admin?.profile?.profileImage}
                  alt={admin.name}
                  className="h-[54px] w-[54px] object-cover rounded-full"
                />
              ) : (
                <div className="md:h-[54px] md:w-[54px] h-[40px] w-[40px] rounded-full bg-[#97BE50] flex items-center justify-center text-white font-semibold text-sm">
                  {admin.initials || getInitials(admin.name)}
                </div>
              )}
            </div>
            <div className="flex-1">
              <p className="text-base font-medium text-[#004C4C] font-outfit">{admin.name}</p>
              <p className="text-sm font-light text-[#696969] font-outfit">
                Last activity was {admin?.lastActivity?.activityName} on{' '}
                {admin?.lastActivity?.datetime}
              </p>
            </div>
          </div>
        ))}
      </div>

      <Button
        variant="tertiary"
        size="md"
        className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
        onClick={onAddAdmin}
      >
        Add Admin
      </Button>
    </div>
  );
};

export default OwnerDetailCard;
