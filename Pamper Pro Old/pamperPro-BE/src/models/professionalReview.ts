import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';


const disputedReviewSchema = new Schema({
    isDisputed: {
      type: Boolean,
      default: false
    },
    reason: {
      type: String,
      required: function(this: any) {
        return this.isDisputed === true;
      }
    },
    disputedAt: {
      type: Date,
      required: function(this: any) {
        return this.isDisputed === true;
      }
    }
  }, { _id: false });

const professionalReviewSchema = new Schema({
  professional: {
    type: Types.ObjectId,
    ref: 'User',
    required: true
  },
  rating: {
    type: Number,
    required: true
  },
  review: {
    type: String,
    required: true
  },
  createdBy: {
    type: Types.ObjectId,
    ref: 'User',
    required: true
  },
  isDisputed: {
    type: disputedReviewSchema,
    default: () => ({ isDisputed: false })
  }
}, timestampedSchemaOptions);


professionalReviewSchema.index({ professional: 1 });
professionalReviewSchema.index({ professional: 1, createdAt: -1 });
professionalReviewSchema.index({ professional: 1, rating: -1 });
professionalReviewSchema.index({ createdBy: 1 });

export interface IDisputedReview {
  isDisputed: boolean;
  reason: string;
  disputedAt: Date;
}

export interface IProfessionalReview extends BaseDocument {
  professional: Types.ObjectId;
  rating: number;
  review: string;
  createdBy: Types.ObjectId;
  isDisputed: IDisputedReview;
}
export const ProfessionalReview = model<IProfessionalReview>('ProfessionalReview', professionalReviewSchema);