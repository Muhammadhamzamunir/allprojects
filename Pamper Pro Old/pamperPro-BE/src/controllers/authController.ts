import { Request, Response } from 'express';
import { UserModel, IUser } from '../models/userModel';
import { generateToken } from '../utils/jwt';
import { userRole } from '../utils/enums';
import { generateOtp } from '../utils/otp';
import { Types } from 'mongoose';
import { OtpType } from '../utils/enums';
import { renderTemplate } from '../utils/template';
import { sendEmail } from '../utils/email';
import { verifyOtp } from '../utils/otp';

interface UserResponse extends Omit<IUser, 'password' | 'comparePassword'> {
  password?: string;
}

export const signup = async (req: Request, res: Response) => {
  try {
    const { name, email, phone, password, role, speciality, kycImageUrl } = req.body;

    const userData: any = {
      name,
      email,
      phone,
      password,
      role,
      speciality,
      kycImageUrl,
    };
    const user = new UserModel(userData);

    const savedUser = await user.save();
    const userIdStr = (savedUser._id as Types.ObjectId).toString();
    const otp = await generateOtp(userIdStr, OtpType.SIGNUP, 6, user.email);
    const confirmLink = `${process.env.API_BASE_URL}/auth/verify-otp-register-link/${user.email}?otp=${otp}`;
    const emailHtml = await renderTemplate('otp-verification', {
      name,
      otp,
      confirmLink,
    });

    await sendEmail({
      to: email,
      subject: 'Verify Your Email - PamperPro',
      html: emailHtml,
    });

    res.status(200).json({
      success: true,
      message: 'OTP Sent-Please check your email inbox (including spam folder) for the OTP.',
      data: { name: savedUser?.name, email: savedUser?.email },
    });
  } catch (error: any) {
    console.error('Signup error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred during registration'
    });
  }
};

export const verifyOtpAndRegister = async (req: Request, res: Response) => {
  try {
    const { email, otp } = req.body;
    if (!email || !otp) {
      return res.status(400).json({ success: false, message: 'Email and OTP are required' });
    }
    const user = await UserModel.findOne({ email });
    if (!user) {
      return res.status(400).json({ success: false, message: 'user donot exist' });
    }
    if (user.signupOtpVerified) {
      return res.status(200).json({ success: true, message: 'email already verified' });
    }
    const ok = await verifyOtp((user._id as Types.ObjectId).toString(), OtpType.SIGNUP, otp);
    if (!ok) {
      return res.status(400).json({ success: false, message: 'Invalid or expired OTP' });
    }
    user.signupOtpVerified = true;
    await user.save();
    const token = generateToken(user);
    const userResponse: UserResponse = user.toObject();
    delete (userResponse as any).password;
    const html = await renderTemplate('welcome', { name: user.name });
    try {
      await sendEmail({ to: email, subject: 'Welcome to PamperPro! The starting point for Luxury Beauty, Health & Wellness', html });
    } catch (e) {
      console.error('sendEmail failed:', e);
    }
    return res.json({
      success: true,
      message: 'Email Verified-Your account has been successfully verified.',
      data: { user: userResponse, token }
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred during OTP verification'
    });
  }
};

export const resendOtp = async (req: Request, res: Response) => {
  try {
    const { email } = req.body;
    if (!email) return res.status(400).json({ success: false, message: 'Email is required' });
    const user = await UserModel.findOne({ email });
    if (!user || user.signupOtpVerified) {
      return res.json({ success: true, message: 'If the account exists, a new OTP has been sent.' });
    }
    const otp = await generateOtp((user._id as Types.ObjectId).toString(), OtpType.SIGNUP, 6, user.email);
    const html = await renderTemplate('resend-otp', { name: user.name, otp});
    try {
      await sendEmail({ to: email, subject: 'PamperPro Resend OTP Request', html });
    } catch (e) {
      console.error('sendEmail failed:', e);
    }
    return res.json({ success: true, message: 'If the account exists, a new OTP has been sent.' });    
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while resending OTP'
    });
  }
};

