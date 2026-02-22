import { Request, Response } from 'express';
import { MaintenanceModeModel } from '../../models/maintenanceMode';

/**
 * Enable maintenance mode for clients or professionals
 * POST /api/admin/maintenance-mode/enable
 */
export const enableMaintenanceMode = async (req: Request, res: Response) => {
  try {
    const { isClientMaintenanceMode, isProfessionalMaintenanceMode, message, reason } = req.body;
    const adminId = (req as any).user?.userId;
    if (!isClientMaintenanceMode && !isProfessionalMaintenanceMode) {
      return res.status(400).json({
        success: false,
        message: 'At least one maintenance mode must be enabled (client or professional)'
      });
    }

    // Create new maintenance mode record
    const maintenanceMode = await MaintenanceModeModel.create({
      isClientMaintenanceMode: isClientMaintenanceMode,
      isProfessionalMaintenanceMode: isProfessionalMaintenanceMode,
      message: message || 'System is under maintenance. Please try again later.',
      reason: reason || null,
      enabledBy: adminId,
      enabledAt: new Date()
    });

    res.json({
      success: true,
      message: 'Maintenance mode enabled successfully',
      data: {
        maintenanceMode: {
          id: maintenanceMode._id,
          isClientMaintenanceMode: maintenanceMode.isClientMaintenanceMode,
          isProfessionalMaintenanceMode: maintenanceMode.isProfessionalMaintenanceMode,
          message: maintenanceMode.message,
          enabledAt: maintenanceMode.enabledAt
        }
      }
    });
  } catch (error: any) {
    console.error('Enable maintenance mode error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'Failed to enable maintenance mode'
    });
  }
};

/**
 * Disable maintenance mode
 * POST /api/admin/maintenance-mode/disable
 */
export const disableMaintenanceMode = async (req: Request, res: Response) => {
  try {
    const { isClientMaintenanceMode, isProfessionalMaintenanceMode, message, reason } = req.body;
    const adminId = (req as any).user?.userId;

    if (!isClientMaintenanceMode && !isProfessionalMaintenanceMode) {
      return res.status(400).json({
        success: false,
        message: 'Specify whether to disable client and/or professional maintenance mode'
      });
    }

    // Find active maintenance mode
    const activeMaintenanceMode = await MaintenanceModeModel.findOne({
      $or: [
        { isClientMaintenanceMode: true },
        { isProfessionalMaintenanceMode: true }
      ]
    }).sort({ createdAt: -1 });

    if (!activeMaintenanceMode) {
      return res.status(404).json({
        success: false,
        message: 'No active maintenance mode found'
      });
    }

    let updated = false;

    if (isClientMaintenanceMode && activeMaintenanceMode.isClientMaintenanceMode) {
      activeMaintenanceMode.isClientMaintenanceMode = false;
      updated = true;
    }

    if (isProfessionalMaintenanceMode && activeMaintenanceMode.isProfessionalMaintenanceMode) {
      activeMaintenanceMode.isProfessionalMaintenanceMode = false;
      updated = true;
    }

    if (!updated) {
      return res.status(400).json({
        success: false,
        message: 'Selected maintenance mode is not currently active'
      });
    }

    if (typeof message === 'string') {
      activeMaintenanceMode.message = message;
    }

    if (typeof reason === 'string' || reason === null) {
      activeMaintenanceMode.reason = reason;
    }

    if (!activeMaintenanceMode.isClientMaintenanceMode && !activeMaintenanceMode.isProfessionalMaintenanceMode) {
      activeMaintenanceMode.disabledAt = new Date();
      activeMaintenanceMode.disabledBy = adminId;
    }

    await activeMaintenanceMode.save();

    res.json({
      success: true,
      message: 'Maintenance mode updated successfully',
      data: {
        maintenanceMode: {
          id: activeMaintenanceMode._id,
          isClientMaintenanceMode: activeMaintenanceMode.isClientMaintenanceMode,
          isProfessionalMaintenanceMode: activeMaintenanceMode.isProfessionalMaintenanceMode,
          disabledAt: activeMaintenanceMode.disabledAt
        }
      }
    });
  } catch (error: any) {
    console.error('Disable maintenance mode error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'Failed to disable maintenance mode'
    });
  }
};


 export const getMaintenanceMode = async (req: Request, res: Response) => {
  try {
    const maintenanceMode = await MaintenanceModeModel.findOne()
      .sort({ createdAt: -1 })
      .limit(1);
    res.json({
      success: true,
      message: 'Maintenance mode fetched successfully',
      data: maintenanceMode
    });
  }
 catch (error: any) {
  res.status(500).json({
    success: false,
    message: error.message || 'Failed to get maintenance mode'
  });
 }
};
