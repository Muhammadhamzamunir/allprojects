import React, { useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { yupResolver } from '@hookform/resolvers/yup';
import * as yup from 'yup';
import Modal from '../../../modules/atoms/modal';
import Button from '../../../modules/atoms/button';
import Input from '../../../modules/atoms/input';
import StarRating from './StarRating';
import Loader from '../../../modules/atoms/loader';

/**
 * Review validation schema
 */
const reviewSchema = yup.object({
  rating: yup
    .number()
    .min(1, 'Please select a rating')
    .max(5, 'Rating must be between 1 and 5')
    .required('Rating is required'),
  title: yup
    .string()
    .trim()
    .required('Review title is required')
    .min(3, 'Title must be at least 3 characters')
    .max(100, 'Title must be less than 100 characters'),
  description: yup
    .string()
    .trim()
    .required('Review message is required')
    .min(10, 'Review must be at least 10 characters')
    .max(1000, 'Review must be less than 1000 characters'),
});

/**
 * ReviewModal Component - Modal for submitting reviews
 * @param {boolean} open - Whether the modal is open
 * @param {function} onClose - Function to close the modal
 * @param {object} booking - Booking object with professional info
 * @param {function} onSubmitReview - Function to submit the review (should return a promise)
 * @param {boolean} isLoading - Loading state
 */
export default function ReviewModal({ 
  open, 
  onClose, 
  booking,
  onSubmitReview,
  isLoading = false 
}) {
  const {
    register,
    handleSubmit,
    formState: { errors },
    setValue,
    watch,
    reset,
  } = useForm({
    resolver: yupResolver(reviewSchema),
    defaultValues: {
      rating: 0,
      title: '',
      description: '',
    },
  });

  const rating = watch('rating');

  // Reset form when modal closes
  useEffect(() => {
    if (!open) {
      reset({
        rating: 0,
        title: '',
        description: '',
      });
    }
  }, [open, reset]);

  const handleFormSubmit = async (data) => {
    if (!onSubmitReview) return;

    try {
      // Pass bookingId in the body along with other review data
      await onSubmitReview({
        bookingId: booking?._id,
        professionalId: booking?.professional?._id,
        rating: data.rating,
        title: data.title.trim(),
        description: data.description.trim(),
      });
      // Only reset and close if successful (handled by parent component)
    } catch (error) {
      // Error handling is done in the parent component
      // Don't close modal on error - re-throw so parent knows it failed
      throw error;
    }
  };

  const handleClose = () => {
    reset({
      rating: 0,
      title: '',
      description: '',
    });
    onClose();
  };

  return (
    <Modal
      open={open}
      onClose={handleClose}
      title="Rate Your Experience"
      description={`How was your experience with ${booking?.professional?.name || 'the professional'}?`}
      maxWidth="600px"
    >
      <form onSubmit={handleSubmit(handleFormSubmit)} className="flex flex-col gap-6">
        {/* Professional Info */}
        <div className="flex items-center gap-3 p-4 bg-[#F3F3F3] rounded-[10px]">
          <img
            src={booking?.professional?.profile?.profilePicture || '/dummyUser.png'}
            alt={booking?.professional?.name}
            className="w-12 h-12 rounded-full object-cover"
          />
          <div>
            <p className="font-outfit font-semibold text-[#1C1C1C] text-base">
              {booking?.professional?.name}
            </p>
            <p className="font-outfit font-normal text-[#565c69] text-sm">
              Professional
            </p>
          </div>
        </div>

        {/* Star Rating */}
        <div className="flex flex-col gap-2">
          <label className="font-outfit font-medium text-[#1C1C1C] text-sm">
            Rating <span className="text-red-500">*</span>
          </label>
          <StarRating 
            rating={rating} 
            onRatingChange={(value) => setValue('rating', value, { shouldValidate: true })}
            interactive={true}
            size="lg"
          />
          {errors.rating && (
            <p className="text-red-500 text-xs mt-1">{errors.rating.message}</p>
          )}
        </div>

        {/* Review Title */}
        <Input
          variant="outline"
          label="Review Title"
          placeholder="Give your review a title"
          {...register('title')}
          error={!!errors.title}
          errorMessage={errors.title?.message}
          className="w-full"
        />

        {/* Review Message */}
        <div className="flex flex-col gap-2">
          <label className="font-outfit font-medium text-[#1C1C1C] text-sm">
            Your Review <span className="text-red-500">*</span>
          </label>
          <textarea
            {...register('description')}
            placeholder="Share your experience..."
            rows={5}
            className={`w-full px-4 py-3 border rounded-[10px] font-outfit font-normal text-sm text-[#1C1C1C] placeholder-[#9CA3AF] focus:outline-none focus:ring-2 resize-none ${
              errors.description 
                ? 'border-red-500 focus:ring-red-500' 
                : 'border-[#E4E4E4] focus:ring-[#004D4D]'
            }`}
          />
          {errors.description && (
            <p className="text-red-500 text-xs mt-1">{errors.description.message}</p>
          )}
        </div>

        {/* Action Buttons */}
        <div className="flex gap-3 justify-end">
          <Button
            type="button"
            variant="outline"
            onClick={handleClose}
            disabled={isLoading}
          >
            Cancel
          </Button>
          <Button
            type="submit"
            size="xl"
            variant="secondary"
            disabled={isLoading}
          >
            {isLoading ? (
              <span className="flex items-center gap-2">
                <Loader size={16} color="#fff" />
                Submitting...
              </span>
            ) : (
              'Submit Review'
            )}
          </Button>
        </div>
      </form>
    </Modal>
  );
}
