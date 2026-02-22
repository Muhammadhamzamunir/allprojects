import React, { useState } from 'react';
import { formatPrice } from '../../../utils/currencyUtils';
import PaymentStatusBadge from './PaymentStatusBadge';
import BookingStatusBadge from '../../professional/bookingItems/BookingStatusBadge';
import { isPaymentSucceeded } from '../../../utils/paymentStatusUtils';
import { useCreateCheckoutSessionMutation } from '../../../store/api/client/paymentApi';
import { useMarkBookingCompleteMutation, useSubmitReviewMutation } from '../../../store/api/client/bookingApi';
import ReviewModal from './ReviewModal';
import StarRating from './StarRating';
import Loader from '../../../modules/atoms/loader';

export default function BookingCard({ booking, onCancel, onBookingClick, onProceedPayment }) {
  const cancelledStatuses = ['cancelled', 'cancelled_by_client', 'cancelled_by_professional', 'cancelled_by_system', 'cancelled_by_admin'];
  const isCancelled = cancelledStatuses.includes(booking?.status);
  const paymentSucceeded = isPaymentSucceeded(booking?.paymentStatus);
  const isCompletedByProfessional = booking?.status === 'completed_by_professional';
  const isCompleted = booking?.status === 'completed';
  const hasReview = booking?.hasReview;
  
  const [createCheckoutSession, { isLoading: isCreatingCheckoutSession }] = useCreateCheckoutSessionMutation();
  const [markBookingComplete, { isLoading: isMarkingComplete }] = useMarkBookingCompleteMutation();
  const [submitReview, { isLoading: isSubmittingReview }] = useSubmitReviewMutation();
  const [showReviewModal, setShowReviewModal] = useState(false);

  const handleCardClick = () => {
    if (onBookingClick && !isCancelled) {
      onBookingClick(booking);
    }
  };

  const handleProceedPaymentClick = (e) => {
    e.stopPropagation();
    if (onProceedPayment) {
      onProceedPayment(booking);
    }
  };

  const formatTimeRange = (startTime, endTime, date) => {
    if (!startTime || !endTime || !date) return '';
    return `${formatDate(date)} ${startTime} To ${endTime}`;
  };
  const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
  };

  const proceedPayment = async (event, id) => {
    event.preventDefault();
    event.stopPropagation();
      createCheckoutSession({bookingId: id}).unwrap().then((response)=>{
        window.location.href = response?.checkoutUrl
      }).catch((error)=>{
        console.error('Error creating checkout session:', error);
      });
  };

  const handleMarkComplete = async (e) => {
    e.stopPropagation();
    
    try {
      await markBookingComplete({ bookingId: booking?._id }).unwrap();
      // Don't open review modal automatically - user will click "Submit Review" button
    } catch (error) {
      console.error('Error marking booking as complete:', error);
    }
  };

  const handleOpenReviewModal = (e) => {
    e.stopPropagation();
    setShowReviewModal(true);
  };

  const handleSubmitReview = async (reviewData) => {
    try {
      // Ensure bookingId is in the body
      await submitReview({
        bookingId: booking?._id,
        ...reviewData,
      }).unwrap();
      // Only close modal on success
      setShowReviewModal(false);
    } catch (error) {
      console.error('Error submitting review:', error);
      // Don't close modal on error - let user try again
      throw error; // Re-throw so ReviewModal knows it failed
    }
  };

  return (
    <>
      <div
        onClick={handleCardClick}
        className={`border border-[#e4e4e4] border-solid flex flex-col sm:flex-row items-start sm:items-center justify-between px-3 sm:px-4 md:px-[12px] py-3 sm:py-4 md:py-[20px] rounded-[10px] sm:rounded-[14px] w-full ${
          isCompletedByProfessional 
            ? 'bg-gradient-to-r from-[#E8F5E9] to-[#F1F8E9] border-[#4CAF50] border-2' 
            : 'bg-white'
        } ${!isCancelled && onBookingClick && !isCompletedByProfessional ? 'cursor-pointer hover:shadow-md transition-shadow' : ''}`}
      >
      <div className="flex flex-col sm:flex-row flex-1 items-start sm:items-center justify-between w-full gap-3 sm:gap-4">
        <div className="flex gap-3 sm:gap-4 md:gap-[26px] items-center w-full sm:w-auto">
          {/* Professional Image */}
          <div className="relative shrink-0 w-16 h-16 sm:w-20 sm:h-20 md:w-[94px] md:h-[94px]">
            <img
              src={booking?.professional?.profile?.profilePicture || '/dummyUser.png'}
              alt={booking?.professional?.name}
              className="rounded-[5px] w-full h-full object-cover"
            />
          </div>

          {/* Booking Details */}
          <div className="flex flex-col gap-2 sm:gap-3 md:gap-[15px] items-start justify-center flex-1 sm:flex-none min-w-0">
            <div className="flex flex-col gap-0.5 sm:gap-[2px] items-start justify-center w-full">
              <p className="font-inter font-medium not-italic text-[#565c69] text-xs sm:text-xs md:text-[12px]">
                {formatTimeRange(booking?.start_time, booking?.end_time, booking?.date)}
              </p>
              <p className="font-outfit font-semibold text-[#2e2e2e] tracking-[-0.2px] text-base sm:text-lg md:text-[20px] truncate w-full">
                {booking?.professional?.name}
              </p>
            </div>

            {/* Services */}
            <div className="flex flex-col gap-2 ">
            <div className="flex flex-col sm:flex-row  items-center w-full">
              <p className="font-medium mr-2 leading-normal not-italic text-[#565c69] text-xs sm:text-xs md:text-[12px] shrink-0">
                Services Booked:
              </p>
              <div className="flex flex-wrap gap-1.5 sm:gap-[3px] items-start min-h-[26px]">
                {(booking?.services || []).length > 0 && (
                  (booking?.services || []).map((service, index) => (
                    <div key={index} className="flex gap-2 sm:gap-[8px] items-center">
                      <div className="flex items-center justify-center px-2 sm:px-3 md:px-[16px] py-1 sm:py-1.5 md:py-[5px] rounded-[100px] bg-[#004d4d]">
                        <p className="capitalize font-outfit font-medium leading-normal text-[#fafafa] text-center text-[10px] sm:text-[10px] md:text-[11px] whitespace-nowrap">
                          {service?.title}
                        </p>
                      </div>
                    </div>
                  ))
                )}
                {(booking?.subServices || []).length > 0 && (
                  (booking?.subServices || []).map((subService, index) => (
                    <div key={index} className="flex gap-2 sm:gap-[8px] items-center">
                      <div className="flex items-center justify-center px-2 sm:px-3 md:px-[16px] py-1 sm:py-1.5 md:py-[5px] rounded-[100px] bg-[#004d4d]">
                        <p className="capitalize font-outfit font-medium leading-normal text-[#fafafa] text-center text-[10px] sm:text-[10px] md:text-[11px] whitespace-nowrap">
                          {subService?.title}
                        </p>
                      </div>
                    </div>
                  ))
                )}
              </div>
            </div>
            <div className="flex flex-col sm:flex-row items-start gap-3 sm:items-center justify-start sm:justify-center w-full">
              <p className="font-medium mr-2 leading-normal not-italic text-[#565c69] text-xs sm:text-xs md:text-[12px] shrink-0">Location:</p>
              <p className="font-outfit font-medium text-[#565c69] tracking-[-0.2px] text-xs truncate w-full">
                {booking?.bookingLocation?.address}
              </p>
            </div>
            </div>
          </div>
        </div>

        {/* Price and Status Section */}
        <div className="flex items-center sm:items-start justify-between sm:justify-end w-full sm:w-auto">
          <div className="flex flex-row sm:flex-col gap-3 sm:gap-4 md:gap-[22px] items-center sm:items-end leading-normal text-left sm:text-right">
            <p className="font-outfit font-bold text-[#1c1c1c] text-base sm:text-lg md:text-[19px]">
              {formatPrice((booking?.totalAmount || 0), booking.currency, { showSymbol: true, showCode: false })}
            </p>
           <div className="flex flex-col gap-2 items-end">
            {isCancelled ? (
              <div className="flex items-center gap-1">
                <p className="font-outfit font-medium text-[#565c69] text-[10px] sm:text-xs">Status : </p>
                <BookingStatusBadge status={booking?.status} size="sm" />
              </div>
            ) : isCompletedByProfessional ? (
              <div className="flex flex-col gap-3 items-end w-full sm:w-auto">
                <div className="flex flex-col gap-2 items-end p-3 bg-white rounded-[10px] border border-[#4CAF50] w-full sm:w-auto">
                  <p className="font-outfit font-semibold text-[#2E7D32] text-sm sm:text-base">
                    Service Completed!
                  </p>
                  <p className="font-outfit font-normal text-[#565c69] text-xs text-center sm:text-right">
                    Please mark as complete and share your experience
                  </p>
                  <button
                    disabled={isMarkingComplete}
                    onClick={handleMarkComplete}
                    className="mt-2 px-4 py-2 bg-[#4CAF50] cursor-pointer text-white font-outfit font-medium text-sm rounded-[8px] hover:bg-[#45A049] transition-colors disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
                  >
                    {isMarkingComplete ? <Loader size={16} color="#fff" /> : 'Mark as Complete'}
                  </button>
                </div>
              </div>
            )  : isCompleted && !hasReview ? (
              <div className="flex flex-col gap-2 items-end p-3 bg-white rounded-[10px] border border-[#E4E4E4] w-full sm:w-auto">
                <p className="font-outfit font-medium text-[#565c69] text-[10px] sm:text-xs">Share Your Experience</p>
                <button
                  onClick={handleOpenReviewModal}
                  className="px-4 py-2 bg-[#004D4D] cursor-pointer text-white font-outfit font-medium text-sm rounded-[8px] hover:bg-[#003333] transition-colors whitespace-nowrap"
                >
                  Submit Review
                </button>
              </div>
            ) : (
              <>
                {/* Payment Status */}
                {booking?.paymentStatus !== 'successful' ? (
                  <button 
                    disabled={isCreatingCheckoutSession}
                    onClick={(e) => proceedPayment(e, booking?._id)}
                    className="text-center justify-start text-emerald-900 text-sm font-normal font-['Outfit'] hover:underline cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    Proceed Payment Request
                  </button>
                ) : booking?.paymentStatus ? (
                  <div className="flex items-center gap-1 ">
                    <p className="font-outfit font-medium text-[#565c69] text-[10px] sm:text-xs">Payment :</p>
                    <PaymentStatusBadge status={booking.paymentStatus} size="sm" />
                  </div>
                ) : null}
                
                {/* Booking Status - Only show if payment is succeeded */}
                {booking?.paymentStatus === 'successful' && booking?.status && (
                  <div className="flex items-center gap-1">
                    <p className="font-outfit font-medium text-[#565c69] text-[10px] sm:text-xs">Status : </p>
                    <BookingStatusBadge status={booking.status} size="sm" />
                  </div>
                )}
                

                
                {/* Cancel Button */}
                {(onCancel && booking?.paymentStatus !== 'successful') && (
                  <button
                    disabled={isCreatingCheckoutSession}
                    onClick={(e) => {
                      e.stopPropagation();
                      onCancel(booking);
                    }}
                    className="font-outfit disabled:opacity-50 disabled:cursor-not-allowed font-normal text-[#df0000] cursor-pointer hover:underline text-xs sm:text-sm md:text-[13.939px] whitespace-nowrap"
                  >
                    Cancel
                  </button>
                )}
              </>
            )}
           </div>
          </div>
        </div>
      </div>
    </div>
    
    {/* Review Modal */}
    <ReviewModal
      open={showReviewModal}
      onClose={() => setShowReviewModal(false)}
      booking={booking}
      onSubmitReview={handleSubmitReview}
      isLoading={isSubmittingReview}
    />
    </>
  );
}

