import ReviewCard from '../../../modules/atoms/reviewCard';
import Button from '../../../modules/atoms/button';

export default function Reviews({ reviews = [] }) {
  return (
    <div>
      <h2 className="text-[#2E2E2E] font-bold text-[24px] font-outfit mb-6">Reviews</h2>
      {reviews?.length > 0 ? (
        <>
          <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
            {reviews?.slice(0, 4).map((review, key) => (
              <div key={key}>
                <ReviewCard review={review} />
              </div>
            ))}
          </div>
          {reviews?.length > 4 && (
            <div className="flex justify-center items-center mt-6">
              <Button variant="secondary" size="sm" className="px-4 py-2">
                Load more
              </Button>
            </div>
          )}
        </>
      ) : (
        <div className="text-center py-10 text-[#1C1C1C] font-outfit font-normal rounded-[14px] border border-[#E4E4E4] bg-white">
          No reviews found
        </div>
      )}
    </div>
  );
}
