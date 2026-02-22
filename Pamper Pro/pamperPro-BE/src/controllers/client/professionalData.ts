import { Request, Response } from 'express';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { UserModel } from '../../models/userModel';
import { ProfessionalService } from '../../models/professionalService';
import { BookingModel } from '../../models/booking';
import { bookingStatus } from '../../utils/enums';
import { getPaginationParams, getPaginationMeta } from '../../utils/pagination';
import { Types } from 'mongoose';

export const getTopRatedProfessionals = async (req: Request, res: Response) => {
    try {
        const clientId = req.user?.userId;
        const clientObjectId = clientId ? new Types.ObjectId(clientId) : null;
        
        const professionals = await ProfessionalProfileModel.aggregate([
            {
                $lookup: {
                    from: 'professionalreviews',
                    localField: 'user',
                    foreignField: 'professional',
                    as: 'reviews'
                }
            },
            {
                $addFields: {
                    // Filter out disputed reviews and calculate average rating
                    validReviews: {
                        $filter: {
                            input: '$reviews',
                            as: 'review',
                            cond: { $eq: ['$$review.dispute.isDisputed', false] }
                        }
                    }
                }
            },
            {
                $addFields: {
                    averageRating: {
                        $cond: {
                            if: { $gt: [{ $size: '$validReviews' }, 0] },
                            then: {
                                $divide: [
                                    { $sum: '$validReviews.rating' },
                                    { $size: '$validReviews' }
                                ]
                            },
                            else: 0
                        }
                    },
                    totalReviews: { $size: '$validReviews' }
                }
            },
            {
                $match: {
                    averageRating: { $gte: 2.5 },
                    totalReviews: { $gt: 0 }
                }
            },
            {
                $lookup: {
                    from: 'users',
                    localField: 'user',
                    foreignField: '_id',
                    as: 'userData'
                }
            },
            {
                $unwind: {
                    path: '$userData',
                    preserveNullAndEmptyArrays: true
                }
            },
            {
                $lookup: {
                    from: 'favorites',
                    let: { professionalId: '$userData._id' },
                    pipeline: clientObjectId ? [
                        {
                            $match: {
                                $expr: {
                                    $and: [
                                        { $eq: ['$professional', '$$professionalId'] },
                                        { $eq: ['$client', clientObjectId] }
                                    ]
                                }
                            }
                        }
                    ] : [
                        {
                            $match: {
                                $expr: {
                                    $eq: ['$professional', '$$professionalId']
                                }
                            }
                        }
                    ],
                    as: 'favorite'
                }
            },
            {
                $addFields: {
                    // User fields at top level
                    _id: '$userData._id',
                    name: '$userData.name',
                    email: '$userData.email',
                    phone: '$userData.phone',
                    role: '$userData.role',
                    speciality: '$userData.speciality',
                    signupOtpVerified: '$userData.signupOtpVerified',
                    kycVerified: '$userData.kycVerified',
                    createdAt: '$userData.createdAt',
                    updatedAt: '$userData.updatedAt',
                    // Check if professional is favorited by current client
                    isFavorite: {
                        $cond: {
                            if: { $gt: [{ $size: '$favorite' }, 0] },
                            then: true,
                            else: false
                        }
                    },
                    // Profile fields nested in profile object
                    profile: {
                        location: '$location',
                        profilePicture: '$profilePicture',
                        dob: '$dob',
                        gender: '$gender',
                        workingHours: '$workingHours',
                        about: '$about',
                        portfolio: '$portfolio',
                        subscriptionPlan: '$subscriptionPlan'
                    }
                }
            },
            {
                $project: {
                    userData: 0,
                    reviews: 0,
                    validReviews: 0,
                    user: 0,
                    location: 0,
                    profilePicture: 0,
                    dob: 0,
                    gender: 0,
                    workingHours: 0,
                    about: 0,
                    portfolio: 0,
                    subscriptionPlan: 0,
                    isDeleted: 0,
                    favorite: 0
                }
            },
            {
                $sort: { averageRating: -1 }
            },
            {
                $limit: 10
            }
        ]);

        return res.status(200).json({
            success: true,
            message: 'Top rated professionals fetched successfully',
            data: professionals
        });
    } catch (error: any) {
        console.error('Error getting top rated professionals:', error);
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error instanceof Error ? error.message : 'Unknown error'
        });
    }
}

