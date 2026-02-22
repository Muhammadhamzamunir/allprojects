import GoldStar from '../../svgIcons/goldStar';
export default function Ratting({ rating }) {
  return (
    <div className="flex flex-wrap items-center gap-6 rounded-[14px] border border-[#E4E4E4] px-6 py-5 right-0">
      <div className="flex items-center gap-4">
        <div className="flex flex-col items-center justify-center">
          <p className="text-[28px] font-semibold text-[#1C1C1C]">{rating?.averageRating}</p>
          <div className="flex items-center justify-center gap-1 text-[#FFB546]">
            {Array.from({ length: Math.floor(rating?.averageRating) }).map((_, idx) => (
              <GoldStar className=" text-black! fill-black! " key={`star-${idx}`} />
            ))}
          </div>
        </div>
        <div className="text-sm text-[#4C5864] max-w-md">
          <p className="font-medium w-full text-[#2E2E2E] text-[20px] leading-[1.2]">
            {rating?.title ||
              'One of the most loved Professional on Pamperpro, According to Guests'}
          </p>
        </div>
      </div>
      <div className="ml-auto text-center">
        <p className="text-[28px] font-semibold text-[#1C1C1C]">{rating?.totalReviews}</p>
        <p className="text-sm text-[#2E2E2E]">Reviews</p>
      </div>
    </div>
  );
}
