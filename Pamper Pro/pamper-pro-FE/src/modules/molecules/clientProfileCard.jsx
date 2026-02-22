import React from 'react';
import Arrow from '../../components/svgIcons/arrow';
import Button from '../atoms/button';
import { useNavigate } from 'react-router-dom';
import { SubscriptionBadge } from './tableCells';

const ClientProfileCard = ({ data = {}, type = 'client', isShowProfileButton = false }) => {
  const navigate = useNavigate();
  return (
    <div
      className={`w-full max-w-full rounded-[28px] relative bg-[#E6EDED] p-8 font-outfit ${data.className}`}
    >
      <h2 className="mb-6 text-xl font-medium text-[#1C1C1C]">
        {type === 'client' ? 'Client Detail' : 'Professional Detail'}
      </h2>

      <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
        {/* Client Profile Section */}
        <div className="flex flex-col">
          <div className="flex items-start gap-4">
            <img
              src={data?.profile?.profilePicture || ''}
              alt={data?.name || 'Client'}
              className="h-20 w-20 rounded-lg object-cover"
              loading="lazy"
            />
            <div className="flex flex-col">
              <h3 className="text-2xl font-normal text-black">{data?.name}</h3>
              {data?.profile?.homeAddress?.address && (
                <div className="mt-3 text-sm font-outfit font-medium text-[#1C1C1C]">
                  <span className="inline">
                    {data?.profile?.homeAddress?.address}
                    <svg
                      width="7"
                      height="7"
                      viewBox="0 0 7 7"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      className="inline-block ml-1 align-baseline shrink-0"
                    >
                      <path
                        d="M6.85352 0.499999C6.85352 0.223857 6.62966 -4.30791e-07 6.35352 -5.57231e-07L1.85352 -1.56836e-07C1.57737 -3.25423e-07 1.35352 0.223857 1.35352 0.5C1.35352 0.776142 1.57737 1 1.85352 1L5.85352 1L5.85352 5C5.85352 5.27614 6.07737 5.5 6.35352 5.5C6.62966 5.5 6.85352 5.27614 6.85352 5L6.85352 0.499999ZM0.353516 6.5L0.707069 6.85355L6.70707 0.853553L6.35352 0.5L5.99996 0.146446L-3.77595e-05 6.14645L0.353516 6.5Z"
                        fill="black"
                      />
                    </svg>
                  </span>
                </div>
              )}
              <span className="mt-3">
                <SubscriptionBadge label={data?.subscription?.status} />
              </span>
            </div>
          </div>
        </div>

        {/* Contact Info Section */}
        <div className="flex flex-col">
          <h4 className="mb-3 text-base font-bold text-[#1C1C1C]">Contact Info</h4>
          <div className="space-y-2 text-sm text-[#1C1C1C]">
            <div>
              <span className="font-medium text-base text-[#222222]">Email: </span>
              <span className="font-normal text-base text-[#888888]">{data?.email}</span>
            </div>
            <div>
              <span className="font-medium text-base text-[#222222]">Phone: </span>
              <span className="font-normal text-base text-[#888888]">{data?.phone}</span>
            </div>
          </div>
        </div>

        {/* Gender Section */}
        <div className="flex flex-col">
          <h4 className="mb-3 text-base font-bold text-[#1C1C1C]">Gender</h4>
          <div className="font-normal text-base text-[#888888]">
            {data?.profile?.gender?.charAt(0).toUpperCase() + data?.profile?.gender?.slice(1) ||
              'Not specified'}
          </div>
        </div>
        {type !== 'client' && isShowProfileButton && (
          <div className="flex flex-col absolute right-5 top-5">
            <Button
              variant="outline"
              onClick={() => navigate(`/admin/user-management/professional/${data?._id}`)}
            >
              View Profile
            </Button>
          </div>
        )}
      </div>
    </div>
  );
};

export default ClientProfileCard;
