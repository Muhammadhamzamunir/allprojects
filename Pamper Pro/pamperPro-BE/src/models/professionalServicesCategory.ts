import { Schema, model, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";

export interface IProfessionalServicesCategory extends BaseDocument {
    name: string;
    createdBy: Types.ObjectId;
}

const professionalServicesCategorySchema = new Schema({
    name: {
        type: String,
        required: true
    },
    createdBy: {
        type: Types.ObjectId,
        ref: 'User',
        required: true
    }
}, timestampedSchemaOptions);

// Compound unique index: same category name can exist for different users
professionalServicesCategorySchema.index({ name: 1, createdBy: 1 }, { unique: true });

export const ProfessionalServicesCategoryModel = model<IProfessionalServicesCategory>("ProfessionalServicesCategory", professionalServicesCategorySchema);