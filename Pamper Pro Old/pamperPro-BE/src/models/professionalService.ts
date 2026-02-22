import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';


const professionalServiceSchema = new Schema({
    professional: {
        type: Schema.Types.ObjectId,
        ref: 'User',
        required: true
    },
    title: {
        type: String,
        required: true
    },
    description: {
        type: String,
        required: true
    },
    price: {
        type: Number,
        required: true
    },
    duration: {
        type: Number,
        required: true
    },
}, timestampedSchemaOptions
);

professionalServiceSchema.index({ professional: 1 });
professionalServiceSchema.index({ professional: 1, price: 1 }); 
professionalServiceSchema.index({ professional: 1, createdAt: -1 });
professionalServiceSchema.index({ title: 'text', description: 'text' });

interface IProfessionalService extends BaseDocument {
    professional: Types.ObjectId;
    title: string;
    description: string;
    price: number;
    duration: number;
    
}   

export const ProfessionalService = model<IProfessionalService>('ProfessionalService', professionalServiceSchema);
