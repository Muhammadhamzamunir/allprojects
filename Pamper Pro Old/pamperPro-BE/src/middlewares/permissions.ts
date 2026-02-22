import { Request, Response, NextFunction } from 'express';
import { UserModel } from '../models/userModel';
import { userRole } from '../utils/enums';

declare global {
  namespace Express {
    interface Request {
      fullUser?: any; 
    }
  }
}

/**
 * Middleware to require KYC verification
 * ALWAYS checks fresh data from database
 */
export const requireKYC = async (req: Request, res: Response, next: NextFunction) => {
  try {
    if (!req.user?.userId) {
      return res.status(401).json({
        success: false,
        message: 'Authentication required'
      });
    }

    // CRITICAL: Always fetch fresh data from database
    const user = await UserModel.findById(req.user.userId);
    
    if (!user) {
      return res.status(404).json({
        success: false,
        message: 'User not found'
      });
    }

    // Check if user is deleted or disabled
    if (user.isDeleted) {
      return res.status(403).json({
        success: false,
        message: 'Account no longer exists'
      });
    }

    if (user.isDisabled) {
      return res.status(403).json({
        success: false,
        message: 'Account is disabled'
      });
    }

    // CRITICAL: Check fresh KYC status from database, not JWT or frontend
    if (!user.kycVerified) {
      return res.status(403).json({
        success: false,
        message: 'KYC verification required to access this feature',
        kycRequired: true,
        personaStatus: user.personaStatus
      });
    }

    // Attach full user to request for use in controllers
    req.fullUser = user;
    next();
  } catch (error) {
    console.error('KYC verification error:', error);
    return res.status(500).json({
      success: false,
      message: 'Internal server error'
    });
  }
};

/**
 * Middleware to require specific roles
 * ALWAYS checks fresh data from database
 */
export const requireRole = (allowedRoles: userRole[]) => {
  return async (req: Request, res: Response, next: NextFunction) => {
    try {
      if (!req.user?.userId) {
        return res.status(401).json({
          success: false,
          message: 'Authentication required'
        });
      }
      const user = await UserModel.findById(req.user.userId);
      
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'User not found'
        });
      }

      if (user.isDeleted) {
        return res.status(403).json({
          success: false,
          message: 'Account no longer exists'
        });
      }

      if (user.isDisabled) {
        return res.status(403).json({
          success: false,
          message: 'Account is disabled'
        });
      }

      if (!allowedRoles.includes(user.role)) {
        return res.status(403).json({
          success: false,
          message: 'Insufficient permissions',
          requiredRoles: allowedRoles,
          userRole: user.role
        });
      }
      req.fullUser = user;
      next();
    } catch (error) {
      console.error('Role verification error:', error);
      return res.status(500).json({
        success: false,
        message: 'Internal server error'
      });
    }
  };
};

/**
 * Middleware to require both role AND KYC
 * ALWAYS checks fresh data from database
 * This is the most common middleware for professional features
 */
export const requireRoleAndKYC = (allowedRoles: userRole[]) => {
  return async (req: Request, res: Response, next: NextFunction) => {
    try {
      if (!req.user?.userId) {
        return res.status(401).json({
          success: false,
          message: 'Authentication required'
        });
      }
      const user = await UserModel.findById(req.user.userId);
      
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'User not found'
        });
      }
      if (user.isDeleted) {
        return res.status(403).json({
          success: false,
          message: 'Account no longer exists'
        });
      }

      if (user.isDisabled) {
        return res.status(403).json({
          success: false,
          message: 'Account is disabled'
        });
      }
      if (!allowedRoles.includes(user.role)) {
        return res.status(403).json({
          success: false,
          message: 'Insufficient permissions',
          requiredRoles: allowedRoles,
          userRole: user.role
        });
      }
      if (!user.kycVerified) {
        return res.status(403).json({
          success: false,
          message: 'KYC verification required for professionals',
          kycRequired: true,
          personaStatus: user.personaStatus
        });
      }

      req.fullUser = user;
      next();
    } catch (error) {
      console.error('Permission verification error:', error);
      return res.status(500).json({
        success: false,
        message: 'Internal server error'
      });
    }
  };
};

/**
 * Middleware to check if STAFF has required permission
 * ADMIN bypasses all permission checks (full access)
 * STAFF must have the permission in their permissions array
 * For write operations (POST/PUT/DELETE), requires isEdit: true
 * For read operations (GET), just requires permission to exist
 */
export const requirePermission = (permissionName: string) => {
  return async (req: Request, res: Response, next: NextFunction) => {
    try {
      // Get user from req.fullUser (set by requireRole middleware)
      const user = req.fullUser;
      
      if (!user) {
        return res.status(401).json({
          success: false,
          message: 'Authentication required'
        });
      }

      // ADMIN has full access - bypass permission check
      if (user.role === userRole.ADMIN) {
        return next();
      }

      // STAFF must have the permission
      if (user.role === userRole.STAFF) {
        if (!user.permissions || !Array.isArray(user.permissions)) {
          return res.status(403).json({
            success: false,
            message: 'No permissions assigned',
            requiredPermission: permissionName
          });
        }

        // Find the permission
        const permission = user.permissions.find(
          (p: any) => p.name === permissionName
        );

        if (!permission) {
          return res.status(403).json({
            success: false,
            message: 'Permission denied',
            requiredPermission: permissionName,
            userPermissions: user.permissions.map((p: any) => p.name)
          });
        }

        // Check if write operation requires edit permission
        const isWriteOperation = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(req.method);
        
        if (isWriteOperation && !permission.isEdit) {
          return res.status(403).json({
            success: false,
            message: 'Edit permission required for this operation',
            requiredPermission: permissionName,
            hasViewPermission: true,
            hasEditPermission: false
          });
        }
        // Permission check passed
        return next();
      }

      // Other roles not allowed
      return res.status(403).json({
        success: false,
        message: 'Access denied',
        requiredRole: [userRole.ADMIN, userRole.STAFF]
      });
    } catch (error) {
      console.error('Permission check error:', error);
      return res.status(500).json({
        success: false,
        message: 'Internal server error'
      });
    }
  };
};

