import { Schema, model } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { userRole } from '../utils/enums';

const adminAnnouncementsSchema = new Schema(
    {
        announcementMessage: {
            type: String,
            required: true
        },
        audienceRole: {
            type: String,
            enum: [userRole.ADMIN, userRole.CLIENT, userRole.PROFESSIONAL],
            required: true,
            unique: true
        },
        createdBy: {
            type: Schema.Types.ObjectId,
            ref: 'User',
            required: true
        },
        updatedBy: {
            type: Schema.Types.ObjectId,
            ref: 'User',
            required: true
        },
        createdAt: {
            type: Date,
            default: Date.now
        },
        updatedAt: {
            type: Date,
            default: Date.now
        }
    },
    timestampedSchemaOptions
)

export interface IAdminAnnouncements extends BaseDocument {
    announcementMessage: string;
    createdBy: Schema.Types.ObjectId;
    audienceRole: [userRole.ADMIN, userRole.CLIENT, userRole.PROFESSIONAL];
    createdAt: Date;
    updatedAt: Date;
}

export const AdminAnnouncementsModel = model<IAdminAnnouncements>('AdminAnnouncements', adminAnnouncementsSchema);