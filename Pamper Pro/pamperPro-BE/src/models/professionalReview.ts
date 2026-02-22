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
    },
    resolved: {
      type: Boolean,
      default: false 
    },
    resolution: {
      type: String,
      enum: ['approved', 'rejected'], 
      required: function(this: any) {
        return this.resolved === true;
      }
    },
    resolvedAt: {
      type: Date,
      required: function(this: any) {
        return this.resolved === true;
      }
    },
    resolvedBy: {
      type: Types.ObjectId,
      ref: 'User' 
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
  title: {
    type: String,
    required: true
  },
  description: {
    type: String,
    required: true
  },
  createdBy: {
    type: Types.ObjectId,
    ref: 'User',
    required: true
  },
  dispute: {
    type: disputedReviewSchema,
    default: () => ({ isDisputed: false })
  },

}, timestampedSchemaOptions);


professionalReviewSchema.index({ professional: 1 });
professionalReviewSchema.index({ professional: 1, createdAt: -1 });
professionalReviewSchema.index({ professional: 1, rating: -1 });
professionalReviewSchema.index({ createdBy: 1 });

export interface IDisputedReview {
  isDisputed: boolean;
  reason: string;
  disputedAt: Date;
  resolved: boolean;
  resolution: string;
  resolvedAt: Date;
  resolvedBy: Types.ObjectId;
}

export interface IProfessionalReview extends BaseDocument {
  professional: Types.ObjectId;
  rating: number;
  title: string;
  description: string;
  createdBy: Types.ObjectId;
  dispute: IDisputedReview;
}
export const ProfessionalReviewModel = model<IProfessionalReview>('ProfessionalReview', professionalReviewSchema);