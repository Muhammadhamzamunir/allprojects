import { Request, Response } from 'express';
import { TimeZoneModel } from '../../models/systemTimeZone';

export const setDefaultTimeZone = async (req: Request, res: Response) => {
  try {
    const {
      timezone
    } = req.body;
    const adminId = (req as any).user?.userId;
    const timeZoneExists = await TimeZoneModel.findOne({ timezone });
    if (timeZoneExists) {
      return res.status(400).json({
        success: false,
        message: 'Time zone already exists',
        data: timeZoneExists,
      });
    }
    const defaultTimeZone = await TimeZoneModel.create({
      timezone,
      setBy: adminId,
    });
    res
      .status(201)
      .json({
        success: true,
        message: 'Default time zone set successfully',
        data: defaultTimeZone,
      });
  } catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to set default time zone' });
  }
};

export const setDefaultBookingHours = async (req: Request, res: Response) => {
  try {
    const {
     currentTimeZoneId,
     to,
     from
    } = req.body;
    const adminId = (req as any).user?.userId;
    if (!from || !to) {
      return res.status(400).json({
        success: false,
        message: 'Both from and to booking hours are required in HH:MM format'
      });
    }
    if (!currentTimeZoneId) {
        return res.status(404).json({ success: false, message: 'Time zone id is required' });
      }
    const defaultTimeZone = await TimeZoneModel.findByIdAndUpdate(
      currentTimeZoneId,
      {
        $set: {
          'defaultBookingHours.from': from,
          'defaultBookingHours.to': to,
          setBy: adminId,
        }
      },
      { new: true, runValidators: true }
    );
    res
      .status(201)
      .json({
        success: true,
        message: 'Default booking hours set successfully',
        data: defaultTimeZone,
      });
  }
  catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to set default booking hours' });
  }
}

export const setCancellationTimeBeforeBooking = async (req: Request, res: Response) => {
  try {
    const {
      currentTimeZoneId,
      cancellationTimeBeforeBooking,
      cancellationFeePercentage
    } = req.body;
    const adminId = (req as any).user?.userId;
    if (!cancellationTimeBeforeBooking) {
      return res.status(400).json({
        success: false,
        message: 'Cancellation time before booking is required'
      });
    }
    if (!currentTimeZoneId) {
      return res.status(404).json({ success: false, message: 'Time zone id is required' });
    }
    const defaultTimeZone = await TimeZoneModel.findByIdAndUpdate(
      currentTimeZoneId,
      {
        $set: {
          cancellationTimeBeforeBooking,
          cancellationFeePercentage,
          setBy: adminId,
        }
      },
      { new: true, runValidators: true }
    );
    res
      .status(201)
      .json({
        success: true,
        message: 'Cancellation time before booking set successfully',
        data: defaultTimeZone,
      });
  }
  catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to set cancellation time before booking' });
  }
}

export const getDefaultTimeZone = async (req: Request, res: Response) => {
  try {
    const defaultTimeZone = await TimeZoneModel.findOne({ isActive: true });
    res
      .status(200)
      .json({ success: true, message: 'Default time zone fetched successfully', data: defaultTimeZone });
  }
  catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to get default time zone' });
  }
}