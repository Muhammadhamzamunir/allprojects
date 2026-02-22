import React from 'react';
import Button from '../../../../modules/atoms/button';
import Loader from '../../../../modules/atoms/loader';

const OtherStaffCard = ({ staff = [], onAddStaff, onEditPermissions, isLoading }) => {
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
        <h3 className="text-[22px] font-medium text-black font-outfit mb-2">Other Staff</h3>
        <p className="text-sm font-light text-[#595959] font-outfit">
          Owner has some permissions that can be assigned to staff.
        </p>
      </div>
      {isLoading && (
        <div className="flex items-center justify-center">
          <Loader size={48} />
        </div>
      )}
      <div className="space-y-4 mb-6 ">
        {staff.map(member => (
          <div
            key={member.id}
            onClick={() => onEditPermissions(member)}
            className="flex items-center cursor-pointer justify-between relative bg-white rounded-2xl p-6"
          >
            <div className="flex items-center gap-4 flex-1">
              <div className="flex-shrink-0">
                {member?.profile?.profileImage ? (
                  <img
                    src={member?.profile?.profileImage}
                    alt={member.name}
                    className="md:h-[54px] md:w-[54px] h-[40px] w-[40px] object-cover rounded-full"
                  />
                ) : (
                  <div className="md:h-[54px] md:w-[54px] h-[40px] w-[40px] rounded-full bg-[#97BE50] flex items-center justify-center text-white font-semibold text-sm">
                    {member.initials || getInitials(member.name)}
                  </div>
                )}
              </div>
              <div className="flex-1">
                <p className="text-base font-normal text-[#004C4C] font-outfit">{member.name}</p>
                <p className="text-sm font-light text-[#696969] font-outfit">
                  Last activity was {member?.lastActivity?.activityName} on{' '}
                  {member?.lastActivity?.datetime?.toLocaleString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                  })}
                </p>
              </div>
            </div>
            <div className="absolute md:right-6 md:top-6 right-3 top-3">
              {member.hasAllAccess ? (
                <span
                  variant="secondary"
                  size="sm"
                  className="bg-[#004C4C] rounded-full text-[14px] md:px-4 md:py-2 px-2 py-1 hover:bg-[#003333] text-white font-outfit"
                  disabled
                >
                  Full Access
                </span>
              ) : (
                <span
                  variant="primary"
                  size="sm"
                  className="bg-[#EAA236] text-[14px]  rounded-full hover:bg-[#EAA236] text-white font-outfit md:px-4 md:py-2 px-2 py-1 border-0"
                >
                  Limited Access
                </span>
              )}
            </div>
          </div>
        ))}
      </div>

      <Button
        variant="tertiary"
        size="md"
        className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
        onClick={onAddStaff}
      >
        Add New
      </Button>
    </div>
  );
};

export default OtherStaffCard;
