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
export const deleteAdmin = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    await UserModel.findByIdAndUpdate(id, { isDeleted: true });
    res.json({ success: true, message: 'Admin deleted successfully' });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to delete admin' });
  }
}

export const createStaff = async (req: Request, res: Response) => {
  try {
    const { name, email, password, phone, permissions } = req.body;
    const staff = await UserModel.create({ name, email, password, role: userRole.STAFF,phone, permissions });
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
    const { name, email, phone, permissions } = req.body;
    const staff = await UserModel.findByIdAndUpdate(id, { name, email, phone, permissions }, { new: true });
    res.json({ success: true, message: 'Staff updated successfully', data: staff });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to update staff' });
  }
}
