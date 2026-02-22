import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const professionalSubServiceSchema = new Schema({
    professional: {
        type: Schema.Types.ObjectId,
        ref: 'User',
        required: true
    },
    service: {
        type: Schema.Types.ObjectId,
        ref: 'ProfessionalService',
        required: true
    },
    title: {
        type: String,
        required: true
    },
    price: {
        type: Number,
        required: true
    },
    // duration in minutes
    duration: {
        type: Number,
        required: true
    },
    featureImage: {
        type: String
    },
    currency: {
        type: String,
        required: true
    },
    order: {
        type: Number,
        default: 0
    },
    status: {
        type: String,
        enum: ['active', 'inactive'],
        default: 'active'
    }
}, timestampedSchemaOptions);

export interface IProfessionalSubService extends BaseDocument {
    professional: Types.ObjectId;
    service: Types.ObjectId;
    title: string;
    price: number;
    duration: number;
    featureImage?: string;
    currency: string;
    order: number;
    status: string;
}

export const ProfessionalSubService = model<IProfessionalSubService>('ProfessionalSubService', professionalSubServiceSchema);

