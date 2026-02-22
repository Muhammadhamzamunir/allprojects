import { Request, Response } from 'express';
import { MaintenanceModeModel } from '../../models/maintenanceMode';

/**
 * Set maintenance mode for clients and/or professionals
 * POST /api/admin/maintenance-mode
 * Body: { isClientMaintenanceMode: boolean, isProfessionalMaintenanceMode: boolean }
 */
export const setMaintenanceMode = async (req: Request, res: Response) => {
  try {
    const { isClientMaintenanceMode, isProfessionalMaintenanceMode } = req.body;
    const adminId = (req as any).user?.userId;

    // Validate input
    if (typeof isClientMaintenanceMode !== 'boolean' || typeof isProfessionalMaintenanceMode !== 'boolean') {
      return res.status(400).json({
        success: false,
        message: 'Both isClientMaintenanceMode and isProfessionalMaintenanceMode must be boolean values'
      });
    }

    // Find the latest maintenance mode record
    const existingMaintenanceMode = await MaintenanceModeModel.findOne()
      .sort({ createdAt: -1 })
      .limit(1);

    // Determine if we're enabling or disabling
    const isEnabling = isClientMaintenanceMode || isProfessionalMaintenanceMode;
    const isDisabling = !isClientMaintenanceMode && !isProfessionalMaintenanceMode;

    let maintenanceMode;

    if (existingMaintenanceMode) {
      // Update existing record
      existingMaintenanceMode.isClientMaintenanceMode = isClientMaintenanceMode;
      existingMaintenanceMode.isProfessionalMaintenanceMode = isProfessionalMaintenanceMode;
      existingMaintenanceMode.lastUpdatedBy = adminId;
      await existingMaintenanceMode.save();
      maintenanceMode = existingMaintenanceMode;
    } else {
      // Create new record if none exists
      if (isDisabling) {
        return res.status(400).json({
          success: false,
          message: 'Cannot disable maintenance mode when no active maintenance mode exists'
        });
      }

      maintenanceMode = await MaintenanceModeModel.create({
        isClientMaintenanceMode: isClientMaintenanceMode,
        isProfessionalMaintenanceMode: isProfessionalMaintenanceMode,
        lastUpdatedBy: adminId
      });
    }

    const action = isEnabling ? 'updated' : 'disabled';
    res.json({
      success: true,
      message: `Maintenance mode ${action} successfully`,
      data: {
        maintenanceMode: {
          id: maintenanceMode._id,
          isClientMaintenanceMode: maintenanceMode.isClientMaintenanceMode,
          isProfessionalMaintenanceMode: maintenanceMode.isProfessionalMaintenanceMode
        }
      }
    });
  } catch (error: any) {
    console.error('Set maintenance mode error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'Failed to set maintenance mode'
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
