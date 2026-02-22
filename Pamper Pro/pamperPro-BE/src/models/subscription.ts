import { Schema, model } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { ProfessionalPlanType, ClientPlanType, SubscriptionStatus } from '../utils/enums';

// Professional Subscription Schema
const professionalSubscriptionSchema = new Schema(
  {
    userId: {
      type: Schema.Types.ObjectId,
      ref: 'User',
      required: true,
      index: true
    },
    planType: {
      type: String,
      enum: Object.values(ProfessionalPlanType),
      required: true
    },
    stripeCustomerId: {
      type: String,
      sparse: true,
      index: true
    },
    stripeSubscriptionId: {
      type: String,
      sparse: true,
      index: true
    },
    stripePriceId: {
      type: String
    },
    status: {
      type: String,
      enum: Object.values(SubscriptionStatus),
      default: SubscriptionStatus.ACTIVE
    },
    trialStartDate: {
      type: Date
    },
    trialEndDate: {
      type: Date
    },
    currentPeriodStart: {
      type: Date
    },
    currentPeriodEnd: {
      type: Date
    },
    cancelAtPeriodEnd: {
      type: Boolean,
      default: false
    },
    // For free trial plan - 20% cut tracking
    bookingCutPercentage: {
      type: Number,
      default: 20 // 20% cut for free trial plan
    },
    // Booking limits for free trial
    monthlyBookingLimit: {
      type: Number,
      default: null // null means unlimited
    },
    servicesLimit: {
      type: Number,
      default: null // null means unlimited
    }
  },
  timestampedSchemaOptions
);

professionalSubscriptionSchema.index({ userId: 1, status: 1 });

// Client Subscription Schema
const clientSubscriptionSchema = new Schema(
  {
    userId: {
      type: Schema.Types.ObjectId,
      ref: 'User',
      required: true,
      index: true
    },
    planType: {
      type: String,
      enum: Object.values(ClientPlanType),
      required: true
    },
    stripeCustomerId: {
      type: String,
      sparse: true,
      index: true
    },
    stripeSubscriptionId: {
      type: String,
      sparse: true,
      index: true
    },
    stripePriceId: {
      type: String
    },
    status: {
      type: String,
      enum: Object.values(SubscriptionStatus),
      default: SubscriptionStatus.ACTIVE
    },
    currentPeriodStart: {
      type: Date
    },
    currentPeriodEnd: {
      type: Date
    },
    cancelAtPeriodEnd: {
      type: Boolean,
      default: false
    },
    // Booking limits for free basic
    monthlyBookingLimit: {
      type: Number,
      default: 10 // 10 bookings per month for free basic
    }
  },
  timestampedSchemaOptions
);

clientSubscriptionSchema.index({ userId: 1, status: 1 });

// Subscription Plan Configuration (Admin managed)
const subscriptionPlanSchema = new Schema(
  {
    name: {
      type: String,
      required: true
    },
    planType: {
      type: String,
      required: true,
      validate: {
        validator: function(value: string) {
          const validProfessionalTypes: string[] = Object.values(ProfessionalPlanType);
          const validClientTypes: string[] = Object.values(ClientPlanType);
          const allValidTypes: string[] = [...validProfessionalTypes, ...validClientTypes];
          return allValidTypes.includes(value);
        },
        message: 'planType must be a valid ProfessionalPlanType or ClientPlanType enum value'
      }
    },
    userType: {
      type: String,
      enum: ['professional', 'client'],
      required: true
    },
    priceAmount: {
      type: Number,
      required: true // Amount in kobo (smallest currency unit)
    },
    currency: {
      type: String,
      default: 'ngn'
    },
    interval: {
      type: String,
      enum: ['month', 'year', 'week', 'day'],
      default: 'month'
    },
    stripePriceId: {
      type: String,
      sparse: true
    },
    stripeProductId: {
      type: String,
      sparse: true
    },
    features: [{
      type: String
    }],
    bookingLimit: {
      type: Number,
      default: null // null = unlimited
    },
    servicesLimit: {
      type: Number,
      default: null // null = unlimited
    },
    bookingCutPercentage: {
      type: Number,
      default: 0
    },
    trialDays: {
      type: Number,
      default: 0
    },
    isActive: {
      type: Boolean,
      default: true
    },
    createdBy: {
      type: Schema.Types.ObjectId,
      ref: 'User',
      required: true
    }
  },
  timestampedSchemaOptions
);

subscriptionPlanSchema.index({ userType: 1, planType: 1 }, { unique: true });
subscriptionPlanSchema.index({ isActive: 1 });

export interface IProfessionalSubscription extends BaseDocument {
  userId: Schema.Types.ObjectId;
  planType: ProfessionalPlanType;
  stripeCustomerId?: string;
  stripeSubscriptionId?: string;
  stripePriceId?: string;
  status: SubscriptionStatus;
  trialStartDate?: Date;
  trialEndDate?: Date;
  currentPeriodStart?: Date;
  currentPeriodEnd?: Date;
  cancelAtPeriodEnd: boolean;
  bookingCutPercentage: number;
  monthlyBookingLimit?: number;
  servicesLimit?: number;
}

export interface IClientSubscription extends BaseDocument {
  userId: Schema.Types.ObjectId;
  planType: ClientPlanType;
  stripeCustomerId?: string;
  stripeSubscriptionId?: string;
  stripePriceId?: string;
  status: SubscriptionStatus;
  currentPeriodStart?: Date;
  currentPeriodEnd?: Date;
  cancelAtPeriodEnd: boolean;
  monthlyBookingLimit?: number;
}

export interface ISubscriptionPlan extends BaseDocument {
  name: string;
  planType: string;
  userType: 'professional' | 'client';
  priceAmount: number;
  currency: string;
  interval: 'month' | 'year' | 'week' | 'day';
  stripePriceId?: string;
  stripeProductId?: string;
  features: string[];
  bookingLimit?: number;
  servicesLimit?: number;
  bookingCutPercentage: number;
  trialDays: number;
  isActive: boolean;
  createdBy: Schema.Types.ObjectId;
}

export const ProfessionalSubscriptionModel = model<IProfessionalSubscription>(
  'ProfessionalSubscription',
  professionalSubscriptionSchema
);

export const ClientSubscriptionModel = model<IClientSubscription>(
  'ClientSubscription',
  clientSubscriptionSchema
);

export const SubscriptionPlanModel = model<ISubscriptionPlan>(
  'SubscriptionPlan',
  subscriptionPlanSchema
);

