import { Request, Response } from 'express';
import { UserModel } from '../../models/userModel';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { ClientProfileModel } from '../../models/clientProfile';
import { ProfessionalReviewModel } from '../../models/professionalReview';
import { ProfessionalService } from '../../models/professionalService';
import { ProfessionalSubService } from '../../models/professionalSubService';
import { FavoriteModel } from '../../models/favorite';
import { BookingModel } from '../../models/booking';
import { userRole } from '../../utils/enums';
import { ProfessionalServicesCategoryModel } from '../../models/professionalServicesCategory';
import { ProfessionalSubscriptionModel } from '../../models/subscription';
import { log } from 'node:console';

export const getAllVerifiedProfessionals = async (req: Request, res: Response) => {
  try {
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;
    const skip = (page - 1) * limit;

    const { search } = req.query;
    const query: any = {
      role: userRole.PROFESSIONAL,
      kycVerified: true,
      isDeleted: false,
      signupOtpVerified: true,
    };

    if (search) {
      query.$or = [
        { name: { $regex: search, $options: 'i' } },
        { email: { $regex: search, $options: 'i' } },
      ];
    }

    const total = await UserModel.countDocuments(query);

    const users = await UserModel.find(query)
      .select('-password')
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    // Get profiles, categories, and latest subscription for all users in parallel
    const userIds = users.map(u => u._id);
    const [profiles, categories, subscriptions] = await Promise.all([
      ProfessionalProfileModel.find({ user: { $in: userIds } }).lean(),
      ProfessionalServicesCategoryModel.find({ createdBy: { $in: userIds } }).lean(),
      ProfessionalSubscriptionModel.aggregate([
        { $match: { userId: { $in: userIds } } },
        { $sort: { updatedAt: -1, createdAt: -1 } },
        {
          $group: {
            _id: '$userId',
            planType: { $first: '$planType' },
            status: { $first: '$status' },
            currentPeriodStart: { $first: '$currentPeriodStart' },
            currentPeriodEnd: { $first: '$currentPeriodEnd' },
            createdAt: { $first: '$createdAt' },
            updatedAt: { $first: '$updatedAt' }
          }
        }
      ])
    ]);

    const profileMap = new Map(profiles.map(p => [p.user.toString(), p]));
    const subscriptionMap = new Map(subscriptions.map(s => [s._id.toString(), s]));
    const categoriesMap = categories.reduce(
      (acc, cat) => {
        const key = cat.createdBy.toString();
        if (!acc[key]) acc[key] = [];
        acc[key].push(cat);
        return acc;
      },
      {} as Record<string, any[]>
    );

    // Merge user + profile + categories
    const professionals = users.map(user => ({
      ...user,
      profile: profileMap.get(user._id.toString()) || null,
      categories: categoriesMap[user._id.toString()] || [],
      subscription: subscriptionMap.get(user._id.toString()) || null,
    }));

    res.json({
      success: true,
      message: 'Verified professionals fetched successfully',
      data: {
        professionals,
        pagination: {
          total,
          page,
          limit,
          totalPages: Math.ceil(total / limit),
          hasNext: page * limit < total,
          hasPrev: page > 1,
        },
      },
    });
  } catch (error: any) {
    console.error('Get all professionals error:', error);
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const getProfessionalById = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const clientId = req.query.clientId;
    const user = await UserModel.findById(id).select('-password').lean();

    if (!user) {
      return res.status(404).json({ success: false, message: 'Professional not found' });
    }

    // Check if professional is favorited by client (if clientId provided)
    let isFavorite = false;
    if (clientId) {
      const favorite = await FavoriteModel.findOne({
        client: clientId,
        professional: id
      }).lean();
      isFavorite = !!favorite;
    }

    // Run all queries in parallel for better performance
    const [profile, reviews, categories, services] = await Promise.all([
      ProfessionalProfileModel.findOne({ user: id }).lean(),
      ProfessionalReviewModel.find({ professional: id })
        .populate('createdBy', 'name email')
        .sort({ createdAt: -1 })
        .lean(),
      ProfessionalServicesCategoryModel.find({ createdBy: id })
        .select('name')
        .sort({ createdAt: -1 })
        .lean(),
      ProfessionalService.find({ professional: id })
        .select('title description price duration category subServices currency featureImage')
        .sort({ createdAt: -1 })
        .lean(),
    ]);

    // Get all service IDs to fetch subservices
    const serviceIds = services.map(s => s._id);

    // Get all subservices for these services
    const subServices = await ProfessionalSubService.find({
      service: { $in: serviceIds }
    })
      .select('service title price duration featureImage currency order')
      .sort({ order: 1 })
      .lean();

    // Create a map of service ID to subservices
    const subServicesMap = new Map();
    subServices.forEach((subService: any) => {
      const serviceId = subService.service.toString();
      if (!subServicesMap.has(serviceId)) {
        subServicesMap.set(serviceId, []);
      }
      subServicesMap.get(serviceId).push({
        _id: subService._id,
        title: subService.title,
        price: subService.price,
        duration: subService.duration,
        featureImage: subService.featureImage,
        currency: subService.currency,
        order: subService.order
      });
    });

    // Add subservices to each service
    const servicesWithSubServices = services.map((service: any) => ({
      ...service,
      subServices: subServicesMap.get(service._id.toString()) || []
    }));

    const categoriesWithServices = categories.map((category: any) => ({
      _id: category._id,
      name: category.name,
      services: servicesWithSubServices.filter(
        (service: any) => service.category && service.category.some((catId: any) => catId.toString() === category._id.toString())
      ),
    }));

    // Get booking counts if profile exists
    let todaysBookings = 0;
    let totalBookings = 0;

    if (profile) {
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      const tomorrow = new Date(today);
      tomorrow.setDate(tomorrow.getDate() + 1);

      const [todaysCount, totalCount] = await Promise.all([
        BookingModel.countDocuments({
          professionalProfile: profile._id,
          date: { $gte: today, $lt: tomorrow },
        }),
        BookingModel.countDocuments({
          professionalProfile: profile._id,
        }),
      ]);

      todaysBookings = todaysCount;
      totalBookings = totalCount;
    }

    if (reviews.length > 0) {
      const creatorIds = reviews.map(r => (r.createdBy as any)?._id).filter(Boolean);
      const clientProfiles = await ClientProfileModel.find({
        user: { $in: creatorIds },
      })
        .select('user profilePicture')
        .lean();

      const profilePictureMap = new Map(
        clientProfiles.map((p: any) => [p.user.toString(), p.profilePicture])
      );
      reviews.forEach(review => {
        const createdBy = review.createdBy as any;
        if (createdBy?._id) {
          createdBy.profilePicture = profilePictureMap.get(createdBy._id.toString()) || null;
        }
      });
    }
    const reviewStats =
      reviews.length > 0
        ? {
            totalReviews: reviews.length,
            averageRating: (reviews.reduce((sum, r) => sum + r.rating, 0) / reviews.length).toFixed(
              1
            ),
            ratingDistribution: {
              5: reviews.filter(r => r.rating === 5).length,
              4: reviews.filter(r => r.rating === 4).length,
              3: reviews.filter(r => r.rating === 3).length,
              2: reviews.filter(r => r.rating === 2).length,
              1: reviews.filter(r => r.rating === 1).length,
            },
            disputedReviews: reviews.filter(r => r.dispute?.isDisputed).length,
          }
        : {
            totalReviews: 0,
            averageRating: '0.0',
            ratingDistribution: { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 },
            disputedReviews: 0,
          };

    res.json({
      success: true,
      message: 'Professional fetched successfully',
      data: {
        ...user,
        profile: profile || null,
        reviewStats,
        reviews,
        categories: categoriesWithServices,
        bookingStats: {
          todaysBookings,
          totalBookings,
        },
        ...(clientId && { isFavorite }),
      },
    });
  } catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: 'Failed to fetch professional', error: error.message });
  }
};
export const deleteProfessional = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    await UserModel.findByIdAndUpdate(id, { isDeleted: true });
    await ProfessionalProfileModel.findOneAndUpdate({ user: id }, { isDeleted: true });
    res.json({ success: true, message: 'Professional deleted successfully' });
  } catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to delete professional' });
  }
};

