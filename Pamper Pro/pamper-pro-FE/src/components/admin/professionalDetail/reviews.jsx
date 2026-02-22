import ReviewCard from '../../../modules/atoms/reviewCard';
import Button from '../../../modules/atoms/button';
export default function Reviews({ reviews }) {
  return (
    <div>
      <h1 className="text-2xl font-outfit font-bold text-[#2E2E2E]">Reviews</h1>
      {reviews?.length > 0 ? (
        <>
          <div className="grid grid-cols-1 gap-4 md:grid-cols-2 mt-3">
            {reviews?.slice(0, 4).map((review, key) => (
              <div key={key}>
                <ReviewCard review={review} />
              </div>
            ))}
          </div>
          <div className="flex justify-center items-center">
            {reviews?.slice(0, 4).length < reviews?.length && (
              <Button variant="secondary" size="sm" className="mt-5 inline-block! px-4 py-2">
                Load more
              </Button>
            )}
          </div>
        </>
      ) : (
        <div className="text-center mt-6 font-semibold text-[#0A2E2E] rounded-[14px] border border-[#E4E4E4] bg-white px-5 py-4">
          No reviews found
        </div>
      )}
    </div>
  );
}
