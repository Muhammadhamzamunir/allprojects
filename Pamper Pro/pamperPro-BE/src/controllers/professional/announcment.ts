import { Request, Response } from 'express';
import { AdminAnnouncementsModel } from '../../models/adminAnnouncements';
import { userRole } from '../../utils/enums';

export const getAnnouncementsForProfessional = async (req: Request, res: Response) => {
    try {
        const announcement = await AdminAnnouncementsModel.findOne({ audienceRole: userRole.PROFESSIONAL });
        res.status(200).json({
            success: true,
            message: 'Announcement fetched successfully',
            data: announcement
        });
    } catch (error: any) {
        res.status(500).json({
            success: false,
            message: 'Server error',
            error: error.message
        });
    }
}