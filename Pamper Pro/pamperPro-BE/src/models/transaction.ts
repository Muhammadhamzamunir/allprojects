import { model, Schema, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { paymentStatus } from '../utils/enums'; 

const transactionSchema = new Schema(
  {
    booking: {
      type: Types.ObjectId,
      ref: 'Booking',
      required: true,
      index: true,
    },
    user: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
      index: true,
    },
    stripePaymentIntentId: {
      type: String,
    },
    stripeCheckoutSessionId: {
      type: String,
      required: true,
    },
    amount: {
      type: Number,
      required: true,
    },
    currency: {
      type: String,
      required: true,
    },
    status: {
      type: String,
      enum: Object.values(paymentStatus), 
      default: paymentStatus.PENDING,
    },
    transactionType: {
      type: String,
      enum: ['payment', 'refund'],
      default: 'payment',
    },
    paymentMethodDetails: {
      type: {
        type: String,
      },
      last4: {
        type: String, 
      },
      brand: {
        type: String,
      },
    },
    receiptUrl: {
      type: String,
    },
    failureReason: {
      type: String, 
    },
  },
  timestampedSchemaOptions
);

transactionSchema.index({ booking: 1 });
transactionSchema.index({ user: 1 });
transactionSchema.index({ status: 1 });
transactionSchema.index({ createdAt: -1 });

// Partial unique index: only one successful transaction per booking
transactionSchema.index(
  { booking: 1 },
  { 
    unique: true,
    partialFilterExpression: { status: paymentStatus.PAYMENT_SUCCESSFUL }
  }
);

export interface ITransaction extends BaseDocument {
  booking: Types.ObjectId;
  user: Types.ObjectId;
  stripePaymentIntentId?: string;
  stripeCheckoutSessionId: string;
  amount: number;
  currency: string;
  status: paymentStatus; 
  transactionType: 'payment' | 'refund';
  paymentMethodDetails?: {
    type?: string;
    last4?: string;
    brand?: string;
  };
  receiptUrl?: string;
  stripeResponse?: any;
  failureReason?: string;
}

export const TransactionModel = model<ITransaction>('Transaction', transactionSchema);