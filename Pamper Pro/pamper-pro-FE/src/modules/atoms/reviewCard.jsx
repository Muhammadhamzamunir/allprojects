import React, { useState } from 'react';
import GoldStar from '../../components/svgIcons/goldStar';
import Loader from './loader';
import { ActionMenu } from '../../modules/molecules/tableCells';
const renderStars = rating => {
  const value = Number(rating) || 0;
  const rounded = Math.round(value * 2) / 2;
  const full = Math.floor(rounded);
  const hasHalf = rounded % 1 !== 0;
  const empty = 5 - full - (hasHalf ? 1 : 0);

  return (
    <span className="inline-flex items-center gap-1 text-[#FFB546]">
      {Array.from({ length: full }).map((_, idx) => (
        <GoldStar key={`full-${idx}`} className="h-4 w-4 text-[#004D4D]! fill-[#004D4D]!" />
      ))}
      {hasHalf && (
        <span className="relative inline-block h-4 w-4">
          <GoldStar className="h-4 w-4 text-[#004D4D]! fill-transparent opacity-30" />
          <span
            className="absolute left-0 top-0 overflow-hidden inline-block"
            style={{ width: '50%' }}
          >
            <GoldStar className="h-4 w-4 text-[#004D4D]! fill-[#004D4D]!" />
          </span>
        </span>
      )}
      {Array.from({ length: empty }).map((_, idx) => (
        <GoldStar
          key={`empty-${idx}`}
          className="h-4 w-4 text-[#004D4D]! fill-transparent opacity-30"
        />
      ))}
    </span>
  );
};
const getSatisfactionLabel = rating => {
  const value = Number(rating) || 0;
  if (value >= 4.5) return 'Excellent';
  if (value >= 3.5) return 'Very Satisfied';
  if (value >= 2.5) return 'Satisfied';
  if (value >= 1.5) return 'Dissatisfied';
  return 'Very Dissatisfied';
};

