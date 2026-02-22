import { Request, Response } from 'express';
import { BookingModel } from '../../models/booking';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { ProfessionalSubService } from '../../models/professionalSubService';
import { ProfessionalService } from '../../models/professionalService';
import { ClientProfileModel } from '../../models/clientProfile';
import { UserModel } from '../../models/userModel';
import { bookingStatus, paymentStatus } from '../../utils/enums';
import { getPaginationParams, getPaginationMeta } from '../../utils/pagination';
import { PlatformConfigurationModel } from '../../models/platformConfiguration';
import { TransactionModel } from '../../models/transaction';
import { ProfessionalReviewModel } from '../../models/professionalReview';

export const getBookings = async (req: Request, res: Response) => {
  try {
    const userId = req.user?.userId;
    const { page, limit, skip } = getPaginationParams(req);
    const { status } = req.query;

    // Build query
    const query: any = { client: userId };

    if (Array.isArray(status) && status.length > 0) {
      query.status = { $in: status };
    } else if (status) {
      query.status = status;
    }

    // Get total count
    const total = await BookingModel.countDocuments(query);

    // Get bookings with populated professional
    // Note: services and subServices are embedded snapshots, not references
    const bookings = await BookingModel.find(query)
      .populate('professional', 'name email phone')
      .sort({ date: -1, createdAt: -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    // Get professional IDs
    const professionalIds = bookings
      .map((b: any) => b.professional?._id)
      .filter(Boolean);

    // Get professional profiles
    const professionalProfiles = await ProfessionalProfileModel.find({
      user: { $in: professionalIds }
    })
      .select('user profilePicture')
      .lean();

    const profileMap = new Map(
      professionalProfiles.map(p => [p.user.toString(), p.profilePicture || ''])
    );

    // Structure the response
    // services and subServices are already embedded snapshots in the booking
    const bookingsWithDetails = bookings.map((booking: any) => {
      const professional = booking.professional;
      const professionalId = professional?._id?.toString();

      // services are already embedded snapshots with: serviceId, title, description, price, currency, duration
      // subServices are already embedded snapshots with: subServiceId, serviceId, title, price, currency, duration
      
      // Convert serviceId and subServiceId to strings for better JSON serialization
      const formattedServices = (booking.services || []).map((service: any) => ({
        serviceId: service.serviceId?.toString() || service.serviceId,
        title: service.title,
        description: service.description,
        price: service.price,
        currency: service.currency,
        duration: service.duration
      }));

      const formattedSubServices = (booking.subServices || []).map((subService: any) => ({
        subServiceId: subService.subServiceId?.toString() || subService.subServiceId,
        serviceId: subService.serviceId?.toString() || subService.serviceId,
        title: subService.title,
        price: subService.price,
        currency: subService.currency,
        duration: subService.duration
      }));

      return {
        _id: booking._id,
        professional: professional ? {
          _id: professional._id,
          name: professional.name,
          email: professional.email,
          phone: professional.phone,
          profile: {
            profilePicture: profileMap.get(professionalId) || ''
          }
        } : null,
        services: formattedServices,
        subServices: formattedSubServices,
        totalAmount: booking.totalAmount,
        currency: booking.currency,
        date: booking.date,
        start_time: booking.start_time,
        end_time: booking.end_time,
        status: booking.status,
        paymentStatus: booking.paymentStatus || paymentStatus.PENDING,
        bookingLocation: booking.bookingLocation,
        cancellation: booking.cancellation || null,
        hasReview: booking.hasReview,
        createdAt: booking.createdAt,
        updatedAt: booking.updatedAt
      };
    });

    res.status(200).json({
      success: true,
      message: 'Bookings retrieved successfully',
      data: bookingsWithDetails,
      pagination: getPaginationMeta(total, page, limit)
    });
  } catch (error: any) {
    console.error('Get bookings error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while fetching bookings'
    });
  }
};

export const getBookingStats = async (req: Request, res: Response) => {
  try {
    const userId = req.user?.userId;

    const [
      totalBookings,
      pendingBookings,
      cancelledBookings
    ] = await Promise.all([
      BookingModel.countDocuments({ client: userId }),
      BookingModel.countDocuments({ client: userId, status: bookingStatus.PENDING }),
      BookingModel.countDocuments({
        client: userId,
        status: {
          $in: [
            bookingStatus.CANCELLED,
            bookingStatus.CANCELLED_BY_CLIENT,
            bookingStatus.CANCELLED_BY_PROFESSIONAL,
            bookingStatus.CANCELLED_BY_SYSTEM
          ]
        }
      })
    ]);

    res.status(200).json({
      success: true,
      message: 'Booking statistics retrieved successfully',
      data: {
        totalBookings,
        pendingBookings,
        cancelledBookings
      }
    });
  } catch (error: any) {
    console.error('Get booking stats error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while fetching booking statistics'
    });
  }
};

