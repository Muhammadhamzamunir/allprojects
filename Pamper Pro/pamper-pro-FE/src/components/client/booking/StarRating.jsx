import React from 'react';
import GoldStar from '../../../components/svgIcons/goldStar';

/**
 * StarRating Component - Interactive star rating input
 * @param {number} rating - Current rating value (0-5)
 * @param {function} onRatingChange - Callback when rating changes
 * @param {boolean} interactive - Whether the rating is interactive (default: true)
 * @param {string} size - Size of stars: 'sm', 'md', 'lg'
 */
export default function StarRating({ 
  rating = 0, 
  onRatingChange, 
  interactive = true,
  size = 'md' 
}) {
  const sizeClasses = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
  };

  const handleStarClick = (value) => {
    if (interactive && onRatingChange) {
      onRatingChange(value);
    }
  };

  const handleStarHover = (value) => {
    if (interactive) {
      // Optional: Add hover state if needed
    }
  };

  return (
    <div className="flex items-center gap-1">
      {[1, 2, 3, 4, 5].map((starValue) => (
        <button
          key={starValue}
          type="button"
          onClick={() => handleStarClick(starValue)}
          onMouseEnter={() => handleStarHover(starValue)}
          className={interactive ? 'cursor-pointer hover:opacity-80 transition-opacity' : 'cursor-default'}
          disabled={!interactive}
        >
          <GoldStar
            className={`${sizeClasses[size]} ${
              starValue <= rating
                ? 'text-[#FFB546] fill-[#FFB546]'
                : 'text-gray-300 fill-gray-300'
            }`}
          />
        </button>
      ))}
    </div>
  );
}

