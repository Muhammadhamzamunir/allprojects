import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const professionalEarningsSchema = new Schema({
  professional: {
    type: Types.ObjectId,
    ref: 'User',
    required: true,
    unique: true
  },
  totalEarnings: {
    type: Number,
    required: true
  },
  totalWithdrawals: {
    type: Number,
    required: true
  },
  totalPendingWithdrawals: {
    type: Number,
    required: true
  },
  totalPendingEarnings: {
    type: Number,
    required: true
  },
  totalAvailableBalance: {
    type: Number,
    required: true
  },
  totalPlatformDeductions: {
    type: Number,
    required: true
  }
}, timestampedSchemaOptions);

professionalEarningsSchema.index({ totalAvailableBalance: -1 }); 
professionalEarningsSchema.index({ totalEarnings: -1 });

export interface IProfessionalEarnings extends BaseDocument {
  professional: Types.ObjectId;
  totalEarnings: number;
  totalWithdrawals: number;
  totalPendingWithdrawals: number;
  totalPendingEarnings: number;
  totalAvailableBalance: number;
  totalPlatformDeductions: number;
}

export const ProfessionalEarningsModel = model<IProfessionalEarnings>('ProfessionalEarnings', professionalEarningsSchema);