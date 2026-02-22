import { Request, Response } from 'express';
import { ProfessionalProfileModel } from '../../models/professionalProfile';
import { uploadToS3, deleteFromS3 } from '../../utils/s3';
import { UserModel } from '../../models/userModel';
import { ProfessionalService } from '../../models/professionalService';

const getOrCreateProfile = async (userId: string) => {
  let profile = await ProfessionalProfileModel.findOne({ user: userId });
  if (!profile) {
    profile = new ProfessionalProfileModel({
      user: userId,
      profilePicture: '',
      dob: null,
      gender: '',
      location: undefined,
      country: '',
      workingHours: [],
      about: '',
      portfolio: [],
    });
  }
  return profile;
};

export const createOrUpdateProfile = async (req: Request, res: Response) => {
  try {
    const userId = req.user?.userId;
    const user = await UserModel.findById(userId);
    if (!user) {
      return res.status(404).json({ success: false, message: 'User not found' });
    }
    const userEmail = user.email;

    let { 
      name, 
      phone, 
      speciality, 
      dob, 
      gender, 
      location, 
      workingHours, 
      country,
      about, 
      profilePicture, 
      portfolio 
    } = req.body || {};

    // Parse JSON string fields from multipart form
    const parseJsonField = (val: any) => {
      if (typeof val === 'string') {
        const trimmed = val.trim();
        if (trimmed.startsWith('[') || trimmed.startsWith('{')) {
          try {
            return JSON.parse(trimmed);
          } catch {
            return undefined;
          }
        }
      }
      return val;
    };

    location = parseJsonField(location);
    country = parseJsonField(country);
    workingHours = parseJsonField(workingHours);
    speciality = parseJsonField(speciality);
    portfolio = parseJsonField(portfolio);

    // Update User model fields
    if (name !== undefined) user.name = name;
    if (phone !== undefined) user.phone = phone;
    if (speciality !== undefined) {
      if (Array.isArray(speciality) && speciality.length > 0) {
        user.speciality = speciality;
      }
    }

    await user.save();

    const profile = await getOrCreateProfile(userId as string);
    const isNew = profile.isNew;

    // Normalize uploaded files array
    const uploadedFiles: Express.Multer.File[] = [
      ...(req.file ? [req.file] : []),
      ...(Array.isArray(req.files) ? req.files : [])
    ];
    const profilePicFile = uploadedFiles.find((f) => f.fieldname === 'profilePicture');

    if (profilePicFile) {
      if (profile.profilePicture) {
        await deleteFromS3(profile.profilePicture);
      }
      const fileUrl = await uploadToS3(profilePicFile, 'professional-profile-pictures', userEmail);
      profile.profilePicture = fileUrl;
    } else if (typeof profilePicture === 'string' && profilePicture.trim()) {
      profile.profilePicture = profilePicture.trim();
    } 

    // Handle portfolio: existing URLs from body + new files uploaded
    const portfolioFiles = uploadedFiles.filter((f) => f.fieldname === 'portfolio');
    const portfolioFieldSent = 'portfolio' in req.body || portfolioFiles.length > 0;
    
    // Collect existing URLs from the form data (can be string or array of strings)
    let newPortfolioUrls: string[] = [];
    if (portfolio) {
      if (Array.isArray(portfolio)) {
        newPortfolioUrls = portfolio.filter((url: any) => typeof url === 'string' && url.trim());
      } else if (typeof portfolio === 'string' && portfolio.trim()) {
        newPortfolioUrls = [portfolio.trim()];
      }
    }

    // Upload new portfolio files to S3
    for (const file of portfolioFiles) {
      const fileUrl = await uploadToS3(file, 'professional-portfolio', userEmail);
      newPortfolioUrls.push(fileUrl);
    }

    // Delete removed portfolio images from S3
    if (portfolioFieldSent) {
      const oldPortfolioUrls = profile.portfolio || [];
      const urlsToDelete = oldPortfolioUrls.filter((oldUrl) => !newPortfolioUrls.includes(oldUrl));
      
      // Delete removed images from S3
      for (const urlToDelete of urlsToDelete) {
        await deleteFromS3(urlToDelete);
      }
      
      // Update portfolio (can be empty if user removed all images)
      profile.portfolio = newPortfolioUrls;
    }

    if (dob !== undefined) profile.dob = new Date(dob);
    if (gender !== undefined) profile.gender = gender;
    if (location !== undefined) profile.location = location;
    if (country !== undefined) profile.country = country;
    if (workingHours !== undefined) profile.workingHours = workingHours;
    if (about !== undefined) profile.about = about;

    await profile.save();

    // Get updated user data without password
    const updatedUser = await UserModel.findById(userId).select('-password');

    return res.status(isNew ? 201 : 200).json({
      success: true,
      message: isNew ? 'Profile created' : 'Profile updated',
      data: {
        user: updatedUser,
        profile: profile
      }
    });
  } catch (error: any) {
    console.error('createOrUpdateProfile error:', error);
    // Surface validation / business rule errors from model validators (e.g., working hours)
    if (error?.name === 'ValidationError' || error?.message) {
      return res.status(400).json({
        success: false,
        message: error.message || 'Validation failed'
      });
    }
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const getProfessionDetails = async (req: Request, res: Response) => {
  try {
    const userId = req.user?.userId;

    const profile = await ProfessionalProfileModel.findOne({ user: userId });
    const firstService = await ProfessionalService.findOne({ professional: userId }).sort({ createdAt: 1 }).lean();
    const profileComplete = Boolean(profile) && Boolean(firstService) && Boolean(profile?.portfolio && profile?.portfolio.length > 0) && Boolean(profile?.subscriptionPlan);
    return res.json({
      success: true,
      message: profileComplete  ? 'Profile fetched successfully' : 'Profile not completed. Please complete your profile, first category, and first service.',
      data: {
        profile,
        firstService,
        hasProfile: Boolean(profile),
        hasPortfolio: Boolean(profile?.portfolio && profile?.portfolio.length > 0),
        hasService: Boolean(firstService),
        hasSubscription: Boolean(profile?.subscriptionPlan),
        profileComplete: Boolean(profile) && Boolean(firstService) && Boolean(profile?.portfolio && profile?.portfolio.length > 0),
      },
    });
  } catch (error: any) {
    console.error('getProfile error:', error);
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};
