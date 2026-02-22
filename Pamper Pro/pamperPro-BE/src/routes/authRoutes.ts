import { Router } from 'express';
import { signup,verifyOtpAndRegister,resendOtp, login, forgetPassword,verifyForgotOtpAndResetPassword, validateResetToken, logout, getCurrentUser, updatePassword } from '../controllers/authController';
import { validateOtpVerification,validateResendOtp, validateResetToken as validateResetTokenMiddleware, validateResetPassword } from '../middlewares/otpValidator';
import { storeUserValidation } from '../validations/user/storeUserValidation';
import { storeInquiry } from '../controllers/personaController';
import { authenticateToken } from '../middlewares/auth';

const router = Router();

// Public routes (no authentication required)
router.post('/signup', storeUserValidation, signup);
router.post('/verify-otp-register', validateOtpVerification, verifyOtpAndRegister);
router.post('/resend-otp', validateResendOtp, resendOtp);
router.post('/login', login);
router.post('/forgot-password', forgetPassword);
router.post('/validate-reset-password-token', validateResetTokenMiddleware, validateResetToken);
router.post('/reset-password', validateResetPassword, verifyForgotOtpAndResetPassword);
router.post('/logout', authenticateToken, logout);
router.post('/update-password', authenticateToken, updatePassword);

router.use(authenticateToken);
router.get('/me', getCurrentUser);
router.post('/persona/inquiries', storeInquiry);

export default router;