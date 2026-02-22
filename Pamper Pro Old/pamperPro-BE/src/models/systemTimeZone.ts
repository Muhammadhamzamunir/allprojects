import { Schema, model, Types } from 'mongoose';
import { IANAZone } from 'luxon';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';


const defaultBookingHoursSchema = new Schema({
    from: {
        type: String,
        required: true,
        // Time in HH:MM format (24-hour), e.g., "09:00" for 9am
        validate: {
            validator: function(v: string) {
                return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
            },
            message: 'From time must be in HH:MM format (24-hour), e.g., "09:00" for 9am'
        }
    },
    to: {
        type: String,
        required: true,
        // Time in HH:MM format (24-hour), e.g., "22:00" for 10pm
        validate: {
            validator: function(v: string) {
                return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
            },
            message: 'To time must be in HH:MM format (24-hour), e.g., "22:00" for 10pm'
        }
    }
}, { _id: false });

const timeZoneSchema = new Schema(
  {
    timezone: {
      type: String,
      required: true,
      trim: true,
      // Validate against official IANA database via luxon
      validate: {
        validator: function(v: string) {
          return IANAZone.isValidZone(v);
        },
        message: 'Timezone must be a valid IANA zone (e.g., America/New_York, UTC, Asia/Dubai)'
      }
    },
    defaultBookingHours: {
      type: defaultBookingHoursSchema
      // Time range for bookings (e.g., from 9am "09:00" to 10pm "22:00")
    },
    cancellationTimeBeforeBooking: {
      type: Number
    },
    cancellationFeePercentage: {
      type: Number
    },
    rescheduleTimeBeforeBooking: {
      type: Number
    },
    isActive: {
      type: Boolean,
      default: true,
    },
    setBy: {
      type: Types.ObjectId,
      ref: 'User',
      required: true
    }
  },
  timestampedSchemaOptions
);

export interface IDefaultBookingHours {
  from: string; // HH:MM format, e.g., "09:00"
  to: string; // HH:MM format, e.g., "22:00"
}

export interface ITimeZone extends BaseDocument {
  timezone: string;
  defaultBookingHours: IDefaultBookingHours;
  cancellationTimeBeforeBooking: number; // Hours before booking (default: 6)
  cancellationFeePercentage: number; // Percentage of service cost (default: 20%)
  rescheduleTimeBeforeBooking: number; // Hours before booking (default: 4)
  isActive: boolean;
  setBy: Types.ObjectId;
}

export const TimeZoneModel = model<ITimeZone>('TimeZone', timeZoneSchema);