export const createBooking = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    if (!userId) {
      return res.status(401).json({
        success: false,
        message: 'Unauthorized. Please login to create a booking.'
      });
    }

    const { 
      professionalId, 
      serviceId, 
      subServiceId, 
      date, 
      start_time, 
      bookingLocation 
    } = req.body;

    // Validation
    if (!professionalId) {
      return res.status(400).json({
        success: false,
        message: 'Professional ID is required'
      });
    }

    // Normalize to arrays (handle both single values and arrays)
    const serviceIds = serviceId 
      ? (Array.isArray(serviceId) ? serviceId : [serviceId])
      : [];
    const subServiceIds = subServiceId 
      ? (Array.isArray(subServiceId) ? subServiceId : [subServiceId])
      : [];

    if (serviceIds.length === 0 && subServiceIds.length === 0) {
      return res.status(400).json({
        success: false,
        message: 'At least one serviceId or subServiceId is required'
      });
    }

    if (!date || !start_time) {
      return res.status(400).json({
        success: false,
        message: 'Date and start_time are required'
      });
    }

    if (!bookingLocation) {
      return res.status(400).json({
        success: false,
        message: 'bookingLocation is required'
      });
    }

    // Validate professional exists and is verified
    const professional = await UserModel.findById(professionalId);
    if (!professional) {
      return res.status(404).json({
        success: false,
        message: 'Professional not found'
      });
    }

    if (!professional.kycVerified || !professional.signupOtpVerified) {
      return res.status(400).json({
        success: false,
        message: 'Professional is not verified'
      });
    }

    // Validate date and time
    const bookingDate = new Date(date);
    if (isNaN(bookingDate.getTime())) {
      return res.status(400).json({
        success: false,
        message: 'Invalid date format'
      });
    }

    // Check if booking date is in the past
    const today = new Date();
    const todayDateOnly = new Date(today);
    todayDateOnly.setHours(0, 0, 0, 0);
    const bookingDateOnly = new Date(bookingDate);
    bookingDateOnly.setHours(0, 0, 0, 0);
    
    if (bookingDateOnly < todayDateOnly) {
      return res.status(400).json({
        success: false,
        message: 'Cannot book for a past date'
      });
    }

    // If booking is for today, check if time has passed
    if (bookingDateOnly.getTime() === todayDateOnly.getTime()) {
      const [startHour, startMin] = start_time.split(':').map(Number);
      const bookingTime = new Date(today);
      bookingTime.setHours(startHour, startMin, 0, 0);
      
      if (bookingTime < today) {
        return res.status(400).json({
          success: false,
          message: 'Cannot book for a past time'
        });
      }
    }

    // Validate start_time format (HH:MM)
    const timeRegex = /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/;
    if (!timeRegex.test(start_time)) {
      return res.status(400).json({
        success: false,
        message: 'Invalid start_time format. Use HH:MM (24-hour format)'
      });
    }

    // Check professional's working hours for the booking day
    const dayOfWeek = bookingDate.toLocaleDateString('en-US', { weekday: 'long' });
    const professionalProfile = await ProfessionalProfileModel.findOne({ user: professionalId });
    
    if (professionalProfile) {
      const dayWorkingHours = professionalProfile.workingHours?.find(
        (wh: any) => wh.day === dayOfWeek
      );
      
      if (!dayWorkingHours || !dayWorkingHours.isOpen) {
        return res.status(400).json({
          success: false,
          message: `Professional is not available on ${dayOfWeek}`
        });
      }

      // Check if booking time is within working hours
      if (dayWorkingHours.openingTime && dayWorkingHours.closingTime) {
        const [startHour, startMin] = start_time.split(':').map(Number);
        const [openHour, openMin] = dayWorkingHours.openingTime.split(':').map(Number);
        const [closeHour, closeMin] = dayWorkingHours.closingTime.split(':').map(Number);
        
        const bookingStartMinutes = startHour * 60 + startMin;
        const openMinutes = openHour * 60 + openMin;
        const closeMinutes = closeHour * 60 + closeMin;

        if (bookingStartMinutes < openMinutes || bookingStartMinutes >= closeMinutes) {
          return res.status(400).json({
            success: false,
            message: `Booking time must be between ${dayWorkingHours.openingTime} and ${dayWorkingHours.closingTime}`
          });
        }
      }
    }

    // Prepare snapshots and calculate total
    const bookedServices: any[] = [];
    const bookedSubServices: any[] = [];
    let totalDuration = 0;
    let totalAmount = 0;
    let currency = '';

    // Handle multiple service bookings
    if (serviceIds.length > 0) {
      // Remove duplicates to avoid false mismatches
      const uniqueServiceIds = [...new Set(serviceIds.map((id: any) => id.toString()))];

      const services = await ProfessionalService.find({
        _id: { $in: uniqueServiceIds },
        professional: professionalId,
        status: 'active'
      });

      if (services.length !== uniqueServiceIds.length) {
        return res.status(404).json({
          success: false,
          message: 'One or more services not found, not active, or do not belong to this professional'
        });
      }

      for (const service of services) {
        bookedServices.push({
          serviceId: service._id,
          title: service.title,
          description: service.description,
          price: service.price,
          currency: service.currency,
          duration: service.duration
        });

        totalDuration += service.duration;
        totalAmount += service.price;
        currency = service.currency; // Use last service's currency (should be same for all)
      }
    }

    // Handle multiple subservice bookings
    if (subServiceIds.length > 0) {
      // Fetch subservices - they already contain service reference
      const subServices = await ProfessionalSubService.find({
        _id: { $in: subServiceIds },
        professional: professionalId,
        status: 'active'
      });

      if (subServices.length !== subServiceIds.length) {
        return res.status(404).json({
          success: false,
          message: 'One or more subservices not found, not active, or do not belong to this professional'
        });
      }

      for (const subService of subServices) {
        bookedSubServices.push({
          subServiceId: subService._id,
          serviceId: subService.service,
          title: subService.title,
          price: subService.price,
          currency: subService.currency,
          duration: subService.duration
        });

        totalDuration += subService.duration;
        totalAmount += subService.price;
        currency = subService.currency; // Use last subservice's currency
      }
    }

    // Calculate end_time
    const [hours, minutes] = start_time.split(':').map(Number);
    const endTime = new Date(bookingDate);
    endTime.setHours(hours, minutes + totalDuration, 0, 0);
    
    const endHours = endTime.getHours();
    const endMinutes = endTime.getMinutes();
    const end_time = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;

    // Check if end_time is within working hours
    if (professionalProfile) {
      const dayWorkingHours = professionalProfile.workingHours?.find(
        (wh: any) => wh.day === dayOfWeek
      );
      
      if (dayWorkingHours && dayWorkingHours.isOpen && dayWorkingHours.closingTime) {
        const [endHour, endMin] = end_time.split(':').map(Number);
        const [closeHour, closeMin] = dayWorkingHours.closingTime.split(':').map(Number);
        
        const bookingEndMinutes = endHour * 60 + endMin;
        const closeMinutes = closeHour * 60 + closeMin;

        if (bookingEndMinutes > closeMinutes) {
          return res.status(400).json({
            success: false,
            message: `Booking end time (${end_time}) exceeds working hours (closes at ${dayWorkingHours.closingTime})`
          });
        }
      }
    }

    // Check for booking conflicts
    const bookingDateStart = new Date(bookingDate);
    bookingDateStart.setHours(0, 0, 0, 0);
    const bookingDateEnd = new Date(bookingDate);
    bookingDateEnd.setHours(23, 59, 59, 999);

    const conflictingBookings = await BookingModel.find({
      professional: professionalId,
      date: { $gte: bookingDateStart, $lte: bookingDateEnd },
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
      },
      $or: [
        {
          start_time: { $lte: start_time },
          end_time: { $gt: start_time }
        },
        {
          start_time: { $lt: end_time },
          end_time: { $gte: end_time }
        },
        {
          start_time: { $gte: start_time },
          end_time: { $lte: end_time }
        }
      ]
    });

    if (conflictingBookings.length > 0) {
      return res.status(409).json({
        success: false,
        message: 'Time slot is already booked. Please choose a different time.'
      });
    }

    // Create booking
    const booking = await BookingModel.create({
      client: userId,
      professional: professionalId,
      services: bookedServices,
      subServices: bookedSubServices,
      totalAmount,
      currency,
      date: bookingDate,
      start_time,
      end_time,
      status: bookingStatus.PENDING,
      bookingLocation: bookingLocation
    });

    // Populate and return
    const populatedBooking = await BookingModel.findById(booking._id)
      .populate('professional', 'name email phone')
      .populate('client', 'name email phone')
      .lean();

    return res.status(201).json({
      success: true,
      message: 'Booking created successfully',
      data: populatedBooking
    });

  } catch (error: any) {
    console.error('Create booking error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while creating booking'
    });
  }
}


