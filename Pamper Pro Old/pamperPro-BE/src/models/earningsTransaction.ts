import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { earningsTransactionStatus } from '../utils/enums';

const earningsTransactionSchema = new Schema(
  {
    professional: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
      index: true
    },
    booking: {
      type: Types.ObjectId,
      ref: 'Booking',
      required: true,
      unique: true // Each booking can only have one earnings transaction
    },
    client: {
      type: Types.ObjectId,
      ref: 'User',
      required: true
    },
    services: [{
      type: Types.ObjectId,
      ref: 'ProfessionalService',
      required: true
    }],
    // Financial breakdown
    bookingAmount: {
      type: Number,
      required: true,
      min: 0
    },
    platformFee: {
      type: Number,
      required: true,
      min: 0
    },
    professionalEarning: {
      type: Number,
      required: true,
      min: 0
    },
    // Transaction status
    status: {
      type: String,
      enum: earningsTransactionStatus,
      default: 'pending'
    },
    // Withdrawal tracking
    withdrawnAt: {
      type: Date,
      default: null
    },
    withdrawalId: {
      type: Types.ObjectId,
      ref: 'Withdrawal',
      default: null
    },
    // Dates
    completedAt: {
      type: Date,
      default: null
    },
    refundedAt: {
      type: Date,
      default: null
    },
    refundReason: {
      type: String,
      default: null
    }
  },
  timestampedSchemaOptions
);

// Indexes for efficient queries
earningsTransactionSchema.index({ professional: 1, status: 1 });
earningsTransactionSchema.index({ professional: 1, createdAt: -1 });
earningsTransactionSchema.index({ booking: 1 });

export interface IEarningsTransaction extends BaseDocument {
  professional: Types.ObjectId;
  booking: Types.ObjectId;
  client: Types.ObjectId;
  services: Types.ObjectId[];
  bookingAmount: number;
  platformFee: number;
  platformFeePercentage: number;
  professionalEarning: number;
  status: earningsTransactionStatus;
  withdrawnAt?: Date;
  withdrawalId?: Types.ObjectId;
  completedAt?: Date;
  refundedAt?: Date;
  refundReason?: string;
}

export const EarningsTransactionModel = model<IEarningsTransaction>(
  'EarningsTransaction',
  earningsTransactionSchema
);

