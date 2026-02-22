import { Request, Response, NextFunction } from 'express';
import { MaintenanceModeModel } from '../models/maintenanceMode';
import { userRole } from '../utils/enums';

/**
 * Middleware to check if maintenance mode is enabled for the user's role
 * Blocks API requests if maintenance mode is active for client or professional
 */
/**
 * Middleware specifically for client routes
 */
export const checkClientMaintenanceMode = async (
  req: Request,
  res: Response,
  next: NextFunction
) => {
  try {
    const maintenanceMode = await MaintenanceModeModel.findOne({
      isClientMaintenanceMode: true
    })
      .sort({ createdAt: -1 })
      .limit(1);

    if (maintenanceMode) {
      return res.status(503).json({
        success: false,
        message: maintenanceMode.message || 'System is under maintenance for clients. Please try again later.',
        maintenanceMode: true,
        role: 'client',
        enabledAt: maintenanceMode.enabledAt
      });
    }

    next();
  } catch (error: any) {
    console.error('Client maintenance mode check error:', error);
    next();
  }
};

/**
 * Middleware specifically for professional routes
 */
export const checkProfessionalMaintenanceMode = async (
  req: Request,
  res: Response,
  next: NextFunction
) => {
  try {
    const maintenanceMode = await MaintenanceModeModel.findOne({
      isProfessionalMaintenanceMode: true
    })
      .sort({ createdAt: -1 })
      .limit(1);

    if (maintenanceMode) {
      return res.status(503).json({
        success: false,
        message: maintenanceMode.message || 'System is under maintenance for professionals. Please try again later.',
        maintenanceMode: true,
        role: 'professional',
        enabledAt: maintenanceMode.enabledAt
      });
    }

    next();
  } catch (error: any) {
    console.error('Professional maintenance mode check error:', error);
    next();
  }
};

