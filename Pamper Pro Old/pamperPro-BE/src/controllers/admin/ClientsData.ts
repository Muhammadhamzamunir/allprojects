import { Request, Response } from 'express';
import { UserModel } from '../../models/userModel';
import { userRole } from '../../utils/enums';

export const getAllClients = async (req: Request, res: Response) => {
    try {
      const page = parseInt(req.query.page as string) || 1;
      const limit = parseInt(req.query.limit as string) || 10;
      const skip = (page - 1) * limit;
  
      const { search } = req.query;
      const query: any = {
        role: userRole.CLIENT,
        isDeleted: false,
        isDisabled: false,
        signupOtpVerified: true
      };
  
      if (search) {
        query.$or = [
          { name: { $regex: search, $options: 'i' } },
          { email: { $regex: search, $options: 'i' } }
        ];
      }
  
      const total = await UserModel.countDocuments(query);
  
      const clients = await UserModel.find(query)
        .select('-password')
        .sort({ createdAt: -1 })
        .skip(skip)
        .limit(limit)
        .lean();
  
      res.json({
        success: true,
        message: 'All clients fetched successfully',
        data: {
          clients,
          pagination: {
            total,
            page,
            limit,
            totalPages: Math.ceil(total / limit),
            hasNext: page * limit < total,
            hasPrev: page > 1
          }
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
    const client = await UserModel.findById(id).select('-password');
    res.json({ success: true, message: 'Client fetched successfully', data: client });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to fetch client' });
  }
};
export const deleteClient = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    await UserModel.findByIdAndUpdate(id, { isDeleted: true });
    res.json({ success: true, message: 'Client deleted successfully' });
  } catch (error: any) {
    res.status(500).json({ success: false, message: error.message || 'Failed to delete client' });
  }
};

