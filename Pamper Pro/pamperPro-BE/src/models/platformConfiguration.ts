import { Schema, model, Types } from 'mongoose';
import { IANAZone } from 'luxon';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';


// const defaultBookingHoursSchema = new Schema({
//     from: {
//         type: String,
//         required: true,
//         // Time in HH:MM format (24-hour), e.g., "09:00" for 9am
//         validate: {
//             validator: function(v: string) {
//                 return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
//             },
//             message: 'From time must be in HH:MM format (24-hour), e.g., "09:00" for 9am'
//         }
//     },
//     to: {
//         type: String,
//         required: true,
//         // Time in HH:MM format (24-hour), e.g., "22:00" for 10pm
//         validate: {
//             validator: function(v: string) {
//                 return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
//             },
//             message: 'To time must be in HH:MM format (24-hour), e.g., "22:00" for 10pm'
//         }
//     }
// }, { _id: false });

const platformConfigurationSchema = new Schema(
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
    // defaultBookingHours: {
    //   type: defaultBookingHoursSchema
    //   // Time range for bookings (e.g., from 9am "09:00" to 10pm "22:00")
    // },
    cancellationTimeBeforeBooking: {
      type: Number
    },
    cancellationFeePercentage: {
      type: Number
    },
    rescheduleTimeBeforeBooking: {
      type: Number
    },
    // Platform contact information
    email: {
      type: String,
      trim: true,
      lowercase: true,
      validate: {
        validator: function(v: string) {
          return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
        },
        message: 'Invalid email format'
      }
    },
    phone: {
      type: String,
      trim: true
    },
    // Platform fee percentage (e.g., 10 for 10%)
    platformFee: {
      type: Number,
      min: 0,
      max: 100,
      validate: {
        validator: function(v: number) {
          return v >= 0 && v <= 100;
        },
        message: 'Platform fee must be between 0 and 100 percent'
      }
    },
    isActive: {
      type: Boolean,
      default: true,
    },
    lastUpdatedBy: {
      type: Types.ObjectId,
      ref: 'User',
      required: true
    }
  },
  timestampedSchemaOptions
);

// export interface IDefaultBookingHours {
//   from: string; // HH:MM format, e.g., "09:00"
//   to: string; // HH:MM format, e.g., "22:00"
// }

export interface IPlatformConfiguration extends BaseDocument {
  timezone: string;
  // defaultBookingHours: IDefaultBookingHours;
  cancellationTimeBeforeBooking: number; // Hours before booking (default: 6)
  cancellationFeePercentage: number; // Percentage of service cost (default: 20%)
  rescheduleTimeBeforeBooking: number; // Hours before booking (default: 4)
  email?: string; // Platform contact email
  phone?: string; // Platform contact phone
  platformFee?: number; // Platform fee percentage (0-100)
  isActive: boolean;
  lastUpdatedBy: Types.ObjectId;
}

export const PlatformConfigurationModel = model<IPlatformConfiguration>('PlatformConfiguration', platformConfigurationSchema);
