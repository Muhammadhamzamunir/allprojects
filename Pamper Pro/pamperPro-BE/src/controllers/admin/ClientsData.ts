import { Request, Response } from 'express';
import { UserModel } from '../../models/userModel';
import { userRole } from '../../utils/enums';
import { ClientProfileModel } from '../../models/clientProfile';
import { getPaginationParams, getPaginationMeta } from '../../utils/pagination';

export const getAllClients = async (req: Request, res: Response) => {
    try {
      const { page, limit, skip } = getPaginationParams(req);
  
      const { search } = req.query;
      const query: any = {
        role: userRole.CLIENT,
        isDeleted: false,
        signupOtpVerified: true
      };
  
      if (search) {
        query.$or = [
          { name: { $regex: search, $options: 'i' } },
          { email: { $regex: search, $options: 'i' } }
        ];
      }
  
      const total = await UserModel.countDocuments(query);
  
      const users = await UserModel.find(query)
        .select('-password')
        .sort({ createdAt: -1 })
        .skip(skip)
        .limit(limit)
        .lean();
  
      const userIds = users.map(u => u._id);
      const profiles = await ClientProfileModel.find({ user: { $in: userIds } }).lean();
      const profileMap = new Map(profiles.map(p => [p.user.toString(), p]));

      const clients = users.map(user => ({
        ...user,
        profile: profileMap.get(user._id.toString()) || null
      }));

      res.json({
        success: true,
        message: 'All clients fetched successfully',
        data: {
          clients,
          pagination: getPaginationMeta(total, page, limit)
        }
      });
  
    } catch (error: any) {
      console.error('Get all clients error:', error);
      return res.status(500).json({
        success: false,
        message: 'Internal server error',
        error: error.message
      });
    }
};
export const getClientById = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const user = await UserModel.findById(id).select('-password').lean();
    const profile = await ClientProfileModel.findOne({ user: id }).lean();
    if (!user) {
      return res.status(404).json({ success: false, message: 'Client not found' });
    }
    res.json({ success: true, message: 'Client fetched successfully', data: { ...user, profile: profile || 
       null } });
  } 
  catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to fetch client' });
  }
};
export const deleteClient = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    await UserModel.findByIdAndUpdate(id, { isDeleted: true });
    await ClientProfileModel.findOneAndUpdate({ user: id }, { isDeleted: true });
    res.json({ success: true, message: 'Client deleted successfully' });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to delete client' });
  }
};

