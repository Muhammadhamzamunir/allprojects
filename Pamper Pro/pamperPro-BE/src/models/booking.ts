import { model, Schema, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { bookingStatus, paymentStatus } from '../utils/enums';
import { locationSchema, ILocation } from './clientProfile';

// Snapshot of service at booking time
const bookedServiceSchema = new Schema(
  {
    serviceId: {
      type: Types.ObjectId,
      ref: 'ProfessionalService',
      required: true,
    },
    title: {
      type: String,
      required: true,
    },
    description: {
      type: String,
      required: true,
    },
    price: {
      type: Number,
      required: true,
    },
    currency: {
      type: String,
      required: true,
    },
    duration: {
      type: Number,
      required: true,
    },
  },
  { _id: false }
);

// Snapshot of subservice at booking time
const bookedSubServiceSchema = new Schema(
  {
    subServiceId: {
      type: Types.ObjectId,
      ref: 'ProfessionalSubService',
      required: true,
    },
    serviceId: {
      type: Types.ObjectId,
      ref: 'ProfessionalService',
      required: true,
    },
    title: {
      type: String,
      required: true,
    },
    price: {
      type: Number,
      required: true,
    },
    currency: {
      type: String,
      required: true,
    },
    duration: {
      type: Number,
      required: true,
    },
  },
  { _id: false }
);

const bookingCancellationSchema = new Schema(
  {
    reason: {
      type: String,
      required: true,
    },
    cancelledAt: {
      type: Date,
      required: true,
    },
    cancelledBy: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
    },
  },
  { _id: false }
);

const bookingSchema = new Schema(
  {
    client: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
    },
    professional: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
    },
    // Snapshotted services (price at booking time)
    services: {
      type: [bookedServiceSchema],
      default: [],
    },
    // Snapshotted subservices (price at booking time)
    subServices: {
      type: [bookedSubServiceSchema],
      default: [],
    },
    // Total amount calculation
    totalAmount: {
      type: Number,
      required: true,
    },
    currency: {
      type: String,
      required: true
    },
    date: {
      type: Date,
      required: true,
    },
    start_time: {
      type: String,
      required: true,
      validate: {
        validator: function(v: string) {
          return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
        },
        message: 'Start time must be in HH:MM format (24-hour)'
      }
    },
    end_time: {
      type: String,
      required: true,
      validate: {
        validator: function(v: string) {
          return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
        },
        message: 'End time must be in HH:MM format (24-hour)'
      }
    },
    status: {
      type: String,
      enum: Object.values(bookingStatus),
      default: bookingStatus.PENDING,
    },
    bookingLocation: {
      type: locationSchema,
      required: true,
    },
    cancellation: {
      type: bookingCancellationSchema,
      default: null,
    },
    paymentStatus: {
      type: String,
      enum: Object.values(paymentStatus),
      default: paymentStatus.PENDING,
    },
    hasReview: {
      type: Boolean,
      default: false,
    },
  },
  timestampedSchemaOptions
);
 
// Validation: At least one service or subservice must be booked
bookingSchema.pre('save', function (next) {
  const hasServices = this.services && this.services.length > 0;
  const hasSubServices = this.subServices && this.subServices.length > 0;
  
  if (!hasServices && !hasSubServices) {
    return next(new Error('At least one service or subservice must be booked'));
  }
  
  next();
});

// // Auto-calculate totalAmount before saving
// bookingSchema.pre('save', function (next) {
//   let total = 0;
  
//   // Add services prices
//   if (this.services && this.services.length > 0) {
//     total += this.services.reduce((sum, service) => sum + service.price, 0);
//   }
  
//   // Add subservices prices
//   if (this.subServices && this.subServices.length > 0) {
//     total += this.subServices.reduce((sum, subService) => sum + subService.price, 0);
//   }
  
//   this.totalAmount = total;
//   next();
// });

bookingSchema.index({ client: 1 }); 
bookingSchema.index({ professional: 1 });
bookingSchema.index({ status: 1 });
bookingSchema.index({ date: 1 });
bookingSchema.index({ client: 1, status: 1 });
bookingSchema.index({ professional: 1, status: 1 });
bookingSchema.index({ professional: 1, date: 1 });
bookingSchema.index({ client: 1, date: 1 });
bookingSchema.index({ professional: 1, date: 1, status: 1 });
bookingSchema.index({ 'services.serviceId': 1 });
bookingSchema.index({ 'subServices.subServiceId': 1 });
bookingSchema.index({ 'subServices.serviceId': 1 });
bookingSchema.index({ createdAt: -1 });
bookingSchema.index({ totalAmount: 1 });

export interface IBookedService {
  serviceId: Types.ObjectId;
  title: string;
  description: string;
  price: number;
  currency: string;
  duration: number;
}

export interface IBookedSubService {
  subServiceId: Types.ObjectId;
  serviceId: Types.ObjectId;
  title: string;
  price: number;
  currency: string;
  duration: number;
}

export interface IBookingCancellation {
  reason: string;
  cancelledAt: Date;
  cancelledBy: Types.ObjectId;
}

export interface IBooking extends BaseDocument {
  client: Types.ObjectId;
  professional: Types.ObjectId;
  services: IBookedService[];
  subServices: IBookedSubService[];
  totalAmount: number;
  currency: string;
  date: Date;
  start_time: string;
  end_time: string;
  status: bookingStatus;
  bookingLocation: ILocation;
  cancellation: IBookingCancellation;
  hasReview: boolean;
}
export const BookingModel = model<IBooking>('Booking', bookingSchema);
