import React from 'react';
import Badge from '../../modules/atoms/badge';
import BadgeInsideBadge from '../../modules/molecules/badgeInsideBadge';
import VerifiedIcon from '../svgIcons/verifiedIccon';
import GoldStar from '../svgIcons/goldStar';

const ProfileCard = ({
  professional = {},
  imageUrl = '',
  name = 'Jane Doe',
  avalibilty = 'Available in',
  location = 'Nigeria',
  professionInnerWidth,
  ratingValue = 4.8,
  ratingCount = 120,
  tags = [''],
  onCardClick,
  className = '',
}) => {
  const handleRootClick = () => {
    if (typeof onCardClick === 'function') onCardClick();
  };
  const formattedRatingCount = (() => {
    const n = Number(ratingCount);
    return Number.isNaN(n) ? ratingCount : n.toLocaleString();
  })();
  const firstName = (() => {
    const parts = String(name || '')
      .trim()
      .split(/\s+/);
    return parts[0] || '';
  })();
  return (
    <div
      className={`w-full  bg-[#F3F3F3] rounded-[20px] overflow-hidden border border-transparent hover:shadow-lg transition-shadow duration-200 cursor-pointer ${className}`}
      role="button"
      tabIndex={0}
      onClick={handleRootClick}
      onKeyDown={e => {
        if (e.key === 'Enter' || e.key === ' ') handleRootClick();
      }}
    >
      <div className="relative w-full h-[250px] bg-[#F5F5F5]">
        <img
          src={imageUrl}
          alt={`${name} profile`}
          className="w-full h-full object-cover"
          loading="lazy"
        />

        <div className="absolute top-3 right-2">
          <BadgeInsideBadge
            outerText={avalibilty}
            innerText={location}
            outerVariant="secondary"
            innerVariant="primary"
            innerWidth={professionInnerWidth}
          />
        </div>
      </div>

      <div className="p-4 flex flex-col gap-3">
        <div className="flex flex-col items-start justify-between gap-1">
          <p className="text-[#1C1C1C] font-bold text-[25.85px] leading-[1.2] truncate">
            {firstName}
            <span className="inline-flex items-center">
              <VerifiedIcon />{' '}
            </span>
          </p>
          <div className="flex items-center gap-1 flex-wrap">
            <span className="text-[#1C1C1C] text-[15.39px] font-normal  inline-flex items-center gap-1">
              {' '}
              {Number(ratingValue).toFixed(1)} <GoldStar />{' '}
            </span>
            <span className="text-[#000000] font-normal text-[15.39px]">
              ({formattedRatingCount})
            </span>
          </div>
        </div>

        {Array.isArray(tags) && tags.length > 0 && (
          <div className="flex flex-wrap gap-2">
            {tags.map((tag, index) => (
              <Badge key={`${tag}-${index}`} variant="secondary">
                {tag}
              </Badge>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};

export default ProfileCard;
