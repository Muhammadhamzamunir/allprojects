import { Request, Response } from 'express';
import { UserModel } from '../../models/userModel';
import { userRole } from '../../utils/enums';

export const createAdmin = async (req: Request, res: Response) => {
  try {
    const { name, email, password, phone } = req.body;
    const admin = await UserModel.create({ name, email, password, phone, role: userRole.ADMIN });
    res.status(201).json({ success: true, message: 'Admin created successfully', data: admin });
  }
  catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to create admin' });
  }
}
export const getAdminById = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const admin = await UserModel.findById(id).select('-password');
    res.json({ success: true, message: 'Admin fetched successfully', data: admin });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to fetch admin' });
  }
}
export const getAllAdmin = async (req: Request, res: Response) => {
  try {
    const page = Number(req.query.page) || 1;
    const limit = Number(req.query.limit) || 10;
    const skip = (page - 1) * limit;
    const admins = await UserModel.find({ role: userRole.ADMIN, isDeleted: false })
      .select('-password')
      .skip(skip)
      .limit(limit);
    res.json({ success: true, message: 'Admins fetched successfully', data: admins });
  } catch (error: any) {
    res.status(500).json({ success: false, message: 'Failed to fetch admins', error: error.message });
  }
}
export const deleteAdmin = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    await UserModel.findByIdAndUpdate(id, { isDeleted: true });
    res.json({ success: true, message: 'Admin deleted successfully' });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to delete admin' });
  }
}
export const updateAdmin = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const { name, email, phone } = req.body;
    const updateData: any = { name, email, phone };
    const admin = await UserModel.findByIdAndUpdate(id, updateData, { new: true });
    res.json({ success: true, message: 'Admin updated successfully', data: admin });
  }
    catch (error: any) {
      res.status(500).json({ success: false, message: 'Failed to update admin', error: error.message });
    }
}

export const createStaff = async (req: Request, res: Response) => {
  try {
    const { name, email, password, phone, permissions, hasAllAccess } = req.body;
    const staff = await UserModel.create({ 
      name, 
      email, 
      password, 
      role: userRole.STAFF,
      phone, 
      permissions: hasAllAccess ? [] : permissions,
      hasAllAccess: hasAllAccess || false,
      signupOtpVerified: true
    });
    res.status(201).json({ success: true, message: 'Staff created successfully', data: staff });
  }
  catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to create staff' });
  }
}
export const getStaffById = async (req: Request, res: Response) => {
    try {
      const { id } = req.params;
      const staff = await UserModel.findById(id).select('-password');
      res.json({ success: true, message: 'Staff fetched successfully', data: staff });
    } catch (error: any) {
      res.status(500).json({ success: false, message: error.message || 'Failed to fetch staff' });
    }
  }
export const getAllStaff = async (req: Request, res: Response) => {
  try {
    const page = Number(req.query.page) || 1;
    const limit = Number(req.query.limit) || 10;
    const skip = (page - 1) * limit;
    const staff = await UserModel.find({ role: userRole.STAFF, isDeleted: false })
      .select('-password')
      .skip(skip)
      .limit(limit);
    res.json({ success: true, message: 'Staff fetched successfully', data: staff });
  } catch (error: any) {
    res.status(500).json({ success: false, message: 'Failed to fetch staff', error: error.message });
  }
}
  export const deleteStaff = async (req: Request, res: Response) => {
    try {
      const { id } = req.params;
      await UserModel.findByIdAndUpdate(id, { isDeleted: true });
      res.json({ success: true, message: 'Staff deleted successfully' });
    } catch (error: any) {
      res.status(500).json({ success: false, message: error.message || 'Failed to delete staff' });
    }
  }
export const updateStaff = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const { name, email, phone, permissions, hasAllAccess } = req.body;
    const updateData: any = { name, email, phone };
    
    // If hasAllAccess is true, set permissions to empty array
    if (hasAllAccess !== undefined) {
      updateData.hasAllAccess = hasAllAccess;
      updateData.permissions = hasAllAccess ? [] : permissions;
    } else if (permissions !== undefined) {
      updateData.permissions = permissions;
    }
    
    const staff = await UserModel.findByIdAndUpdate(id, updateData, { new: true });
    res.json({ success: true, message: 'Staff updated successfully', data: staff });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to update staff' });
  }
}