// Helper function to convert time string (HH:MM) to minutes

const timeToMinutes = (time: string): number => {
    const [hours, minutes] = time.split(':').map(Number);
    return hours * 60 + minutes;
};

// Helper function to convert minutes to time string (HH:MM)
const minutesToTime = (minutes: number): string => {
    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;
    return `${hours.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}`;
};

// Helper function to get day name from date
const getDayName = (date: Date): string => {
    const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    return days[date.getDay()];
};

// Helper function to check if two time ranges overlap
const timeRangesOverlap = (start1: string, end1: string, start2: string, end2: string): boolean => {
    const start1Min = timeToMinutes(start1);
    const end1Min = timeToMinutes(end1);
    const start2Min = timeToMinutes(start2);
    const end2Min = timeToMinutes(end2);
    return start1Min < end2Min && start2Min < end1Min;
};

export const getProfessionalAvailability = async (req: Request, res: Response) => {
    try {
        const { professionalId } = req.params;
        const { date, duration = 60, serviceId } = req.query;

        if (!date) {
            return res.status(400).json({
                success: false,
                message: 'Date is required (format: YYYY-MM-DD)'
            });
        }

        // Validate professional exists
        const professional = await UserModel.findById(professionalId).select('-password');
        if (!professional) {
            return res.status(404).json({
                success: false,
                message: 'Professional not found'
            });
        }

        // Get professional profile with working hours
        const profile = await ProfessionalProfileModel.findOne({ user: professionalId }).lean();
        if (!profile || !profile.workingHours || profile.workingHours.length === 0) {
            return res.status(200).json({
                success: true,
                message: 'Professional has no working hours configured',
                data: {
                    available: false,
                    availableSlots: [],
                    workingHours: null
                }
            });
        }

        // Parse and validate date
        const requestedDate = new Date(date as string);
        if (isNaN(requestedDate.getTime())) {
            return res.status(400).json({
                success: false,
                message: 'Invalid date format. Use YYYY-MM-DD'
            });
        }

        // Check if date is in the past
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const requestDateOnly = new Date(requestedDate);
        requestDateOnly.setHours(0, 0, 0, 0);
        
        if (requestDateOnly < today) {
            return res.status(400).json({
                success: false,
                message: 'Cannot check availability for past dates'
            });
        }

        // Get day name
        const dayName = getDayName(requestedDate);
        const dayWorkingHours = profile.workingHours.find((wh: any) => wh.day === dayName);

        if (!dayWorkingHours || !dayWorkingHours.isOpen) {
            return res.status(200).json({
                success: true,
                message: 'Professional is not available on this day',
                data: {
                    available: false,
                    availableSlots: [],
                    workingHours: {
                        day: dayName,
                        isOpen: false
                    }
                }
            });
        }

        // Get duration from service if serviceId is provided
        let bookingDuration = Number(duration);
        if (serviceId) {
            const service = await ProfessionalService.findById(serviceId).select('duration').lean();
            if (service && service.duration) {
                bookingDuration = service.duration;
            }
        }

        // Get existing bookings for this date (excluding cancelled ones)
        const startOfDay = new Date(requestedDate);
        startOfDay.setHours(0, 0, 0, 0);
        const endOfDay = new Date(requestedDate);
        endOfDay.setHours(23, 59, 59, 999);

        const existingBookings = await BookingModel.find({
            professional: professionalId,
            date: { $gte: startOfDay, $lte: endOfDay },
            status: {
                $nin: [
                    bookingStatus.CANCELLED,
                    bookingStatus.CANCELLED_BY_CLIENT,
                    bookingStatus.CANCELLED_BY_PROFESSIONAL,
                    bookingStatus.CANCELLED_BY_SYSTEM,
                    bookingStatus.COMPLETED,
                    bookingStatus.MISSED,
                    bookingStatus.NO_SHOW
                ]
            }
        })
            .select('start_time end_time')
            .lean();

        // Generate available time slots
        const openingTime = dayWorkingHours.openingTime;
        const closingTime = dayWorkingHours.closingTime;
        const openingMinutes = timeToMinutes(openingTime || '00:00');
        const closingMinutes = timeToMinutes(closingTime || '00:00');
        const slotDuration = bookingDuration;
        const bufferMinutes = 15; // 15 minutes buffer between bookings

        const availableSlots: Array<{ startTime: string; endTime: string }> = [];
        let currentMinutes = openingMinutes;

        while (currentMinutes + slotDuration <= closingMinutes) {
            const slotStart = minutesToTime(currentMinutes);
            const slotEnd = minutesToTime(currentMinutes + slotDuration);

            // Check if this slot conflicts with any existing booking
            const hasConflict = existingBookings.some((booking: any) => {
                return timeRangesOverlap(
                    slotStart,
                    slotEnd,
                    booking.start_time,
                    booking.end_time
                );
            });

            if (!hasConflict) {
                availableSlots.push({
                    startTime: slotStart,
                    endTime: slotEnd
                });
            }

            // Move to next slot (with buffer)
            currentMinutes += slotDuration + bufferMinutes;
        }

        return res.status(200).json({
            success: true,
            message: 'Availability fetched successfully',
            data: {
                available: availableSlots.length > 0,
                availableSlots,
                workingHours: {
                    day: dayName,
                    isOpen: true,
                    openingTime: dayWorkingHours.openingTime,
                    closingTime: dayWorkingHours.closingTime
                },
                date: requestedDate.toISOString().split('T')[0],
                slotDuration: bookingDuration
            }
        });
    } catch (error: any) {
        console.error('Error getting professional availability:', error);
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error instanceof Error ? error.message : 'Unknown error'
        });
    }
}

