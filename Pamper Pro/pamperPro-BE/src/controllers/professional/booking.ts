import { Request, Response } from 'express';
import { BookingModel } from '../../models/booking';
import { ClientProfileModel } from '../../models/clientProfile';
import { bookingStatus } from '../../utils/enums';
import { getPaginationParams, getPaginationMeta } from '../../utils/pagination';

export const getBookingsStat = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const now = new Date();
    const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    const startOfNextMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);

    const totalBookingsCountMonthly = await BookingModel.find({
      professional: userId,
      createdAt: {
        $gte: startOfMonth,
        $lt: startOfNextMonth,
      },
    }).countDocuments();

    return res.status(200).json({
      success: true,
      message: 'Bookings stats fetched successfully',
      data: {
        totalBookingsCountMonthly,
      },
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const getUpcomingBookings = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { page, limit, skip } = getPaginationParams(req);
    const query = {
      professional: userId,
      date: { $gte: new Date() },
      status: { $eq: bookingStatus.PENDING },
    };

    const total = await BookingModel.countDocuments(query);
    const upcomingBookings = await BookingModel.find(query)
      .populate({ path: 'client', select: '-password' })
      .populate('services')
      .sort({ date: 1 })
      .skip(skip)
      .limit(limit)
      .lean();

    // Attach client profile inside client object
    const clientIds = upcomingBookings.map((b: any) => b.client?._id).filter((id: any) => !!id);

    const clientProfiles = await ClientProfileModel.find({
      user: { $in: clientIds },
    }).lean();
    const profileMap = new Map(clientProfiles.map(p => [p.user.toString(), p]));

    const bookingsWithProfiles = upcomingBookings.map((booking: any) => {
      if (!booking.client) return booking;

      return {
        ...booking,
        client: {
          ...booking.client,
          profile: profileMap.get(booking.client._id.toString()) || null,
        },
      };
    });

    return res.status(200).json({
      success: true,
      message: 'Upcoming bookings fetched successfully',
      data: bookingsWithProfiles,
      pagination: getPaginationMeta(total, page, limit),
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const getAcceptedBookings = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { page, limit, skip } = getPaginationParams(req);

    const query = { professional: userId, status: bookingStatus.CONFIRMED };

    const total = await BookingModel.countDocuments(query);
    const acceptedBookings = await BookingModel.find(query)
      .populate({ path: 'client', select: '-password' })
      .populate('services')
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    const acceptedClientIds = acceptedBookings
      .map((b: any) => b.client?._id)
      .filter((id: any) => !!id);

    const acceptedClientProfiles = await ClientProfileModel.find({
      user: { $in: acceptedClientIds },
    }).lean();
    const acceptedProfileMap = new Map(acceptedClientProfiles.map(p => [p.user.toString(), p]));

    const acceptedWithProfiles = acceptedBookings.map((booking: any) => {
      if (!booking.client) return booking;

      return {
        ...booking,
        client: {
          ...booking.client,
          profile: acceptedProfileMap.get(booking.client._id.toString()) || null,
        },
      };
    });

    return res.status(200).json({
      success: true,
      message: 'Confirmed bookings fetched successfully',
      data: acceptedWithProfiles,
      pagination: getPaginationMeta(total, page, limit),
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const getTodaysBookings = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { page, limit, skip } = getPaginationParams(req);

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);

    const query = {
      professional: userId,
      date: { $gte: today, $lt: tomorrow }
    };

    const total = await BookingModel.countDocuments(query);
    const todaysBookings = await BookingModel.find(query)
      .populate({ path: 'client', select: '-password' })
      .populate('services')
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit)
      .lean();

    const todaysClientIds = todaysBookings.map((b: any) => b.client?._id).filter((id: any) => !!id);

    const todaysClientProfiles = await ClientProfileModel.find({
      user: { $in: todaysClientIds },
    }).lean();
    const todaysProfileMap = new Map(todaysClientProfiles.map(p => [p.user.toString(), p]));

    const todaysWithProfiles = todaysBookings.map((booking: any) => {
      if (!booking.client) return booking;

      return {
        ...booking,
        client: {
          ...booking.client,
          profile: todaysProfileMap.get(booking.client._id.toString()) || null,
        },
      };
    });

    return res.status(200).json({
      success: true,
      message: 'Todays bookings fetched successfully',
      data: todaysWithProfiles,
      pagination: getPaginationMeta(total, page, limit),
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};

export const acceptBooking = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { bookingId } = req.params;
    const booking = await BookingModel.findOneAndUpdate(
      {
        _id: bookingId,
        professional: userId,
      },
      { status: bookingStatus.CONFIRMED },
      {
        new: true,
        runValidators: true,
      }
    );

    if (!booking) {
      return res.status(404).json({
        success: false,
        message: 'Booking not found or not authorized',
      });
    }
    return res.status(200).json({
      success: true,
      message: 'Booking accepted successfully',
      data: booking,
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const cancelBooking = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { bookingId } = req.params;
    const { reason } = req.body;
    const booking = await BookingModel.findOneAndUpdate(
      {
        _id: bookingId,
        professional: userId,
      },
      {
        status: bookingStatus.CANCELLED_BY_PROFESSIONAL,
        cancellation: { reason: reason, cancelledAt: new Date(), cancelledBy: userId },
      },
      { new: true, runValidators: true }
    );
    if (!booking) {
      return res.status(404).json({
        success: false,
        message: 'Booking not found or not authorized',
      });
    }
    return res.status(200).json({
      success: true,
      message: `Booking cancelled successfully by professional: ${userId}`,
      data: booking,
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
export const completeBooking = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const { bookingId } = req.params;
    const booking = await BookingModel.findOneAndUpdate(
      {
        _id: bookingId,
        professional: userId,
      },
      { status: bookingStatus.COMPLETED_BY_PROFESSIONAL },
      { new: true, runValidators: true }
    );
    if (!booking) {
      return res.status(404).json({
        success: false,
        message: 'Booking not found or not authorized',
      });
    }
    return res.status(200).json({
      success: true,
      message: `Booking completed successfully by professional: ${userId}`,
      data: booking,
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message,
    });
  }
};
