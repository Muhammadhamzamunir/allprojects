import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { ProfessionalServicesCategoryModel } from './professionalServicesCategory';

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
    category: {
        type: [Schema.Types.ObjectId],
        ref: 'ProfessionalServicesCategory',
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
    currency: {
        type: String,
        required: true
    },
    subServices: {
        type: [Schema.Types.ObjectId],
        ref: 'ProfessionalSubService',
        default: []
    },
    duration: {
        type: Number,
        required: true
    },
    featureImage: {
        type: String
    },
    customImages: {
        type: [String]
    },
    status: {
      type: String,
      enum: ['active', 'inactive'],
      default: 'active'
    }
}, timestampedSchemaOptions
);

// Validation: Professional can only use categories they created
professionalServiceSchema.pre('save', async function (next) {
  if (this.isNew || this.isModified('category')) {
    try {
      const category = await ProfessionalServicesCategoryModel.findById(this.category);
      
      if (!category) {
        return next(new Error('Category not found'));
      }
      
      // Check if the category was created by this professional
      if (category.createdBy.toString() !== this.professional.toString()) {
        return next(new Error('You can only use categories that you created'));
      }
    } catch (error: any) {
      return next(error);
    }
  }
  next();
});

// Also validate on findOneAndUpdate
professionalServiceSchema.pre('findOneAndUpdate', async function (next) {
  const update = this.getUpdate() as any;
  const categoryId = update?.category || update?.$set?.category;
  
  if (categoryId) {
    try {
      const query = this.getQuery();
      const existingService = await this.model.findOne(query);
      const professionalId = existingService?.professional || update?.professional || update?.$set?.professional;
      
      if (professionalId) {
        const category = await ProfessionalServicesCategoryModel.findById(categoryId);
        
        if (!category) {
          return next(new Error('Category not found'));
        }
        
        if (category.createdBy.toString() !== professionalId.toString()) {
          return next(new Error('You can only use categories that you created'));
        }
      }
    } catch (error: any) {
      return next(error);
    }
  }
  next();
});

professionalServiceSchema.index({ professional: 1 });
professionalServiceSchema.index({ professional: 1, price: 1 }); 
professionalServiceSchema.index({ professional: 1, createdAt: -1 });
professionalServiceSchema.index({ title: 'text', description: 'text' });

interface IProfessionalService extends BaseDocument {
    professional: Types.ObjectId;
    title: string;
    description: string;
    price: number;
    currency: string;
    subServices: Types.ObjectId[];
    duration: number;
    category: Types.ObjectId[];
    featureImage?: string;
    customImages?: string[];
    status: string;
}   

export const ProfessionalService = model<IProfessionalService>('ProfessionalService', professionalServiceSchema);
