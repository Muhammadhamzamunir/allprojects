import { Request, Response } from 'express';
import { Types } from 'mongoose';
import { BookingModel } from '../../models/booking';
import { ClientProfileModel } from '../../models/clientProfile';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { PlatformConfigurationModel } from '../../models/platformConfiguration';
import { ProfessionalSubscriptionModel } from '../../models/subscription';
import '../../models/professionalService';
import '../../models/professionalServicesCategory';

const getPagination = (page: number = 1, limit: number = 10, total: number = 0) => {
  const skip = (page - 1) * limit;
  const totalPages = Math.ceil(total / limit);
  
  return {
    skip,
    limit,
    pagination: {
      total,
      page,
      limit,
      totalPages,
      hasNext: page < totalPages,
      hasPrev: page > 1
    }
  };
};

export const getBookingsDataClientById = async (req: Request, res: Response) => {
  try {
    const { range } = req.query as { range?: string };
    const { id } = req.params;
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;

    // Validate required parameter
    if (!id) {
      return res.status(400).json({
        success: false,
        message: 'Client profile ID is required'
      });
    }

    // Default to monthly if no range specified
    const rangeType = range || 'monthly';

    // Validate range parameter
    if (!['monthly', 'today', 'weekly'].includes(rangeType)) {
      return res.status(400).json({
        success: false,
        message: 'Invalid range. Must be one of: monthly, today, weekly.'
      });
    }

    // Calculate date range based on range type
    const now = new Date();
    const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    let dateMatch: any = {};

    if (rangeType === 'today') {
      const endOfToday = new Date(startOfToday);
      endOfToday.setDate(endOfToday.getDate() + 1);
      dateMatch = { date: { $gte: startOfToday, $lt: endOfToday } };
    } else if (rangeType === 'weekly') {
      const startOfWeek = new Date(startOfToday);
      startOfWeek.setDate(startOfWeek.getDate() - 6);
      const endOfWeek = new Date(startOfToday);
      endOfWeek.setDate(endOfWeek.getDate() + 1);
      dateMatch = { date: { $gte: startOfWeek, $lt: endOfWeek } };
    } else if (rangeType === 'monthly') {
      const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
      const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);
      dateMatch = { date: { $gte: startOfMonth, $lt: endOfMonth } };
    }

    // First, check if client profile exists and get client details
    const clientProfileResult = await ClientProfileModel.aggregate([
      { $match: { _id: new Types.ObjectId(id) } },
      {
        $lookup: {
          from: 'users',
          localField: 'user',
          foreignField: '_id',
          as: 'userData'
        }
      },
      { $unwind: { path: '$userData', preserveNullAndEmptyArrays: true } },
      {
        $project: {
          _id: 1,
          profilePicture: 1,
          gender: 1,
          dob: 1,
          homeAddress: 1,
          userId: '$userData._id',
          name: '$userData.name',
          email: '$userData.email',
          phone: '$userData.phone'
        }
      }
    ]);

    if (!clientProfileResult || clientProfileResult.length === 0) {
      return res.status(404).json({
        success: false,
        message: 'Client profile not found'
      });
    }

    const clientData = clientProfileResult[0];

    // Build match condition for counting total
    const matchCondition = {
      client: clientData.userId,
      ...dateMatch
    };

    // Get total count for pagination
    const totalBookings = await BookingModel.countDocuments(matchCondition);

    // Calculate pagination
    const { skip, pagination } = getPagination(page, limit, totalBookings);

    // Main aggregation pipeline for bookings with all related data
    const bookingsResult = await BookingModel.aggregate([
      // Match bookings for this client and date range
      {
        $match: matchCondition
      },

      // Lookup professional user
      {
        $lookup: {
          from: 'users',
          localField: 'professional',
          foreignField: '_id',
          as: 'professionalUserData'
        }
      },
      { $unwind: { path: '$professionalUserData', preserveNullAndEmptyArrays: true } },

      // Lookup professional profile (by professional user id)
      {
        $lookup: {
          from: 'professionalprofiles',
          localField: 'professional',
          foreignField: 'user',
          as: 'professionalProfileData'
        }
      },
      { $unwind: { path: '$professionalProfileData', preserveNullAndEmptyArrays: true } },

      // Lookup professional speciality names (from MainServices)
      {
        $lookup: {
          from: 'mainservices',
          localField: 'professionalUserData.speciality',
          foreignField: '_id',
          as: 'professionalSpecialities'
        }
      },

      // Format the output
      {
        $project: {
          _id: 1,
          date: 1,
          start_time: 1,
          end_time: 1,
          status: 1,
          cancellation: 1,
          createdAt: 1,
          updatedAt: 1,
          services: {
            $map: {
              input: '$servicesData',
              as: 'service',
              in: {
                _id: '$$service._id',
                title: '$$service.title',
                price: '$$service.price',
                duration: '$$service.duration',
                category: '$$service.category'
              }
            }
          },
          professional: {
            name: '$professionalUserData.name',
            email: '$professionalUserData.email',
            phone: '$professionalUserData.phone',
            categories: '$professionalCategories',
            profileId: '$professionalProfileData._id',
            speciality: {
              $map: {
                input: '$professionalSpecialities',
                as: 'spec',
                in: {
                  _id: '$$spec._id',
                  name: '$$spec.name',
                  icon: '$$spec.icon'
                }
              }
            },
            profile:{
            profilePicture: '$professionalProfileData.profilePicture',
            location: '$professionalProfileData.location',
            },
            subscription: null
          }
        }
      },

      // Sort by date and createdAt (most recent first)
      { $sort: { date: -1, createdAt: -1 } },

      // Apply pagination
      { $skip: skip },
      { $limit: limit }
    ]);

    // Format client details
    const clientDetails = {
      _id: clientData._id,
      name: clientData.name || null,
      email: clientData.email || null,
      phone: clientData.phone || null,
      profile: {
        gender: clientData.gender || null,
        profilePicture: clientData.profilePicture || null,
        homeAddress: clientData.homeAddress || null,
        dob: clientData.dob || null
      }
    };

    return res.status(200).json({
      success: true,
      message: 'Client bookings data fetched successfully',
      data: {
        range: rangeType,
        client: clientDetails,
        bookings: bookingsResult,
        pagination
      }
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Error fetching client bookings data',
      error: error.message
    });
  }
};

