import { Schema, model } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const adminPaymentConfigSchema = new Schema(
  {
    // Track who created/updated, but only ONE config exists for entire platform
    createdBy: {
      type: Schema.Types.ObjectId,
      ref: 'User',
      required: true
    },
    // Stripe Connect Account ID (for receiving payments)
    stripeAccountId: {
      type: String,
      unique: true,
      sparse: true
    },
    stripeAccountStatus: {
      type: String,
      enum: ['pending', 'active', 'restricted', 'disabled'],
      default: 'pending'
    },
    // Bank account details (stored reference, actual data in Stripe)
    bankAccountId: {
      type: String,
      sparse: true
    },
    bankName: {
      type: String
    },
    accountHolderName: {
      type: String
    },
    bankAccountLast4: {
      type: String
    },
    // Payout settings
    payoutEnabled: {
      type: Boolean,
      default: false
    },
    isConfigured: {
      type: Boolean,
      default: false
    }
  },
  timestampedSchemaOptions
);

export interface IAdminPaymentConfig extends BaseDocument {
  createdBy: Schema.Types.ObjectId;
  stripeAccountId?: string;
  stripeAccountStatus: 'pending' | 'active' | 'restricted' | 'disabled';
  bankAccountId?: string;
  bankName?: string;
  accountHolderName?: string;
  bankAccountLast4?: string;
  payoutEnabled: boolean;
  isConfigured: boolean;
}

export const AdminPaymentConfigModel = model<IAdminPaymentConfig>(
  'AdminPaymentConfig',
  adminPaymentConfigSchema
);

