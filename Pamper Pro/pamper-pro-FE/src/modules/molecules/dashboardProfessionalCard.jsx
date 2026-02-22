import React, { useState, useEffect } from 'react';
import Badge from '../atoms/badge';
import BadgeInsideBadge from './badgeInsideBadge';
import VerifiedIcon from '../../components/svgIcons/verifiedIccon';
import GoldStar from '../../components/svgIcons/goldStar';
import { HeartSimple } from '../../components/svgIcons/heart';
import { useAddFavoriteMutation, useRemoveFavoriteMutation } from '../../store/api/client/favorites';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../store/slices/authSlice';

const DashboardProfessionalCard = ({ professional = {}, onCardClick, className = '' }) => {
  const user = useSelector(selectCurrentUser);
  const [addFavorite, { isLoading: isAddingFavorite }] = useAddFavoriteMutation();
  const [removeFavorite, { isLoading: isRemovingFavorite }] = useRemoveFavoriteMutation();
  const [isFavorite, setIsFavorite] = useState(professional?.isFavorite || false);

  const isLoading = isAddingFavorite || isRemovingFavorite;

  useEffect(() => {
    setIsFavorite(professional?.isFavorite || false);
  }, [professional?.isFavorite]);

  const handleRootClick = () => {
    if (typeof onCardClick === 'function') onCardClick();
  };

  const handleFavorite = async (e) => {
    e.stopPropagation();
    e.preventDefault();

    if (isLoading) return; 

    try {
      if (isFavorite) {
        await removeFavorite({ id: user?._id, professionalId: professional?._id }).unwrap();
        setIsFavorite(false);
      } else {
        await addFavorite({ id: user?._id, professionalId: professional?._id }).unwrap();
        setIsFavorite(true);
      }
    } catch (error) {
      console.error('Failed to update favorite:', error);
    }
  };

  return (
    <div
      className={`w-full bg-[#F3F3F3] rounded-[20px] overflow-hidden border border-transparent  transition-shadow duration-200 cursor-pointer ${className}`}
      role="button"
      tabIndex={0}
      onClick={handleRootClick}
      onKeyDown={e => {
        if (e.key === 'Enter' || e.key === ' ') handleRootClick();
      }}
    >
      <div className="relative w-full h-[250px] bg-[#F5F5F5]">
        <img
          src={professional?.profile?.profilePicture || '/dummyUser.png'}
          alt={`${professional?.name} profile`}
          className="w-full h-full object-cover"
          loading="lazy"
          onError={e => {
            e.target.src = '/dummyUser.png';
          }}
        />

        <div className="absolute top-3 px-3 flex items-center justify-between w-full">
          <button 
            onClick={handleFavorite} 
            disabled={isLoading}
            className={`flex items-center gap-2 bg-white rounded-full p-2 transition-all ${
              isLoading 
                ? 'cursor-not-allowed opacity-50' 
                : 'cursor-pointer hover:bg-gray-50 opacity-100'
            }`}
          >
            <HeartSimple 
              className="w-5 h-5" 
              fill={isFavorite ? '#DF0000' : 'none'}
              stroke={isFavorite ? '#DF0000' : '#004D4D'}
            />
          </button>
          <BadgeInsideBadge
            outerText="Available in"
            innerText={professional?.profile?.location?.address || 'N/A'}
            outerVariant="secondary"
            innerVariant="primary"
            innerWidth={120}
            innerClassName="max-w-[120px]"
          />
        </div>
      </div>

      <div className="p-4 flex flex-col gap-3">
        <div className="flex flex-col items-start justify-between gap-1">
          <p className="text-[#1C1C1C] font-bold text-[25.85px] leading-[1.2] truncate">
            {professional?.name}
            {professional?.kycVerified && (
              <span className="inline-flex items-center">
                <VerifiedIcon />{' '}
              </span>
            )}
          </p>
          <div className="flex items-center gap-1 flex-wrap">
            <span className="text-[#1C1C1C] text-[15.39px] font-normal inline-flex items-center gap-1">
              {Number(professional?.averageRating || 0).toFixed(1)}{' '}
              <GoldStar className="text-[#AD971F] w-3 h-3" />{' '}
            </span>
            <span className="text-[#000000] font-normal text-[15.39px]">
              ({professional?.totalReviews})
            </span>
          </div>
        </div>

        {Array.isArray(professional?.speciality) && professional?.speciality.length > 0 && (
          <div className="flex flex-wrap gap-2">
            {professional?.speciality.slice(0, 3).map((tag, index) => (
              <Badge
                className="text-[#000000] bg-[#FFFFFF] text-sm! font-normal p-3!"
                key={`${tag}-${index}`}
                variant="secondary"
              >
                {tag?.name}
              </Badge>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};

export default DashboardProfessionalCard;
