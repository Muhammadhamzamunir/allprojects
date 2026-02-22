import React, { useState, useMemo, useEffect } from 'react';
import VerifiedIcon from '../../components/svgIcons/verifiedIccon';
import Location from '../../components/svgIcons/location';
import ChevronDown from '../../components/svgIcons/chevronDown';
import Share from '../../components/svgIcons/share';
import { HeartSimple } from '../../components/svgIcons/heart';
import { useAddFavoriteMutation, useRemoveFavoriteMutation } from '../../store/api/client/favorites';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../store/slices/authSlice';

const ProfessionalProfileCard = ({ data = {}, showToggle = false, isClient = false }) => {
  const user = useSelector(selectCurrentUser);
  const [addFavorite, { isLoading: isAddingFavorite }] = useAddFavoriteMutation();
  const [removeFavorite, { isLoading: isRemovingFavorite }] = useRemoveFavoriteMutation();
  const [isFavorite, setIsFavorite] = useState(data?.isFavorite || false);
  const [scheduleOpen, setScheduleOpen] = useState(true);
  
  const isLoading = isAddingFavorite || isRemovingFavorite;

  useEffect(() => {
    setIsFavorite(data?.isFavorite || false);
  }, [data?.isFavorite]);

  const isWorkingDay = useMemo(() => {
    return data?.profile?.workingHours?.find(
      entry =>
        entry.day.toLowerCase() ===
          new Date().toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase() && entry.isOpen
    );
  }, [data?.profile?.workingHours]);

  const handleShare = (e) => {
    e.stopPropagation();
    if (navigator.share) {
      navigator.share({
        title: data?.name,
        text: `Check out ${data?.name} on Pamper Pro`,
        url: window.location.href,
      }).catch(err => console.log('Error sharing', err));
    } else {
      // Fallback: copy to clipboard
      navigator.clipboard.writeText(window.location.href);
    }
  };

  const handleFavorite = async (e) => {
    e.stopPropagation();
    e.preventDefault();

    if (isLoading) return;

    try {
      if (isFavorite) {
        await removeFavorite({ id: user?._id, professionalId: data?._id }).unwrap();
        setIsFavorite(false);
      } else {
        await addFavorite({ id: user?._id, professionalId: data?._id }).unwrap();
        setIsFavorite(true);
      }
    } catch (error) {
      console.error('Failed to update favorite:', error);
    }
  };

  return (
    <div
      className={`w-full max-w-full h-full rounded-[28px] bg-[#F3F3F3] md:p-6 p-4 font-outfit ${data?.className}`}
    >
      <div className="flex items-center gap-4">
        <img
          src={data?.profile?.profilePicture || '/dummyUser.png'}
          alt={data?.name}
          className="h-20 w-20 rounded-full object-cover"
          loading="lazy"
          onError={(e) => {
            e.target.src = 'dummyUser.png';
          }}
        />

        <div className="flex flex-col flex-1">
          <div className="flex flex-1 items-center gap-2">
            <h3 className="md:text-[34px] text-[24px] flex-1 leading-[-1.2] font-medium text-[#2E2E2E]">
              {data?.name}
              {data?.kycVerified && (
                <span aria-label="Verified professional" className="text-[#4C78FF] inline-flex items-center ml-2 align-middle">
                  <VerifiedIcon />
                </span>
              )}
            </h3>
          </div>
          {isClient && (
            <div className="flex items-center gap-4 mt-2">
              <button
                onClick={handleShare}
                className="flex items-center gap-1.5 text-[#004C4C] hover:text-[#003D3D] transition-colors underline decoration-solid underline-offset-2"
              >
                <Share className="w-4 h-4" />
                <span className="text-sm font-normal font-outfit">Share</span>
              </button>
              <button
                onClick={handleFavorite}
                disabled={isLoading}
                className={`flex items-center gap-1.5 text-[#004C4C] transition-colors underline decoration-solid underline-offset-2 ${
                  isLoading 
                    ? 'opacity-50 cursor-not-allowed' 
                    : 'hover:text-[#003D3D] cursor-pointer'
                }`}
              >
                <HeartSimple 
                  className="w-4 h-4" 
                  fill={isFavorite ? '#DF0000' : 'none'}
                  stroke={isFavorite ? '#DF0000' : '#004C4C'}
                />
                <span className="text-sm font-normal font-outfit">Save</span>
              </button>
            </div>
          )}
        </div>
      </div>

      {data?.categories?.length > 0 && (
        <div className="mt-5 flex flex-wrap gap-3">
          {data?.categories?.map((category, index) => (
            <span
              key={`${category}-${index}`}
              className="rounded-full bg-[#DDE6E6] px-3 sm:px-4 md:px-5 py-1.5 sm:py-2 text-sm font-normal text-[#004C4C]"
            >
              {category?.name}
            </span>
          ))}
        </div>
      )}

      <div className="my-5 h-px w-full bg-[#D7DBE0]" />

      <div className="flex items-center justify-between gap-3 text-sm font-medium text-[#1F2333]">
        <div className="flex items-center gap-3">
          <span
            className="inline-block h-2.5 w-2.5 rounded-full"
            style={{ backgroundColor: isWorkingDay ? '#24C26A' : '#FF0000' }}
          />
          <span className="text-[16px] leading-[-1.2] font-normal text-[#1C1C1C]">
            {isWorkingDay
              ? isWorkingDay.day +
                ' ' +
                data.profile.workingHours.find(
                  entry =>
                    entry.day.toLowerCase() ===
                      new Date().toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase() &&
                    entry.isOpen
                ).openingTime +
                ' - ' +
                data.profile.workingHours.find(
                  entry =>
                    entry.day.toLowerCase() ===
                      new Date().toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase() &&
                    entry.isOpen
                ).closingTime
              : 'Closed'}
          </span>
        </div>

        {showToggle && (
          <button
            type="button"
            onClick={() => {
              setScheduleOpen(prev => !prev);
              if (typeof data?.onToggle === 'function') data?.onToggle();
            }}
            aria-label="Toggle schedule details"
            className="rounded-full p-1 hover:bg-white/40 cursor-pointer"
          >
            <ChevronDown />
          </button>
        )}
      </div>

      {scheduleOpen &&
        Array.isArray(data?.profile?.workingHours) &&
        data?.profile?.workingHours?.length > 0 && (
          <div className="mt-4 rounded-2xl bg-white/60 p-4 text-sm text-[#1C1C1C]">
            <p className="mb-3 text-xs font-semibold uppercase tracking-[0.3em] text-[#8F8F8F]">
              Weekly Schedule
            </p>
            <ul className="space-y-2">
              {data?.profile?.workingHours?.map(entry => (
                <li
                  key={`${entry.day}-${entry.hours}`}
                  className="flex items-center justify-between gap-4 text-[14px]"
                >
                  <span className="font-medium text-[#1F2333]">{entry.day}</span>
                  <span className="text-[#555D63]">
                    {entry.isOpen ? `${entry.openingTime} - ${entry.closingTime}` : 'Closed'}
                  </span>
                </li>
              ))}
            </ul>
          </div>
        )}

      <div className="mt-4 inline-flex items-start  gap-2 text-sm text-[#1F2333]">
        <Location className="h-5 w-5 -ml-1 shrink-0 mt-1 text-[#1F2333]" />
        <span className="text-[16px] leading-[-1.2] font-normal text-[#1C1C1C]">
          {data?.profile?.location?.address}
        </span>
      </div>
    </div>
  );
};

export default ProfessionalProfileCard;
