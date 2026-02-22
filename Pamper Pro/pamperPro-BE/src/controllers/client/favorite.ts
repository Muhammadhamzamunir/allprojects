import { Request, Response } from 'express';
import { FavoriteModel } from '../../models/favorite';
import { UserModel } from '../../models/userModel';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { ProfessionalReviewModel } from '../../models/professionalReview';
import { userRole } from '../../utils/enums';
import { Types } from 'mongoose';

export const addFavorite = async (req: Request, res: Response) => {
  try {
    const clientId = req.user?.userId;
    const { professionalId } = req.body;

    if (!professionalId) {
      return res.status(400).json({
        success: false,
        message: 'Professional ID is required'
      });
    }

    // Validate that the professional exists and is actually a professional
    const professional = await UserModel.findById(professionalId);
    if (!professional) {
      return res.status(404).json({
        success: false,
        message: 'Professional not found'
      });
    }

    if (professional.role !== userRole.PROFESSIONAL) {
      return res.status(400).json({
        success: false,
        message: 'The specified user is not a professional'
      });
    }

    if (professional.isDeleted) {
      return res.status(400).json({
        success: false,
        message: 'Professional account no longer exists'
      });
    }

    const existingFavorite = await FavoriteModel.findOne({
      client: clientId,
      professional: professionalId
    });

    if (existingFavorite) {
      return res.status(400).json({
        success: false,
        message: 'Professional is already in favorites'
      });
    }

    // Create favorite
    const favorite = new FavoriteModel({
      client: clientId,
      professional: professionalId
    });

    await favorite.save();

    res.status(201).json({
      success: true,
      message: 'Professional added to favorites successfully',
      data: { favorite }
    });
  } catch (error: any) {
    console.error('Add favorite error:', error);
    
    // Handle duplicate key error (unique index violation)
    if (error.code === 11000) {
      return res.status(400).json({
        success: false,
        message: 'Professional is already in favorites'
      });
    }

    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while adding to favorites'
    });
  }
};

export const removeFavorite = async (req: Request, res: Response) => {
  try {
    const clientId = req.user?.userId;
    const { professionalId } = req.body;

    if (!professionalId) {
      return res.status(400).json({
        success: false,
        message: 'Professional ID is required'
      });
    }
    // Find and remove favorite
    const favorite = await FavoriteModel.findOneAndDelete({
      client: clientId,
      professional: professionalId
    });

    if (!favorite) {
      return res.status(404).json({
        success: false,
        message: 'Favorite not found'
      });
    }

    res.json({
      success: true,
      message: 'Professional removed from favorites successfully'
    });
  } catch (error: any) {
    console.error('Remove favorite error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while removing from favorites'
    });
  }
};

export const getFavorites = async (req: Request, res: Response) => {
  try {
    const clientId = req.user?.userId;

    // Get all favorites for the client
    const favorites = await FavoriteModel.find({ client: clientId })
      .populate('professional', 'name speciality kycVerified')
      .sort({ createdAt: -1 })
      .lean();

    // Get professional IDs
    const professionalIds = favorites
      .map(fav => (fav.professional as any)?._id)
      .filter(Boolean);

    if (professionalIds.length === 0) {
      return res.status(200).json({
        success: true,
        message: 'Favorites retrieved successfully',
        data: { favorites: [] }
      });
    }

    // Get professional profiles for profilePicture and location
    const profiles = await ProfessionalProfileModel.find({
      user: { $in: professionalIds }
    }).select('user profilePicture location').lean();

    const profileMap = new Map(
      profiles.map(p => [
        p.user.toString(), 
        {
          profilePicture: p.profilePicture || '',
          location: p.location || null
        }
      ])
    );

    // Get reviews for all professionals
    const reviews = await ProfessionalReviewModel.aggregate([
      {
        $match: {
          professional: { $in: professionalIds },
          'dispute.isDisputed': false
        }
      },
      {
        $group: {
          _id: '$professional',
          totalReviews: { $sum: 1 },
          averageRating: { $avg: '$rating' }
        }
      }
    ]);

    const reviewMap = new Map(
      reviews.map(r => [
        r._id.toString(),
        {
          totalReviews: r.totalReviews,
          averageRating: r.averageRating || 0
        }
      ])
    );

    // Structure the response
    const favoritesWithDetails = favorites.map((favorite: any) => {
      const professional = favorite.professional;
      if (!professional) return null;

      const professionalId = professional._id.toString();
      const reviewData = reviewMap.get(professionalId) || {
        totalReviews: 0,
        averageRating: 0
      };

      const profileData = profileMap.get(professionalId) || {
        profilePicture: '',
        location: null
      };

      return {
        _id: professional._id,
        favoriteId: favorite._id,
        name: professional.name,
        speciality: professional.speciality || [],
        kycVerified: professional.kycVerified || false,
        isFavorite: true,
        totalReviews: reviewData.totalReviews,
        averageRating: Number(reviewData.averageRating.toFixed(2)),
        profile: {
          profilePicture: profileData.profilePicture,
          location: profileData.location
        },
        createdAt: favorite.createdAt,
        updatedAt: favorite.updatedAt
      };
    }).filter(Boolean);

    res.status(200).json({
      success: true,
      message: 'Favorites retrieved successfully',
      data: { favorites: favoritesWithDetails }
    });
  } catch (error: any) {
    console.error('Get favorites error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while fetching favorites'
    });
  }
};