export const filterProfessionals = async (req: Request, res: Response) => {
    try {
        const clientId = req.user?.userId;
        const clientObjectId = clientId ? new Types.ObjectId(clientId) : null;
        
        const { 
            mainServiceId, 
            topRated, 
            location, 
            availableToday, 
            rating,
            name,
            date,
            favorite
        } = req.query;
      

        // Pagination
        const { page, limit, skip } = getPaginationParams(req, 20);

        // Parse location coordinates if provided
        let useGeoNear = false;
        let longitude: number | undefined;
        let latitude: number | undefined;

        if (location) {
            try {
                const coords = (location as string).split(',').map(Number);
                if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
                    [longitude, latitude] = coords;
                    useGeoNear = true;
                }
            } catch (error) {
                console.warn('Invalid location format:', error);
            }
        }

        // Build aggregation pipeline
        const pipeline: any[] = [];

        // If location filter is provided, use $geoNear as the first stage
        // $geoNear MUST be the first stage in the aggregation pipeline
        if (useGeoNear && longitude !== undefined && latitude !== undefined) {
            pipeline.push({
                $geoNear: {
                    near: {
                        type: 'Point',
                        coordinates: [longitude, latitude]
                    },
                    distanceField: 'distance',
                    maxDistance: 15000, // 15km in meters
                    spherical: true, // Use spherical geometry (Haversine formula)
                    distanceMultiplier: 0.001, // Convert meters to kilometers
                    query: {
                        isDeleted: false
                    }
                }
            });
        } else {
            // Stage 1: Match non-deleted profiles (only if not using $geoNear)
            pipeline.push({
                $match: {
                    isDeleted: false
                }
            });
        }

        // Stage 2: Lookup user data
        pipeline.push({
            $lookup: {
                from: 'users',
                localField: 'user',
                foreignField: '_id',
                as: 'userData'
            }
        });

        pipeline.push({
            $unwind: {
                path: '$userData',
                preserveNullAndEmptyArrays: false
            }
        });
        if (mainServiceId && typeof mainServiceId === 'string') {
            const mainServiceObjectId = new Types.ObjectId(mainServiceId);
            pipeline.push({
                $match: {
                    'userData.speciality': mainServiceObjectId
                }
            });
        }

        // Dynamic Search: Filter by name and/or date
        if (name || date) {
            const searchConditions: any[] = [];

            // Search by professional name OR service title (case-insensitive)
            if (name && typeof name === 'string') {
                // Lookup professional services first
                pipeline.push({
                    $lookup: {
                        from: 'professionalservices',
                        localField: 'userData._id',
                        foreignField: 'professional',
                        as: 'services'
                    }
                });

                // Match either professional name OR any service title
                searchConditions.push({
                    $or: [
                        {
                            'userData.name': {
                                $regex: name,
                                $options: 'i' // case-insensitive
                            }
                        },
                        {
                            'services.title': {
                                $regex: name,
                                $options: 'i' // case-insensitive
                            }
                        }
                    ]
                });
            }

            // Search by available date
            if (date && typeof date === 'string') {
                try {
                    const searchDate = new Date(date);
                    
                    // Validate date
                    if (!isNaN(searchDate.getTime())) {
                        const dayOfWeek = searchDate.toLocaleDateString('en-US', { weekday: 'long' });
                        const searchDateStart = new Date(searchDate);
                        searchDateStart.setHours(0, 0, 0, 0);
                        const searchDateEnd = new Date(searchDate);
                        searchDateEnd.setHours(23, 59, 59, 999);

                        // Get professionals with bookings on the search date
                        const busyOnDate = await BookingModel.distinct('professional', {
                            date: { $gte: searchDateStart, $lte: searchDateEnd },
                            status: {
                                $nin: [
                                    bookingStatus.CANCELLED,
                                    bookingStatus.CANCELLED_BY_CLIENT,
                                    bookingStatus.CANCELLED_BY_PROFESSIONAL,
                                    bookingStatus.CANCELLED_BY_SYSTEM,
                                    bookingStatus.COMPLETED,
                                    bookingStatus.MISSED,
                                    bookingStatus.NO_SHOW
                                ]
                            }
                        });

                        searchConditions.push({
                            $and: [
                                // Professional is not busy on this date
                                { 'userData._id': { $nin: busyOnDate } },
                                // Professional has working hours for this day
                                {
                                    workingHours: {
                                        $elemMatch: {
                                            day: dayOfWeek,
                                            isOpen: true
                                        }
                                    }
                                }
                            ]
                        });
                    }
                } catch (error) {
                    console.warn('Invalid date format:', error);
                }
            }

            // Apply search conditions with AND operator if both name and date are present
            if (searchConditions.length > 0) {
                pipeline.push({
                    $match: {
                        $and: searchConditions
                    }
                });
            }
        }

        // Stage 3: Match non-deleted, verified users
        pipeline.push({
            $match: {
                'userData.isDeleted': false,
                'userData.kycVerified': true,
                'userData.signupOtpVerified': true
            }
        });

        // Stage 3.5: Lookup favorites (if client is logged in)
        if (clientObjectId) {
            pipeline.push({
                $lookup: {
                    from: 'favorites',
                    let: { professionalId: '$userData._id' },
                    pipeline: [
                        {
                            $match: {
                                $expr: {
                                    $and: [
                                        { $eq: ['$professional', '$$professionalId'] },
                                        { $eq: ['$client', clientObjectId] }
                                    ]
                                }
                            }
                        }
                    ],
                    as: 'favorite'
                }
            });
        } else {
            // If no client logged in, add empty favorite array
            pipeline.push({
                $addFields: {
                    favorite: []
                }
            });
        }

        // Filter by favorite if favorite=true
        if (favorite === 'true' && clientObjectId) {
            pipeline.push({
                $match: {
                    favorite: { $ne: [] } // Only professionals that are favorited
                }
            });
        }

        // Stage 4: Lookup reviews
        pipeline.push({
            $lookup: {
                from: 'professionalreviews',
                localField: 'userData._id',
                foreignField: 'professional',
                as: 'reviews'
            }
        });

        // Stage 5: Calculate rating metrics
        pipeline.push({
            $addFields: {
                validReviews: {
                    $filter: {
                        input: '$reviews',
                        as: 'review',
                        cond: { $eq: ['$$review.dispute.isDisputed', false] }
                    }
                }
            }
        });

        pipeline.push({
            $addFields: {
                averageRating: {
                    $cond: {
                        if: { $gt: [{ $size: '$validReviews' }, 0] },
                        then: {
                            $divide: [
                                { $sum: '$validReviews.rating' },
                                { $size: '$validReviews' }
                            ]
                        },
                        else: 0
                    }
                },
                totalReviews: { $size: '$validReviews' },
                fiveStarCount: {
                    $size: {
                        $filter: {
                            input: '$validReviews',
                            as: 'review',
                            cond: { $eq: ['$$review.rating', 5] }
                        }
                    }
                }
            }
        });

        // Filter by rating
        if (rating) {
            const minRating = parseFloat(rating as string);
            if (!isNaN(minRating)) {
                pipeline.push({
                    $match: {
                        averageRating: { $gte: minRating }
                    }
                });
            }
        }

        // Filter by topRated (most 5-star reviews)
        if (topRated === 'true') {
            pipeline.push({
                $match: {
                    fiveStarCount: { $gt: 0 }
                }
            });
        }

        // Round distance to 2 decimal places if using geospatial query
        if (useGeoNear) {
            pipeline.push({
                $addFields: {
                    distance: { $round: ['$distance', 2] }
                }
            });
        }

        // Filter by availableToday
        if (availableToday === 'true') {
            const todayStart = new Date();
            todayStart.setHours(0, 0, 0, 0);
            const todayEnd = new Date();
            todayEnd.setHours(23, 59, 59, 999);

            // Get professionals with bookings today
            const busyProfessionals = await BookingModel.distinct('professional', {
                date: { $gte: todayStart, $lte: todayEnd },
                status: {
                    $nin: [
                        bookingStatus.CANCELLED,
                        bookingStatus.CANCELLED_BY_CLIENT,
                        bookingStatus.CANCELLED_BY_PROFESSIONAL,
                        bookingStatus.CANCELLED_BY_SYSTEM,
                        bookingStatus.COMPLETED,
                        bookingStatus.MISSED,
                        bookingStatus.NO_SHOW
                    ]
                }
            });

            pipeline.push({
                $match: {
                    'userData._id': { $nin: busyProfessionals }
                }
            });
        }

        // Stage 6: Lookup and populate speciality (MainServices) - only active ones
        pipeline.push({
            $lookup: {
                from: 'mainservices',
                let: { specialityIds: '$userData.speciality' },
                pipeline: [
                    {
                        $match: {
                            $expr: {
                                $and: [
                                    { $in: ['$_id', '$$specialityIds'] },
                                    { $eq: ['$isActive', true] }
                                ]
                            }
                        }
                    }
                ],
                as: 'specialityData'
            }
        });

        // Stage 7: Format output
        const formatFields: any = {
            _id: '$userData._id',
            name: '$userData.name',
            email: '$userData.email',
            phone: '$userData.phone',
            role: '$userData.role',
            speciality: '$specialityData',
            signupOtpVerified: '$userData.signupOtpVerified',
            kycVerified: '$userData.kycVerified',
            createdAt: '$userData.createdAt',
            updatedAt: '$userData.updatedAt',
            isFavorite: {
                $cond: {
                    if: { $gt: [{ $size: '$favorite' }, 0] },
                    then: true,
                    else: false
                }
            },
            profile: {
                location: '$location',
                profilePicture: '$profilePicture',
                dob: '$dob',
                gender: '$gender',
                about: '$about',
                portfolio: '$portfolio'
            }
        };

        // Add distance field if location filter was used
        if (useGeoNear) {
            formatFields.distance = '$distance';
        }

        pipeline.push({
            $addFields: formatFields
        });

        // Stage 8: Project (remove unnecessary fields)
        pipeline.push({
            $project: {
                userData: 0,
                reviews: 0,
                validReviews: 0,
                user: 0,
                location: 0,
                workingHours: 0,
                about: 0,
                portfolio: 0,
                isDeleted: 0,
                services: 0,
                favorite: 0,
                __v: 0
            }
        });

        // Stage 9: Sorting
        const sortStage: any = {};
        if (topRated === 'true') {
            sortStage.fiveStarCount = -1;
            sortStage.averageRating = -1;
        } else if (location) {
            sortStage.distance = 1; // Nearest first
        } else {
            sortStage.averageRating = -1;
            sortStage.totalReviews = -1;
        }
        sortStage.createdAt = -1;

        pipeline.push({ $sort: sortStage });

        // Get total count
        const countPipeline = [...pipeline];
        countPipeline.push({ $count: 'total' });
        const countResult = await ProfessionalProfileModel.aggregate(countPipeline);
        const total = countResult.length > 0 ? countResult[0].total : 0;

        // Add pagination
        pipeline.push({ $skip: skip });
        pipeline.push({ $limit: limit });

        // Execute query
        const professionals = await ProfessionalProfileModel.aggregate(pipeline);

        // Get pagination metadata
        const pagination = getPaginationMeta(total, page, limit);

        return res.status(200).json({
            success: true,
            message: 'Professionals filtered successfully',
            data: professionals,
            pagination
        });
    } catch (error: any) {
        console.error('Error filtering professionals:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Internal server error', 
            error: error instanceof Error ? error.message : 'Unknown error' 
        });
    }
}