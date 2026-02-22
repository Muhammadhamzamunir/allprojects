import GoldStar from '../../svgIcons/goldStar';

export default function Rating({ rating = {} }) {
  return (
    <div>
      <div className="flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-3 sm:gap-4 md:gap-6 rounded-[10px] sm:rounded-[14px] border border-[#E4E4E4] px-3 sm:px-4 md:px-6 py-3 sm:py-4 md:py-5 bg-white">
        <div className="flex items-center gap-2 sm:gap-3 md:gap-4 flex-1 min-w-0">
          <div className="flex flex-col items-center justify-center shrink-0">
            <p className="text-xl sm:text-2xl md:text-[28px] font-semibold text-[#1C1C1C]">{rating?.averageRating || 0}</p>
            <div className="flex items-center justify-center gap-0.5 sm:gap-1 text-[#FFB546]">
              {Array.from({ length: Math.floor(rating?.averageRating || 0) }).map((_, idx) => (
                <GoldStar className="text-black fill-black w-3 h-3 sm:w-4 sm:h-4 md:w-5 md:h-5" key={`star-${idx}`} />
              ))}
            </div>
          </div>
          <div className="text-xs sm:text-sm text-[#4C5864] max-w-full sm:max-w-md min-w-0">
            <p className="font-medium w-full text-[#2E2E2E] text-sm sm:text-base md:text-[20px] leading-[1.2] wrap-break-word">
              {rating?.title ||
                'One of the most loved Professional on Pamperpro, According to Guests'}
            </p>
          </div>
        </div>
        <div className="w-full sm:w-auto sm:ml-auto text-center sm:text-right">
          <p className="text-xl sm:text-2xl md:text-[28px] font-semibold text-[#1C1C1C]">{rating?.totalReviews || 0}</p>
          <p className="text-xs sm:text-sm text-[#2E2E2E]">Reviews</p>
        </div>
      </div>
    </div>
  );
}