export const cancelBooking = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { bookingId } = req.params;
    const { reason } = req.body;

    // Validate reason is provided
    if (!reason || typeof reason !== 'string' || reason.trim().length === 0) {
      return res.status(400).json({
        success: false,
        message: 'Cancellation reason is required'
      });
    }

    const booking = await BookingModel.findById(bookingId);
    
    if (!booking) {
      return res.status(404).json({
        success: false,
        message: 'Booking not found'
      });
    }
    if (booking.client.toString() !== userId) {
      return res.status(403).json({
        success: false,
        message: 'You are not authorized to cancel this booking'
      });
    }

    // Check if booking is already cancelled
    if (booking.status === bookingStatus.CANCELLED_BY_CLIENT || 
        booking.status === bookingStatus.CANCELLED_BY_PROFESSIONAL ||
        booking.status === bookingStatus.CANCELLED ||
        booking.status === bookingStatus.CANCELLED_BY_SYSTEM) {
      return res.status(400).json({
        success: false,
        message: 'Booking is already cancelled'
      });
    }

    // Get platform configuration to check cancellation time limit
    const platformConfig = await PlatformConfigurationModel.findOne({ isActive: true });
    if (platformConfig && platformConfig.cancellationTimeBeforeBooking) {
      // Calculate booking datetime by combining date and start_time
      // Extract date parts (year, month, day) from booking.date to avoid timezone issues
      const bookingDateObj = new Date(booking.date);
      const year = bookingDateObj.getFullYear();
      const month = bookingDateObj.getMonth();
      const day = bookingDateObj.getDate();
      
      // Parse start_time (HH:MM format)
      const [startHour, startMin] = booking.start_time.split(':').map(Number);
      
      // Create a new Date object with the booking date and start_time
      const bookingDateTime = new Date(year, month, day, startHour, startMin, 0, 0);

      // Calculate hours until booking
      const now = new Date();
      const hoursUntilBooking = (bookingDateTime.getTime() - now.getTime()) / (1000 * 60 * 60);

      // If less than required hours before booking, prevent cancellation
      if (hoursUntilBooking < platformConfig.cancellationTimeBeforeBooking) {
        return res.status(400).json({
          success: false,
          message: `Booking cannot be cancelled less than ${platformConfig.cancellationTimeBeforeBooking} hours before the scheduled time`
        });
      }
    }

    // Update booking status and cancellation details according to schema
    booking.status = bookingStatus.CANCELLED_BY_CLIENT;
    booking.cancellation = {
      reason: reason.trim(),
      cancelledAt: new Date(),
      cancelledBy: userId
    };

    await booking.save();
    return res.status(200).json({
      success: true,
      message: 'Booking cancelled successfully'
    });
  }
  catch (error: any) {
    console.error('Cancel booking error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while canceling booking'
    });
  }
}