export const getBookingsDataProfessionalById = async (req: Request, res: Response) => {
  try {
    const { range, professionalProfileId, clientProfileId, bookingId } = req.query as {
      range?: string;
      professionalProfileId?: string;
      clientProfileId?: string;
      bookingId?: string;
    };
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;
    const rangeType = range || 'monthly';

    // Validate required parameters
    if (!professionalProfileId || !clientProfileId) {
      return res.status(400).json({
        success: false,
        message: 'Both professionalProfileId and clientProfileId are required',
      });
    }

    // Validate range parameter
    if (!['monthly', 'today', 'weekly'].includes(rangeType)) {
      return res.status(400).json({
        success: false,
        message: 'Invalid range. Must be one of: monthly, today, weekly.',
      });
    }

    // Calculate date range based on range type
    const now = new Date();
    const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    startOfToday.setHours(0, 0, 0, 0);
    let dateMatch: any = {};

    if (rangeType === 'today') {
      const endOfToday = new Date(startOfToday);
      endOfToday.setDate(endOfToday.getDate() + 1);
      dateMatch = { date: { $gte: startOfToday, $lt: endOfToday } };
    } else if (rangeType === 'weekly') {
      const startOfWeek = new Date(startOfToday);
      startOfWeek.setDate(startOfWeek.getDate() - 6);
      startOfWeek.setHours(0, 0, 0, 0);
      const endOfWeek = new Date(startOfToday);
      endOfWeek.setDate(endOfWeek.getDate() + 1);
      endOfWeek.setHours(0, 0, 0, 0);
      dateMatch = { date: { $gte: startOfWeek, $lt: endOfWeek } };
    } else if (rangeType === 'monthly') {
      const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
      startOfMonth.setHours(0, 0, 0, 0);
      const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);
      endOfMonth.setHours(0, 0, 0, 0);
      dateMatch = { date: { $gte: startOfMonth, $lt: endOfMonth } };
    }

    // Get professional profile and user details
    const professionalProfileResult = await ProfessionalProfileModel.aggregate([
      { $match: { _id: new Types.ObjectId(professionalProfileId) } },
      {
        $lookup: {
          from: 'users',
          localField: 'user',
          foreignField: '_id',
          as: 'userData',
        },
      },
      { $unwind: { path: '$userData', preserveNullAndEmptyArrays: true } },
      {
        $project: {
          _id: 1,
          profilePicture: 1,
          location: 1,
          gender: 1,
          name: '$userData.name',
          email: '$userData.email',
          phone: '$userData.phone',
          userId: '$userData._id',
        },
      },
    ]);

    if (!professionalProfileResult || professionalProfileResult.length === 0) {
      return res.status(404).json({
        success: false,
        message: 'Professional profile not found',
      });
    }
    const clientProfileResult = await ClientProfileModel.aggregate([
      { $match: { _id: new Types.ObjectId(clientProfileId) } },
      {
        $lookup: {
          from: 'users',
          localField: 'user',
          foreignField: '_id',
          as: 'userData',
        },
      },
      { $unwind: { path: '$userData', preserveNullAndEmptyArrays: true } },
      {
        $project: {
          _id: 1,
          name: '$userData.name',
          userId: '$userData._id',
        },
      },
    ]);

    const professionalData = professionalProfileResult[0];
    const clientData = clientProfileResult[0];

    // Get professional subscription status (latest - most recently created)
    const subscriptionResults = await ProfessionalSubscriptionModel.find({
      userId: professionalData.userId
    })
      .sort({ createdAt: -1, updatedAt: -1 })
      .limit(1)
      .select('status planType currentPeriodStart currentPeriodEnd')
      .lean();
    
    const professionalSubscription = subscriptionResults[0] || null;

    // Get platform fee from platform configuration
    const platformConfig = await PlatformConfigurationModel.findOne({ isActive: true })
      .select('platformFee')
      .lean();
    const platformFeePercentage = platformConfig?.platformFee || 0;

    // Build match condition using professional and client userIds (from User model)
    const matchCondition = {
      professional: new Types.ObjectId(professionalData.userId),
      client: new Types.ObjectId(clientData.userId),
      ...dateMatch,
    };

    // Get total count for pagination
    const totalBookings = await BookingModel.countDocuments(matchCondition);
    const { skip, pagination } = getPagination(page, limit, totalBookings);

    // Get full booking document by id
    const booking = await BookingModel.findById(bookingId);

    // Format professional details
    const professionalDetails = {
      _id: professionalData.userId,
      profileId: professionalData._id,
      name: professionalData.name || null,
      email: professionalData.email || null,
      phone: professionalData.phone || null,
      profile: {
        gender: professionalData.gender || null,
        location: professionalData.location || null,
        profilePicture: professionalData.profilePicture || null
      },
      subscription: professionalSubscription
        ? {
            status: professionalSubscription.status,
            planType: professionalSubscription.planType,
            currentPeriodStart: professionalSubscription.currentPeriodStart || null,
            currentPeriodEnd: professionalSubscription.currentPeriodEnd || null
          }
        : null
    };
    const clientDetails = {
      _id: clientData._id,
      name: clientData.name || null,
    };

    return res.status(200).json({
      success: true,
      message: 'Professional bookings data fetched successfully',
      data: {
        range: rangeType,
        professional: professionalDetails,
        bookingsCount: totalBookings,
        booking: booking,
        pagination,
        client: clientDetails,
      },
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Error fetching professional bookings data',
      error: error.message,
    });
  }
};

