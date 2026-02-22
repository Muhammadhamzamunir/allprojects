import { Router } from 'express';
import { signup,verifyOtpAndRegister,resendOtp, login, forgetPassword,verifyForgotOtpAndResetPassword, logout, getCurrentUser } from '../controllers/authController';
import { validateOtpVerification,validateResendOtp } from '../middlewares/otpValidator';
import { storeUserValidation } from '../validations/user/storeUserValidation';
import { storeInquiry } from '../controllers/personaController';
import { authenticateToken } from '../middlewares/auth';

const router = Router();

// Public routes (no authentication required)
router.post('/signup', storeUserValidation, signup);
router.post('/verify-otp-register', validateOtpVerification, verifyOtpAndRegister);
router.post('/resend-otp', validateResendOtp, resendOtp);
router.post('/login', login);
router.post('/forget-password', forgetPassword);
router.post('/verify-otp-forget-password', validateOtpVerification, verifyForgotOtpAndResetPassword);
router.post('/logout', logout);

router.use(authenticateToken);
router.get('/me', getCurrentUser);
router.post('/persona/inquiries', storeInquiry);

export default router;