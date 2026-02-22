import { Request, Response } from 'express';
import { PlatformConfigurationModel } from '../../models/platformConfiguration';

export const setDefaultTimeZone = async (req: Request, res: Response) => {
  try {
    const {
      timezone
    } = req.body;
    const adminId = (req as any).user?.userId;
    if (!timezone) {
      return res.status(400).json({ success: false, message: 'Timezone is required' });
    }
    const defaultTimeZone = await PlatformConfigurationModel.findOneAndUpdate(
      {},
      {
        timezone,
        lastUpdatedBy: adminId,
      },
      { new: true, upsert: true, runValidators: true }
    );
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
      .json({ success: false, message: 'Failed to set default time zone', error: error.message });
  }
};

// export const setDefaultBookingHours = async (req: Request, res: Response) => {
//   try {
//     const {
//      currentTimeZoneId,
//      to,
//      from
//     } = req.body;
//     const adminId = (req as any).user?.userId;
//     if (!from || !to) {
//       return res.status(400).json({
//         success: false,
//         message: 'Both from and to booking hours are required in HH:MM format'
//       });
//     }
//     if (!currentTimeZoneId) {
//         return res.status(404).json({ success: false, message: 'Time zone is required' });
//       }
//     const defaultTimeZone = await PlatformConfigurationModel.findByIdAndUpdate(
//       currentTimeZoneId,
//       {
//         $set: {
//           'defaultBookingHours.from': from,
//           'defaultBookingHours.to': to,
//           lastUpdatedBy: adminId,
//         }
//       },
//       { new: true, runValidators: true }
//     );
//     res
//       .status(201)
//       .json({
//         success: true,
//         message: 'Default booking hours set successfully',
//         data: defaultTimeZone,
//       });
//   }
//   catch (error: any) {
//     res
//       .status(500)
//       .json({ success: false, message: error.message || 'Failed to set default booking hours' });
//   }
// }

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
      return res.status(404).json({ success: false, message: 'Time zone is required' });
    }
    const defaultTimeZone = await PlatformConfigurationModel.findByIdAndUpdate(
      currentTimeZoneId,
      {
        $set: {
          cancellationTimeBeforeBooking,
          cancellationFeePercentage,
          lastUpdatedBy: adminId,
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

export const setRescheduleTimeBeforeBooking = async (req: Request, res: Response) => {
  try {
    const { currentTimeZoneId, rescheduleTimeBeforeBooking } = req.body;
    const adminId = (req as any).user?.userId;
    if (!rescheduleTimeBeforeBooking) {
      return res.status(400).json({
        success: false,
        message: 'Reschedule time before booking is required',
      });
    }
    const defaultTimeZone = await PlatformConfigurationModel.findByIdAndUpdate(
      currentTimeZoneId,
      {
        $set: {
          rescheduleTimeBeforeBooking,
          lastUpdatedBy: adminId,
        },
      },
      { new: true, runValidators: true }
    );
    res.status(201).json({
      success: true,
      message: 'Reschedule time before booking set successfully',
      data: defaultTimeZone,
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: 'Failed to set reschedule time before booking',
      error: error.message,
    });
  }
};

export const getPlatformConfiguration = async (req: Request, res: Response) => {
  try {
    const platformConfiguration = await PlatformConfigurationModel.findOne({});
    
    if (!platformConfiguration) {
      return res.status(200).json({ 
        success: false, 
        message: 'No platform configuration found' 
      });
    }
    
    res
      .status(200)
      .json({ success: true, message: 'Platform configuration fetched successfully', data: platformConfiguration });
  }
  catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: error.message || 'Failed to get platform configuration' });
  }
}

export const setContactInfo = async (req: Request, res: Response) => {
  try {
    const { email, phone } = req.body;
    const adminId = (req as any).user?.userId;
    if (!email || !phone) { 
      return res.status(400).json({ success: false, message: 'Email and phone are required' });
    }
    const contactInfo = await PlatformConfigurationModel.findOneAndUpdate(
      {},
      {
        $set: { email, phone, lastUpdatedBy: adminId }
      },
      { new: true, runValidators: true, upsert: true }
    );
    res.status(201).json({ success: true, message: 'Contact info set successfully', data: contactInfo });
  } catch (error: any) {
    res.status(500).json({ success: false, message: 'Failed to set contact info', error: error.message });
  }
}
export const setPlatformFee = async (req: Request, res: Response) => {
  try {
    const { platformFee } = req.body;
    // platform fee is a percentage of the service cost
    const adminId = (req as any).user?.userId;
    if (!platformFee) {
      return res.status(400).json({ success: false, message: 'Platform fee is required' });
    }

    const updatedPlatformFee = await PlatformConfigurationModel.findOneAndUpdate(
      {},
      {
        $set: { platformFee, lastUpdatedBy: adminId }
      },
      { new: true, runValidators: true, upsert: true }
    );
    res.status(201).json({ success: true, message: 'Platform fee set successfully', data: updatedPlatformFee });
  } 
  catch (error: any) {
    res.status(500).json({ success: false, message: 'Failed to set platform fee', error: error.message });
  }
}