const formatDate = date => {
  return new Date(date).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
  });
};
export default function ReviewCard({
  review,
  variant = 'default',
  className = '',
  onReject,
  onResolveDispute,
  onDispute,
  isProcessing = false,
  processingAction = null,
}) {
  const [showReason, setShowReason] = useState(false);

  if (variant === 'disputed') {
    const handleViewReason = e => {
      e.stopPropagation();
      setShowReason(!showReason);
    };

    const handleReject = e => {
      e.stopPropagation();
      onReject?.(review);
    };

    const handleResolveDispute = e => {
      e.stopPropagation();
      onResolveDispute?.(review);
    };

    const isRejecting = isProcessing && processingAction === 'reject';
    const isResolving = isProcessing && processingAction === 'resolve';

    return (
      // Disputed Review Card
      <div className="relative">
        <div
          className={`rounded-[17px] bg-white p-5 relative ${showReason ? 'rounded-b-none border-b border-[#E3E3E3]' : ''} ${className}`}
          key={review?.id}
        >
          {review?.dispute?.reason && (
            <button
              onClick={handleViewReason}
              className="absolute top-[13px] right-[13px] cursor-pointer bg-[#E3E3E3] rounded-[8px] px-3 py-2 text-black font-outfit font-medium text-[15px] leading-[1.21em] tracking-[-0.02em] hover:bg-[#D3D3D3] transition-colors z-10"
            >
              View Reason
            </button>
          )}

          <div className="flex items-center gap-3">
            <img
              src={review?.client?.profile?.profilePicture || '/dummyUser.png'}
              alt={review?.client?.name || 'User'}
              className="h-12 w-12 rounded-full object-cover"
              loading="lazy"
              onError={e => {
                e.target.src = '/dummyUser.png';
              }}
            />
            <div>
              <p className="text-base font-normal text-[#474D57]">{review?.createdBy?.name}</p>
              <p className="text-sm font-normal text-[#6E737A]">
                {getSatisfactionLabel(review?.rating)}
              </p>
            </div>
          </div>

          <div className="mt-3">{renderStars(review?.rating)}</div>

          <p className="mt-4 text-[18px] font-medium text-[#212935]">{review?.title}</p>
          <p className="mt-2 text-sm font-normal text-[#474D57]">{review?.description}</p>

          <div className="mt-4 flex gap-3">
            <button
              disabled={isProcessing}
              onClick={handleReject}
              className="flex-1 bg-[#FCE5E5] text-[#EB0004] font-outfit font-normal text-base rounded-[14px] py-5 px-5 cursor-pointer hover:bg-[#FCD5D5] transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {isRejecting ? <Loader size={20} /> : 'Reject'}
            </button>
            <button
              disabled={isProcessing}
              onClick={handleResolveDispute}
              className="flex-1 bg-[#2CA860] text-white font-outfit font-normal text-base rounded-[14px] py-5 px-5 cursor-pointer hover:bg-[#259050] transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {isResolving ? <Loader size={20} /> : 'Resolve Dispute'}
            </button>
          </div>
        </div>

        {review?.dispute?.reason && (
          <ReasonForDispute reason={review?.dispute?.reason} isVisible={showReason} />
        )}
      </div>
    );
  }

  // Review Card with 3-dot menu for Dispute
  if (variant === 'withMenu') {
    return (
      <div
        className={`rounded-[17px] bg-[#F3F3F3] p-5 relative ${className} max-w-full!`}
        key={review?.id}
      >
        <div className="absolute top-1 right-0">
          <ActionMenu
            actions={[
              {
                id: 'dispute',
                label: 'Dispute',
                onClick: () => onDispute?.(review),
              },
            ]}
          />
        </div>
        <div className="flex items-center gap-3">
          <img
            src={review?.client?.profile?.profilePicture || '/dummyUser.png'}
            alt={review?.client?.name || 'User'}
            className="h-12 w-12 rounded-full object-cover"
            loading="lazy"
            onError={e => {
              e.target.src = '/dummyUser.png';
            }}
          />
          <div>
            <p className="text-base font-normal text-[#474D57]">{review?.createdBy?.name}</p>
            <p className="text-sm font-normal text-[#6E737A]">
              {getSatisfactionLabel(review?.rating)}
            </p>
            <p className="text-sm font-normal text-[#6E737A]">
              Date: {formatDate(review?.createdAt)}
            </p>
          </div>
        </div>
        <div className="mt-3">{renderStars(review?.rating)}</div>
        <p className="mt-4 text-[18px] font-medium text-[#212935]">{review?.title}</p>
        <p className="mt-2 text-sm font-normal text-[#474D57] max-w-[600px]!">
          {review?.description}
        </p>
      </div>
    );
  }

  // Normal Review Card
  return (
    <div className={`rounded-[17px] bg-[#F3F3F3] p-5 ${className}`} key={review?.id}>
      <div className="flex items-center gap-3">
        <img
          src={review?.client?.profile?.profilePicture || '/dummyUser.png'}
          alt={review?.client?.name || 'User'}
          className="h-12 w-12 rounded-full object-cover"
          onError={e => {
            e.target.src = '/dummyUser.png';
          }}
          loading="lazy"
        />
        <div>
          <p className="text-base font-normal text-[#474D57]">{review?.createdBy?.name}</p>
          <p className="text-sm font-normal text-[#6E737A]">
            {getSatisfactionLabel(review?.rating)}
          </p>
        </div>
      </div>
      <div className="mt-3">{renderStars(review?.rating)}</div>
      <p className="mt-4 text-[18px] font-medium text-[#212935]">{review?.title}</p>
      <p className="mt-2 text-sm font-normal text-[#474D57]">{review?.description}</p>
    </div>
  );
}

const ReasonForDispute = ({ reason, isVisible }) => {
  return (
    <div
      className={`overflow-hidden transition-all duration-500 ease-in-out ${
        isVisible ? 'max-h-[500px] opacity-100 mt-0' : 'max-h-0 opacity-0'
      }`}
    >
      <div className="bg-white rounded-b-[14px]">
        <div className="px-8 pt-6 pb-8">
          <h3 className="text-[#C70000] italic font-outfit font-semibold text-xs leading-[1.5em] mb-4">
            Reason for Dispute
          </h3>
          <p className="text-[#101010] font-outfit font-normal text-xs leading-[1.5em]">
            {reason || 'No reason provided'}{' '}
          </p>
        </div>
      </div>
    </div>
  );
};