export const getBookingById = async (req: Request, res: Response) => {
  try {
    const { bookingId } = req.params;
    const booking = await BookingModel.findById(bookingId).populate('professional', 'name email phone').populate('client', 'name email phone').lean();
    console.log(booking);
    if (!booking) {
      return res.status(404).json({ success: false, message: 'Booking not found' });
    }
    return res.status(200).json({ success: true, message: 'Booking retrieved successfully', data: booking });
  }
  catch (error: any) {
    console.error('Get booking by id error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while getting booking by id'
    });
  }
}

export const updateBooking = async (req: Request, res: Response) => {
  try {
    const { bookingId } = req.params;
    const { serviceId, subServiceId, date, start_time, bookingLocation} = req.body;

    const booking = await BookingModel.findById(bookingId);
    
    if (!booking) {
      return res.status(404).json({ success: false, message: 'Booking not found' });
    }

    const existingSuccessfulTransaction = await TransactionModel.findOne({
      booking: bookingId,
      status: paymentStatus.PAYMENT_SUCCESSFUL
    });

    if (existingSuccessfulTransaction) {
      return res.status(400).json({
        success: false,
        message: 'Cannot update booking that has already been paid'
      });
    }

    // Prepare snapshots and calculate total
    const bookedServices: any[] = [];
    const bookedSubServices: any[] = [];
    let totalDuration = 0;
    let totalAmount = 0;
    let currency = '';

    // Handle service updates - use provided serviceId or keep existing
    if (serviceId && serviceId.length > 0) {
      const uniqueServiceIds = [...new Set(serviceId.map((id: any) => id.toString()))];
      const services = await ProfessionalService.find({
        _id: { $in: uniqueServiceIds },
        professional: booking.professional,
        status: 'active'
      });

      if (services.length !== uniqueServiceIds.length) {
        return res.status(404).json({
          success: false,
          message: 'One or more services not found, not active, or do not belong to this professional'
        });
      }

      for (const service of services) {
        bookedServices.push({
          serviceId: service._id,
          title: service.title,
          description: service.description,
          price: service.price,
          currency: service.currency,
          duration: service.duration
        });

        totalDuration += service.duration;
        totalAmount += service.price;
        currency = service.currency;
      }
    } else {
      // Keep existing services and recalculate from snapshots
      if (booking.services && booking.services.length > 0) {
        for (const service of booking.services) {
          bookedServices.push(service);
          totalDuration += service.duration;
          totalAmount += service.price;
          currency = service.currency;
        }
      }
    }

    // Handle subservice updates - use provided subServiceId or keep existing
    if (subServiceId && subServiceId.length > 0) {
      const subServices = await ProfessionalSubService.find({
        _id: { $in: subServiceId },
        professional: booking.professional,
        status: 'active'
      });

      if (subServices.length !== subServiceId.length) {
        return res.status(404).json({
          success: false,
          message: 'One or more subservices not found, not active, or do not belong to this professional'
        });
      }

      for (const subService of subServices) {
        bookedSubServices.push({
          subServiceId: subService._id,
          serviceId: subService.service,
          title: subService.title,
          price: subService.price,
          currency: subService.currency,
          duration: subService.duration
        });

        totalDuration += subService.duration;
        totalAmount += subService.price;
        currency = subService.currency;
      }
    } else {
      // Keep existing subservices and recalculate from snapshots
      if (booking.subServices && booking.subServices.length > 0) {
        for (const subService of booking.subServices) {
          bookedSubServices.push(subService);
          totalDuration += subService.duration;
          totalAmount += subService.price;
          currency = subService.currency;
        }
      }
    }

    // Calculate end_time based on new total duration
    const bookingDate = date ? new Date(date) : booking.date;
    const bookingStartTime = start_time || booking.start_time;
    const [hours, minutes] = bookingStartTime.split(':').map(Number);
    const endTime = new Date(bookingDate);
    endTime.setHours(hours, minutes + totalDuration, 0, 0);
    
    const endHours = endTime.getHours();
    const endMinutes = endTime.getMinutes();
    const end_time = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;

    // Update booking with new snapshots and calculated values
    booking.services = bookedServices;
    booking.subServices = bookedSubServices;
    booking.totalAmount = totalAmount;
    booking.currency = currency;
    if (date) booking.date = date;
    if (start_time) booking.start_time = start_time;
    if (bookingLocation) booking.bookingLocation = bookingLocation;
    booking.end_time = end_time;

    await booking.save();
    return res.status(200).json({ 
      success: true, 
      message: 'Booking updated successfully. Please create a new payment session.',
      data: booking 
    });
  } catch (error: any) {
    console.error('Update booking error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while updating booking'
    });
  }
}

export const markBookingComplete = async (req: Request, res: Response) => {
  try {
    const { bookingId } = req.params;
    const userId = req.user?.userId;
    const booking = await BookingModel.findById(bookingId);
    if (!booking) {
      return res.status(404).json({ success: false, message: 'Booking not found' });
    }
    booking.status = bookingStatus.COMPLETED;
    await booking.save();
    return res.status(200).json({ success: true, message: 'Booking marked complete successfully' });
  } catch (error: any) {
    console.error('Mark booking complete error:', error);
    return res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while marking booking complete'
    });
  }
};

