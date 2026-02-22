import { useParams, Link } from 'react-router-dom';
import { useState } from 'react';
import ClientProfileCard from '../../modules/molecules/clientProfileCard';
import ReviewCard from '../../modules/atoms/reviewCard';
import { useGetAdminProfessionalWithDisputedReviewsByIdQuery } from '../../store/api/admin/professionalApi';
import { useResolveDisputeMutation } from '../../store/api/admin/reviewsApi';
import { useMemo } from 'react';
import Loader from '../../modules/atoms/loader';

export default function DisputedReviews() {
  const { id } = useParams();
  const {
    data: professionalWithDisputedReviewsById,
    isFetching: isFetchingProfessionalWithDisputedReviewsById,
  } = useGetAdminProfessionalWithDisputedReviewsByIdQuery(id);
  const professional = useMemo(
    () => professionalWithDisputedReviewsById?.data,
    [professionalWithDisputedReviewsById?.data]
  );
  const [resolveDispute, { isLoading: isResolvingDispute }] = useResolveDisputeMutation();
  const [processingReviewId, setProcessingReviewId] = useState(null);
  const [processingAction, setProcessingAction] = useState(null); // 'reject' or 'resolve'

  const handleReject = review => {
    setProcessingReviewId(review._id);
    setProcessingAction('reject');
    resolveDispute({ reviewId: review._id, resolution: 'rejected' }).finally(() => {
      setProcessingReviewId(null);
      setProcessingAction(null);
    });
  };

  const handleResolveDispute = review => {
    setProcessingReviewId(review._id);
    setProcessingAction('resolve');
    resolveDispute({ reviewId: review._id, resolution: 'approved' }).finally(() => {
      setProcessingReviewId(null);
      setProcessingAction(null);
    });
  };
  if (isFetchingProfessionalWithDisputedReviewsById) {
    return (
      <div className="flex items-center justify-center p-12">
        <Loader size={40} />
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div className="col-span-1 lg:col-span-8">
          <ClientProfileCard type="professional" data={professional} />
        </div>

        <div className="col-span-1 lg:col-span-4">
          <Link to={`/admin/user-management/professional/${professional?._id}`}>
            <div className="w-full rounded-[28px] h-full bg-primary bg-[#AD971F] text-white flex items-center justify-center p-4 text-center text-5xl">
              View Profile
            </div>
          </Link>
        </div>
      </div>

      <div className="rounded-[28px] bg-[#E6EDED] p-6">
        <h2 className="text-black text-[28px] font-medium font-outfit leading-[1.21em] tracking-[-0.02em] mb-6">
          Disputed Reviews
        </h2>
        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
          {professional?.disputedReviews.length > 0 ? (
            professional?.disputedReviews?.map(review => (
              <ReviewCard
                key={review.id}
                review={review}
                variant="disputed"
                onReject={handleReject}
                onResolveDispute={handleResolveDispute}
                isProcessing={processingReviewId === review._id}
                processingAction={processingAction}
              />
            ))
          ) : (
            <div className="text-center col-span-full bg-white p-12 rounded-[14px] font-semibold text-[#0A2E2E]">
              No disputed reviews found
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
