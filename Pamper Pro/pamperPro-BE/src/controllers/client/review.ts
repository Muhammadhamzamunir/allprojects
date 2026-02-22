import { Request, Response } from 'express';
import { BookingModel } from '../../models/booking';
import { ProfessionalReviewModel } from '../../models/professionalReview';
import { bookingStatus } from '../../utils/enums';

export const createReview = async (req: Request, res: Response) => {
  try {
    const { professionalId, rating, title, description, bookingId } = req.body;
    const userId = (req as any)?.user?.userId;
    if (!professionalId || rating === undefined || !title || !description || !userId) {
      return res.status(400).json({ success: false, message: 'Missing required fields' });
    }

    if (typeof rating !== 'number' || rating < 1 || rating > 5) {
      return res
        .status(400)
        .json({ success: false, message: 'Rating must be a number between 1 and 5' });
    }

    const completedBooking = await BookingModel.findOne({
      _id: bookingId,
      hasReview: false,
      client: userId,
      status: bookingStatus.COMPLETED,
      professional: professionalId,
    });

    if (!completedBooking) {
      return res.status(400).json({
        success: false,
        message: 'You can only review a professional after a completed service with them, and the booking must not already have a review',
      });
    }

    // Create and save the review first
    const review = await ProfessionalReviewModel.create({
      professional: professionalId,
      rating,
      title: title.trim(),
      description: description.trim(),
      createdBy: userId,
    });

    // Update booking's hasReview flag after review is successfully created
    completedBooking.hasReview = true;
    await completedBooking.save();

    return res
      .status(201)
      .json({ success: true, message: 'Review submitted successfully', data: review });
  } catch (error: any) {
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const editReview = async (req: Request, res: Response) => {
  try {
    const { reviewId, rating, title, description } = req.body;
    const userId = (req as any)?.user?.userId;
    if (!reviewId || rating === undefined || !title || !description || !userId) {
      return res.status(400).json({ success: false, message: 'Missing required fields' });
    }
    const review = await ProfessionalReviewModel.findByIdAndUpdate(
      reviewId,
      { rating, title, description },
      { new: true }
    );
    if (!review) {
      return res.status(404).json({ success: false, message: 'Review not found' });
    }
    if (review.createdBy.toString() !== userId) {
      return res
        .status(403)
        .json({ success: false, message: 'You are not authorized to edit this review' });
    }
    return res
      .status(200)
      .json({ success: true, message: 'Review updated successfully', data: review });
  } catch (error: any) {
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const deleteReview = async (req: Request, res: Response) => {
  try {
    const { reviewId } = req.params;
    const userId = (req as any)?.user?.userId;
    const review = await ProfessionalReviewModel.findByIdAndDelete(reviewId);
    if (!review) {
      return res.status(404).json({ success: false, message: 'Review not found' });
    }
    if (review.createdBy.toString() !== userId) {
      return res
        .status(403)
        .json({ success: false, message: 'You are not authorized to delete this review' });
    }
    return res
      .status(200)
      .json({ success: true, message: 'Review deleted successfully', data: review });
  } catch (error: any) {
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const getAllMyReviews = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const reviews = await ProfessionalReviewModel.find({ createdBy: userId });
    return res.status(200).json({ success: true, message: 'All my reviews', data: reviews });
  } catch (error: any) {
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};
