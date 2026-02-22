import { Request, Response } from 'express';
import { ClientProfileModel } from '../../models/clientProfile';
import { uploadToS3, deleteFromS3 } from '../../utils/s3';
import { UserModel } from '../../models/userModel';
import mongoose from 'mongoose';


const getOrCreateProfile = async (userId: string) => {
  let profile = await ClientProfileModel.findOne({ user: userId });
  if (!profile) {
    profile = new ClientProfileModel({
      user: userId,
      profilePicture: '',
      dob: null,
      gender: 'not specified',
      homeAddress: undefined,
      workAddress: undefined,
      customAddresses: [],
      country: '',
    });
  }
  return profile;
};
export const createOrUpdateProfile = async (req: any, res: Response) => {
  try {
    const userId = req.user?.userId;
    const user = await UserModel.findById(userId).select('email');
    const userEmail = user?.email;
    
    let { dob, gender, homeAddress, workAddress, customAddresses, country, name, phone,profilePicture } = req.body || {};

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

    homeAddress = parseJsonField(homeAddress);
    workAddress = parseJsonField(workAddress);
    customAddresses = parseJsonField(customAddresses);

    const profile = await getOrCreateProfile(userId);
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

    // Update fields
    if (dob !== undefined) profile.dob = new Date(dob);
    if (gender !== undefined) profile.gender = gender;
    if (country !== undefined) profile.country = country;
    if (homeAddress !== undefined) profile.homeAddress = homeAddress;
    if (workAddress !== undefined) profile.workAddress = workAddress;
    if (customAddresses !== undefined) profile.customAddresses = customAddresses;

    const userData = await UserModel.findByIdAndUpdate(userId, { name, phone }, { new: true });

    await profile.save();

    return res.status(isNew ? 201 : 200).json({
      success: true,
      message: isNew ? 'Profile created' : 'Profile updated',
      data: { profile, user: userData }
    });
  } catch (error: any) {
    console.error('createOrUpdateProfile error:', error);
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const getProfile = async (req: any, res: Response) => {
  try {
    const userId = req.user?.userId;
    if (!userId) {
      return res.status(401).json({ success: false, message: 'Unauthorized' });
    }

    const profile = await ClientProfileModel.findOne({ user: userId }).populate('user', 'name email phone');

    if (!profile) {
      return res.status(404).json({ success: false, message: 'Profile not found' });
    }

    return res.json({ success: true, data: profile });
  } catch (error: any) {
    console.error('getProfile error:', error);
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const getAddresses = async (req: any, res: Response) => {
  try {
    const userId = req.user?.userId;
    if (!userId) {
      return res.status(401).json({ success: false, message: 'Unauthorized' });
    }

    const profile = await ClientProfileModel.findOne({ user: userId });
    if (!profile) {
      return res.status(200).json({ success: true, data: {
        homeAddress: null,
        workAddress: null,
        customAddresses: []
      } });
    }

    return res.status(200).json({ success: true, data: {
      homeAddress: profile.homeAddress,
      workAddress: profile.workAddress,
      customAddresses: profile.customAddresses
    } });
  } catch (error: any) {
    console.error('getAddresses error:', error);
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const AddOrUpdateAddress = async (req: any, res: Response) => {
  try {
    const userId = req.user?.userId;
    const { homeAddress, workAddress, customAddresses } = req.body;
    const profile = await getOrCreateProfile(userId);
    
    if (homeAddress !== undefined) profile.homeAddress = homeAddress;
    if (workAddress !== undefined) profile.workAddress = workAddress;
    if (customAddresses !== undefined) profile.customAddresses = customAddresses;
    
    const updatedProfile = await profile.save();
    
    return res.status(200).json({ 
      success: true, 
      message: 'Address added successfully', 
      data: updatedProfile 
    });
  } catch (error: any) {
    return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
};

export const deleteAccount = async (req: any, res: Response) => {
  const session = await mongoose.startSession();
  session.startTransaction();
  const { reason } = req.body;
  if (!reason) {
    return res.status(400).json({ success: false, message: 'Reason is required for account deletion' });
  }

  try {
    const userId = req.user?.userId;
    if (!userId) {
      return res.status(401).json({ success: false, message: 'Unauthorized' });
    }

    const user = await UserModel.findById(userId).session(session);
    if (!user) {
      await session.abortTransaction();
      return res.status(404).json({ success: false, message: 'User not found' });
    }

    const userProfile = await ClientProfileModel
      .findOne({ user: userId })
      .session(session);

    if (!userProfile) {
      await session.abortTransaction();
      return res.status(404).json({ success: false, message: 'User profile not found' });
    }

    await UserModel.updateOne(
      { _id: userId },
      { $set: { isDeleted: true } },
      { session }
    );

    await ClientProfileModel.updateOne(
      { user: userId },
      { $set: { isDeleted: { status: true, reason: reason } } },
      { session }
    );

    await session.commitTransaction();
    session.endSession();

    return res.status(200).json({
      success: true,
      message: 'Account deleted successfully'
    });

  } catch (error: any) {
    await session.abortTransaction();
    session.endSession();

    console.error('deleteAccount error:', error);
    return res.status(500).json({
      success: false,
      message: 'Server error',
      error: error.message
    });
  }
};