export const getprofessionalDisputedReviews = async (req: Request, res: Response) => {
  try {
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;
    const skip = (page - 1) * limit;

    const { search } = req.query;

    // Step 1: Get all verified professionals
    const query: any = {
      role: userRole.PROFESSIONAL,
      kycVerified: true,
      isDeleted: false,
      signupOtpVerified: true,
    };

    if (search) {
      query.$or = [
        { name: { $regex: search, $options: 'i' } },
        { email: { $regex: search, $options: 'i' } },
      ];
    }

    const total = await UserModel.countDocuments(query);

    const users = await UserModel.find(query)
      .select('-password')
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    const userIds = users.map(u => u._id);

    // Step 2: Get profiles and categories
    const [profiles, categories, reviews] = await Promise.all([
      ProfessionalProfileModel.find({ user: { $in: userIds } }).lean(),
      ProfessionalServicesCategoryModel.find({ createdBy: { $in: userIds } }).lean(),
      ProfessionalReviewModel.aggregate([
        { $match: { professional: { $in: userIds } } },
        {
          $group: {
            _id: "$professional",
            totalDisputedReviews: { $sum: { $cond: ["$dispute.isDisputed", 1, 0] } },
            overallRating: { $avg: "$rating" },
          },
        },
      ]),
    ]);

    const profileMap = new Map(profiles.map(p => [p.user.toString(), p]));
    const categoriesMap = categories.reduce((acc, cat) => {
      const key = cat.createdBy.toString();
      if (!acc[key]) acc[key] = [];
      acc[key].push(cat);
      return acc;
    }, {} as Record<string, any[]>);

    const reviewMap = new Map(reviews.map(r => [r._id.toString(), r]));

    // Step 3: Merge all data
    const professionals = users.map(user => {
      const reviewStats = reviewMap.get(user._id.toString()) || {
        totalDisputedReviews: 0,
        overallRating: 0,
      };

      return {
        ...user,
        profile: profileMap.get(user._id.toString()) || null,
        categories: categoriesMap[user._id.toString()] || [],
        totalDisputedReviews: reviewStats.totalDisputedReviews,
        overallRating: reviewStats.overallRating ? Number(reviewStats.overallRating.toFixed(2)) : 0,
      };
    });

    // Step 4: Return paginated response
    res.json({
      success: true,
      message: 'Professionals with disputed reviews fetched successfully',
      data: {
        professionals,
        pagination: {
          total,
          page,
          limit,
          totalPages: Math.ceil(total / limit),
          hasNext: page * limit < total,
          hasPrev: page > 1,
        },
      },
    });
  } catch (error: any) {
    console.error('Get professional disputed reviews error:', error);
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const resolveProfessionalDisputedReview = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const userId = req.user?.userId;
  
    const { resolution } = req.body;
    const review = await ProfessionalReviewModel.findByIdAndUpdate(id, {
      resolution,
      resolved: true,
      resolvedAt: new Date(),
      resolvedBy: userId,
    });
    res.json({
      success: true,
      message: 'Professional disputed review resolved successfully',
      data: review,
    });
  } catch (error: any) {
    res
      .status(500)
      .json({
        success: false,
        message: 'Failed to resolve professional disputed review',
        error: error.message,
      });
  }
};

