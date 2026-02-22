import React, { useState, useEffect } from 'react';
import GoldStar from '../../svgIcons/goldStar';
export default function FiltersSidebar({ filters, onFilterChange }) {
  const [sortBy, setSortBy] = useState(filters?.sortBy);
  const [quickFilters, setQuickFilters] = useState(filters?.quickFilters || { topRated: false, nearestToMe: false, availableToday: false, });
  const [selectedRating, setSelectedRating] = useState(filters?.selectedRating || null);
  const quickFiltersOptions = [
    { value: 'topRated', label: 'Top Rated' },
    { value: 'nearestToMe', label: 'Nearest to Me (0km - 15km)' }, 
    { value: 'availableToday', label: 'Available Today' },
    {value: 'favorite', label: 'Favorite' },
  ];

  const sortByOptions = [
    { value: 'nameAscending', label: 'Name A-Z' }, 
    { value: 'nameDescending', label: 'Name Z-A' }, 
    { value: 'ratingAscending', label: 'Rating Low to High' }, 
    { value: 'ratingDescending', label: 'Rating High to Low' }, 
  ];

  const ratingFilters = [
    { value: '5.0' },
    { value: '4.0' },
    { value: '3.0' },
    { value: '2.0' },
    { value: '1.0' },
  ];
  useEffect(() => {
    setSortBy(filters?.sortBy || null);
    setQuickFilters(filters?.quickFilters || { topRated: false, nearestToMe: false, availableToday: false });
    setSelectedRating(filters?.selectedRating || null);
  }, [filters]);

  const handleSortByChange = value => {
    setSortBy(value);
    onFilterChange?.({ sortBy: value, quickFilters, selectedRating });
  };

  const handleQuickFilterChange = key => {
    const updated = { ...quickFilters, [key]: !quickFilters[key] };
    setQuickFilters(updated);
    onFilterChange?.({ sortBy, quickFilters: updated, selectedRating });
  };

  const handleRatingClick = ratingValue => {
    const newSelectedRating = selectedRating === ratingValue ? null : ratingValue;
    setSelectedRating(newSelectedRating);
    onFilterChange?.({ sortBy, quickFilters, selectedRating: newSelectedRating });
  };

  const handleClearSortBy = () => {
    setSortBy(null);
    onFilterChange?.({ sortBy: null, quickFilters, selectedRating });
  };

  const handleClearQuickFilters = () => {
    const clearedQuickFilters = {
      topRated: false,
      nearestToMe: false,
      availableToday: false,
    };
    setQuickFilters(clearedQuickFilters);
    setSelectedRating(null);
    onFilterChange?.({ sortBy, quickFilters: clearedQuickFilters, selectedRating: null });
  };


  return (
    <div className="bg-[#FAFAFA] border-2 border-solid border-[#E4E4E4] rounded-[18px] p-[34px] w-full lg:w-[269px] lg:sticky lg:top-24 lg:self-start lg:overflow-y-auto">
      <div className="flex flex-col gap-[28px]">
        <h2 className="text-[#2E2E2E] font-semibold text-[24px] tracking-[-0.48px] font-outfit leading-normal">
          Filters
        </h2>

        {/* Sort By */}
        <div className="flex flex-col gap-[8px]">
         <div className="flex items-center justify-between">
         <p className="text-[#818181] text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal">
            Sort By
          </p>
          {!!sortBy && (
            <button 
              onClick={handleClearSortBy}
              className="text-[#004D4D] cursor-pointer text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal hover:underline"
            >
              Clear
            </button>
          )}
         </div>
          <div className="flex flex-col gap-3">
            {sortByOptions.map(option => (
              <label key={option.value} className="flex items-center gap-[6px] cursor-pointer">
                <div className="relative w-[16px] h-[16px] shrink-0">
                  <input
                    type="radio"
                    name="sortByOptions"
                    value={option.value}
                    checked={sortBy === option.value}
                    onChange={e => handleSortByChange(e.target.value)}
                    className="absolute opacity-0 w-full h-full cursor-pointer"
                  />
                  <div
                    className={`absolute inset-0 rounded-full flex items-center justify-center ${
                      sortBy === option.value
                        ? 'bg-[#004D4D]'
                        : 'bg-transparent border-[1.13px] border-[#49454F]'
                    }`}
                  >
                    {sortBy === option.value && (
                      <div className="w-[6px] h-[6px] rounded-full bg-white" />
                    )}
                  </div>
                </div>
                <span className="text-[#2E2E2E] text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal">
                  {option.label}
                </span>
              </label>
            ))}
          </div>
        </div>

        {/* Quick Filters */}
        <div className="flex flex-col gap-3">
          <div className="flex items-center justify-between">
          <p className="text-[#818181] text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal">
            Quick Filters
          </p>
          {(Object.values(quickFilters).some(v => v === true) || !!selectedRating) && (
            <button 
              onClick={handleClearQuickFilters}
              className="text-[#004D4D] cursor-pointer text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal hover:underline"
            >
              Clear All
            </button>
          )}
          </div>
          <div className="flex flex-col gap-3">
            {quickFiltersOptions.map(option => (
              <label key={option.value} className="flex items-center gap-[6px] cursor-pointer">
                <div className="relative w-[11px] h-[11px] shrink-0">
                  <input
                    type="checkbox"
                    checked={quickFilters[option.value]}
                    onChange={() => handleQuickFilterChange(option.value)}
                    className="absolute opacity-0 w-full h-full cursor-pointer"
                  />
                  <div
                    className={`absolute inset-0 rounded-[2px] flex items-center justify-center ${
                      quickFilters[option.value]
                        ? 'bg-[#004D4D]'
                        : 'bg-transparent border-[1.13px] border-[#49454F]'
                    }`}
                  >
                    {quickFilters[option.value] && (
                      <svg
                        className="w-[8px] h-[8px]"
                        viewBox="0 0 10 8"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M1 4L3.5 6.5L9 1"
                          stroke="white"
                          strokeWidth="1.5"
                          strokeLinecap="round"
                          strokeLinejoin="round"
                        />
                      </svg>
                    )}
                  </div>
                </div>
                <span className="text-[#2E2E2E] text-[13.079px] tracking-[-0.2616px] font-outfit font-normal leading-normal">
                  {option.label}
                </span>
              </label>
            ))}

            {/* Rating Filters - Radio button behavior */}
            <div className="flex flex-wrap gap-3 px-0 py-3">
              {ratingFilters.map(rating => (
                <div
                  key={rating.value}
                  onClick={() => handleRatingClick(rating.value)}
                  className={`bg-[#F2F2F2] flex items-center gap-[0.632px] px-[5.74px] py-[4.1px] rounded-[4.92px] cursor-pointer ${
                    selectedRating === rating.value ? 'ring-2 ring-[#004D4D]' : ''
                  }`}
                >
                  <span className="text-black text-[12.639px] tracking-[-1.0111px] font-outfit font-normal leading-[95.84%]">
                    {rating.value}
                  </span>
                   <GoldStar className="text-[#F8B602] ml-1" />
                </div>
              ))}
            </div>
          </div>
        </div>


      </div>
    </div>
  );
}
