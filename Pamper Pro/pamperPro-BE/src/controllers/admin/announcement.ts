import { Request, Response } from 'express';
import { AdminAnnouncementsModel } from '../../models/adminAnnouncements';

export const createAnnouncement = async (req: Request, res: Response) => {
    try {
        const userId = req.user?.userId;
        const { announcementMessage, audienceRole } = req.body;

        if (!announcementMessage || !audienceRole) {
            return res.status(400).json({ success: false, message: 'announcementMessage and audienceRole are required' });
        }
        if (announcementMessage.trim().length === 0) {
            return res.status(400).json({ success: false, message: 'announcementMessage cannot be empty' });
        }
        // Strict create: prevent duplicates for the same role
        const exists = await AdminAnnouncementsModel.findOne({ audienceRole });
        if (exists) {
            return res.status(409).json({
                success: false,
                message: 'An announcement for this role already exists. Please update the existing one.'
            });
        }

        const announcement = await AdminAnnouncementsModel.create({
            announcementMessage,
            audienceRole,
            createdBy: userId,
            updatedBy: userId
        });

        return res.status(201).json({
            success: true,
            message: 'Announcement created successfully',
            data: announcement
        });
    } catch (error: any) {
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
}

export const getAnnouncements = async (req: Request, res: Response) => {
    try {
        const { audienceRole } = req.query;
        const announcements = await AdminAnnouncementsModel.find({ audienceRole: { $in: audienceRole } });
        return res.status(200).json({
            success: true,
            message: 'Announcements fetched successfully',
            data: announcements
        });
    } catch (error: any) {
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
}

export const updateAnnouncement = async (req: Request, res: Response) => {
    try {
        const userId = req.user?.userId;
        const { announcementId } = req.params;
        const { announcementMessage, audienceRole } = req.body;

        if (!announcementMessage && !audienceRole) {
            return res.status(400).json({ success: false, message: 'Nothing to update' });
        }
        if (announcementMessage.trim().length === 0) {
            return res.status(400).json({ success: false, message: 'announcementMessage cannot be empty' });
        }

        // If audienceRole changes, ensure uniqueness by role
        const update: any = { updatedBy: userId, updatedAt: new Date() };
        if (announcementMessage) update.announcementMessage = announcementMessage;
        if (audienceRole) update.audienceRole = audienceRole;

        const announcement = await AdminAnnouncementsModel.findOneAndUpdate(
            { _id: announcementId },
            update,
            { new: true, runValidators: true }
        );

        if (!announcement) {
            return res.status(404).json({ success: false, message: 'Announcement not found' });
        }

        return res.status(200).json({
            success: true,
            message: 'Announcement updated successfully',
            data: announcement
        });
    } catch (error: any) {
        // Handle duplicate key (audienceRole unique)
        if (error.code === 11000) {
            return res.status(409).json({
                success: false,
                message: 'An announcement for this role already exists. Update the existing one instead.'
            });
        }
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
}