export const login = async (req: Request, res: Response) => {
  try {
    const { email, password } = req.body;
    const user = await UserModel.findOne({ email }).select('+password');
    if (!user) {
      return res.status(400).json({
        success: false,
        message: 'Email doesn\'t exists'
      });
    }
    if (user.isDeleted) {
      return res.status(400).json({
        success: false,
        message: 'Unable to login-User no longer exists.'
      });
    }
    if (user.isDisabled) {
      return res.status(403).json({
        success: false,
        message: 'Unable to login-Your account is temporarily disabled by our team'
      });
    }
    if(!user?.signupOtpVerified){
      return res.status(400).json({
        success: false,
        message: 'user is not verified, check email for verification'
      });
    }

    // Verify password
    const isPasswordValid = await user.comparePassword(password);
    if (!isPasswordValid) {
      return res.status(400).json({
        success: false,
        message: 'Invalid credentials-Please check your email and password.'
      });
    }

    const token = generateToken(user);

    const userResponse: UserResponse = user.toObject();
    delete userResponse.password;
    user.lastActivity = {
      activityName: 'login',
      datetime: new Date()
    };
    await user.save();
    res.json({
      success: true,
      message: 'Login Successful-Welcome back!',
      data: {
        user: userResponse,
        token
      }
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred during login'
    });
  }
  
};
export const forgetPassword = async (req: any, res: Response) => {
  try {
    const { email } = req.body;
    if(!email){
      return res.status(400).json({success: false, message: 'email is required.'})
    }
    const user = await UserModel.findOne({email});
    if(!user){
      return res.status(400).json({success: false, message: 'cannot find user, signup first'})
    }
    const otp = await generateOtp((user._id as Types.ObjectId).toString(), OtpType.FORGOT_PASSWORD, 6, user.email);
    const url = `${process.env.APP_URL}/new-password?email=${user.email}&otp=${otp}`
    const html = await renderTemplate("forget-password", { name: user.name, otp,resetLink:url  });
    try {
      await sendEmail({ to: email, subject: 'PamperPro password reset code', html });
    } catch (e) {
      console.error('sendEmail failed:', e);
    }
    return res.json({ success: true, message: 'If the account exists, a new OTP has been sent.' });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while changing password'
    });
  }
};
export const verifyForgotOtpAndResetPassword = async (req: Request, res: Response) => {
  try {
    const { email, otp, newPassword } = req.body;

    if (!email || !otp || !newPassword) {
      return res.status(400).json({
        success: false,
        message: "Email, OTP and newPassword are required"
      });
    }

    const user = await UserModel.findOne({ email });
    if (!user) {
      return res.status(400).json({ success: false, message: "cannot find user, signup first" });
    }
    const ok = await verifyOtp(
      (user._id as Types.ObjectId).toString(),
      OtpType.FORGOT_PASSWORD,
      otp
    );

    if (!ok) {
      return res.status(400).json({ success: false, message: "Invalid or expired OTP" });
    }
    user.password = newPassword;
    await user.save();
    const token = generateToken(user);
    return res.json({
      success: true,
      message: "Password Reset-Your password has been successfully reset.",
      data: { token }
    });
  } catch (error: any) {
    console.error("verifyForgotOtpAndResetPassword error:", error);
    return res.status(500).json({
      success: false,
      message: error.message || "An error occurred during password reset"
    });
  }
};

export const getCurrentUser = async (req: Request, res: Response) => {
  try {

    if (!req.user?.userId) {
      return res.status(401).json({
        success: false,
        message: 'Authentication required'
      });
    }

    const user = await UserModel.findById(req.user.userId).select('-password');
    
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

    res.json({
      success: true,
      message: 'User data retrieved successfully',
      data: { user }
    });
  } catch (error: any) {
    console.error('getCurrentUser error:', error);
    res.status(500).json({
      success: false,
      message: error.message || 'An error occurred while fetching user data'
    });
  }
};

export const logout = async (req: Request, res: Response) => {
  return res.json({
    success: true,
    message: "Logged out successfully"
  });
};