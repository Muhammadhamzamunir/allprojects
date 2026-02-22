import { body } from 'express-validator';
import { Request, Response, NextFunction } from 'express';
import { validateRequest } from '../../utils/validateRequest';
import { UserModel } from '../../models/userModel';
import { userRole } from '../../utils/enums';

export const storeUserValidation = [
  body('name').notEmpty().withMessage('Name is required'),
  body('email')
    .isEmail().withMessage('Invalid email address')
    .custom(async (email) => {
      const existingUser = await UserModel.findOne({ email });
      if (existingUser) {
        throw new Error('Email already in use');
      }
      return true;
    }),
  body('phone').notEmpty().withMessage('Phone is required'),
  body('password')
    .isLength({ min: 8 })
    .withMessage('Password must be at least 8 characters'),
  body('role')
    .notEmpty().withMessage('Role is required')
    .isIn(Object.values(userRole)).withMessage('Invalid role'),
  body('speciality').custom((speciality, { req }) => {
    if (req.body.role === userRole.PROFESSIONAL) {
      if (!speciality || !Array.isArray(speciality) || speciality.length === 0) {
        throw new Error('Speciality is required for professional users');
      }
    }
    return true;
  }),
  (req: Request, res: Response, next: NextFunction) => validateRequest(req, res, next),
];