export const getBookingsSummary = async (req: Request, res: Response) => {
  try {
    const { range } = req.query as { range?: string };
    const page = parseInt(req.query.page as string) || 1;
    const limit = parseInt(req.query.limit as string) || 10;

    // Default to monthly if no range specified
    const rangeType = range || 'monthly';

    // Validate range parameter
    if (!['monthly', 'today', 'weekly'].includes(rangeType)) {
      return res.status(400).json({
        success: false,
        message: 'Invalid range. Must be one of: monthly, today, weekly.',
      });
    }

    // Calculate date range based on range type
    const now = new Date();
    const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    let dateMatch: any = {};

    if (rangeType === 'today') {
      const endOfToday = new Date(startOfToday);
      endOfToday.setDate(endOfToday.getDate() + 1);
      dateMatch = { date: { $gte: startOfToday, $lt: endOfToday } };
    } else if (rangeType === 'weekly') {
      const startOfWeek = new Date(startOfToday);
      startOfWeek.setDate(startOfWeek.getDate() - 6);
      const endOfWeek = new Date(startOfToday);
      endOfWeek.setDate(endOfWeek.getDate() + 1);
      dateMatch = { date: { $gte: startOfWeek, $lt: endOfWeek } };
    } else if (rangeType === 'monthly') {
      const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
      const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);
      dateMatch = { date: { $gte: startOfMonth, $lt: endOfMonth } };
    }

    // For pagination: get skip (total will be computed via aggregation facet)
    const { skip } = getPagination(page, limit, 0);

    const summaryResult = await BookingModel.aggregate([
      { $match: dateMatch },
      {
        $lookup: {
          from: 'clientprofiles',
          localField: 'client',
          foreignField: 'user',
          as: 'clientProfileData',
        },
      },
      { $unwind: { path: '$clientProfileData', preserveNullAndEmptyArrays: false } },
      {
        $lookup: {
          from: 'users',
          localField: 'clientProfileData.user',
          foreignField: '_id',
          as: 'clientUser',
        },
      },
      { $unwind: '$clientUser' },
      {
        $group: {
          _id: '$clientProfileData._id',
          bookingsCount: { $sum: 1 },
          client: { $first: '$clientUser' },
          profilePicture: { $first: '$clientProfileData.profilePicture' },
          homeAddress: { $first: '$clientProfileData.homeAddress' },
        },
      },
      {
        $project: {
          _id: 0,
          clientProfileId: '$_id',
          clientId: '$client._id',
          name: '$client.name',
          email: '$client.email',
          profilePicture: { $ifNull: ['$profilePicture', null] },
          homeAddress: { $ifNull: ['$homeAddress', null] },
          bookingsCount: '$bookingsCount',
        },
      },
      { $sort: { bookingsCount: -1, name: 1 } },
      {
        $facet: {
          metadata: [{ $count: 'total' }],
          data: [{ $skip: skip }, { $limit: limit }],
        },
      },
    ]);

    const summary = summaryResult[0]?.data || [];
    const total = summaryResult[0]?.metadata?.[0]?.total || 0;
    const pagination = getPagination(page, limit, total);

    return res.status(200).json({
      success: true,
      data: {
        range: rangeType,
        bookingsSummary: summary,
        pagination,
      },
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Error fetching bookings summary',
      error: error.message,
    });
  }
};