export const getProfessionalDisputedReviewsById = async (req: Request, res: Response) => {
  try {
    const professionalId = req.params.id;
    // Step 1: Fetch professional
    const professional = await UserModel.findOne({
      _id: professionalId,
      role: userRole.PROFESSIONAL,
      kycVerified: true,
      isDeleted: false,
      signupOtpVerified: true,
    })
      .select(['-password', '-isDeleted', '-isDisabled', '-kycVerified'])
      .lean();

    if (!professional) {
      return res.status(404).json({ success: false, message: 'Professional not found' });
    }

    // Step 2: Fetch profile and categories
    const [profile, disputedReviews] = await Promise.all([
      ProfessionalProfileModel.findOne({ user: professionalId }).lean(),
      ProfessionalReviewModel.find({
        professional: professionalId,
        "dispute.isDisputed": true,
      })
        .sort({ createdAt: -1 }).populate({
          path: 'createdBy',
          select: 'name email', 
        })
        .lean(),
    ]);

    // Step 3: Merge all data
    const professionalData = {
      ...professional,
      profile: profile || null,
      disputedReviews: disputedReviews || [],
    };

    return res.status(200).json({
      success: true,
      data: professionalData,
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Error fetching professional data with disputed reviews',
      error: error.message,
    });
  }
};

export const getSuspendedProfessionals = async (req: Request, res: Response) => {
  try {
    // Pagination
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;
    const skip = (page - 1) * limit;

    const { search } = req.query;

    // 1️⃣ Build query for SUSPENDED (isDeleted = true)
    const query: any = {
      role: userRole.PROFESSIONAL,
      isDeleted: true, // suspended professionals
    };

    if (search) {
      query.$or = [
        { name: { $regex: search, $options: "i" } },
        { email: { $regex: search, $options: "i" } },
      ];
    }

    // 2️⃣ Get total for pagination
    const total = await UserModel.countDocuments(query);

    // 3️⃣ Get users
    const users = await UserModel.find(query)
      .select("-password")
      .sort({ "suspendedUser.suspendedAt": -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    const userIds = users.map((u) => u._id);

    // 4️⃣ Get profiles + categories in parallel
    const [profiles, categories] = await Promise.all([
      ProfessionalProfileModel.find({ user: { $in: userIds } }).lean(),
      ProfessionalServicesCategoryModel.find({
        createdBy: { $in: userIds },
      }).lean(),
    ]);

    // Convert to maps for quick lookup
    const profileMap = new Map(
      profiles.map((p) => [p.user.toString(), p])
    );

    const categoriesMap = categories.reduce((acc, cat) => {
      const key = cat.createdBy.toString();
      if (!acc[key]) acc[key] = [];
      acc[key].push(cat);
      return acc;
    }, {} as Record<string, any[]>);

    // 5️⃣ Merge data → final output format (SAME AS VERIFIED)
    const professionals = users.map((user) => ({
      ...user,

      suspendedUser: {
        isSuspended: true,
        reason: user.suspendedUser?.reason || null,
        suspendedAt: user.suspendedUser?.suspendedAt || null,
      },

      profile: profileMap.get(user._id.toString()) || null,
      categories: categoriesMap[user._id.toString()] || [],
    }));

    // 6️⃣ Response with pagination
    return res.json({
      success: true,
      message: "Suspended professionals fetched successfully",
      data: {
        professionals,
        pagination: {
          total,
          page,
          limit,
          totalPages: Math.ceil(total / limit),
          hasNext: page * limit < total,
          hasPrev: page > 1,
        },
      },
    });
  } catch (error: any) {
    console.error("Get suspended professionals error:", error);
    return res.status(500).json({
      success: false,
      message: "Internal server error",
      error: error.message,
    });
  }
};

