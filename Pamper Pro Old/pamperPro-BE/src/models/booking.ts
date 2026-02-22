import { model, Schema, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';
import { bookingStatus } from '../utils/enums';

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
    clientProfile: {
      type: Types.ObjectId,
      ref: 'ClientProfile',
      required: true,
    },
    professionalProfile: {
      type: Types.ObjectId,
      ref: 'ProfessionalProfile',
      required: true,
    },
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
    services: [{
      type: Types.ObjectId,
      ref: 'ProfessionalService',
      required: true,
    }],
    date: {
      type: Date,
      required: true,
    },
    time: {
      type: String,
      required: true,
    },
    status: {
      type: String,
      enum: Object.values(bookingStatus),
      default: bookingStatus.PENDING,
    },
    cancellation: {
      type: bookingCancellationSchema,
      default: null,
    },
  },
  timestampedSchemaOptions
);

bookingSchema.index({ client: 1 }); 
bookingSchema.index({ professional: 1 }); 
bookingSchema.index({ clientProfile: 1 }); 
bookingSchema.index({ professionalProfile: 1 });
bookingSchema.index({ status: 1 });
bookingSchema.index({ date: 1 });
bookingSchema.index({ client: 1, status: 1 });
bookingSchema.index({ professional: 1, status: 1 });
bookingSchema.index({ professional: 1, date: 1 });
bookingSchema.index({ client: 1, date: 1 });
bookingSchema.index({ professional: 1, date: 1, status: 1 });
bookingSchema.index({ services: 1 });
bookingSchema.index({ createdAt: -1 });

export interface IBookingCancellation {
  reason: string;
  cancelledAt: Date;
  cancelledBy: Types.ObjectId;
}
export interface IBooking extends BaseDocument {
  clientProfile: Types.ObjectId;
  professionalProfile: Types.ObjectId;
  client: Types.ObjectId;
  professional: Types.ObjectId;
  services: Types.ObjectId[];
  date: Date;
  time: string;
  status: bookingStatus;
  cancellation: IBookingCancellation;
}
export const BookingModel = model<IBooking>('Booking', bookingSchema);
