import { model, Schema, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";
import { locationSchema } from "./clientProfile";

// Helper function to convert time string (HH:MM) to minutes for comparison
const timeToMinutes = (time: string): number => {
  const [hours, minutes] = time.split(':').map(Number);
  return hours * 60 + minutes;
};

// Working hours schema
const workingHoursSchema = new Schema({
  day: {
    type: String,
    enum: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
    required: true
  },
  isOpen: {
    type: Boolean,
    default: true
  },
  openingTime: {
    type: String,
    required: function(this: any) {
      return this.isOpen;
    },
    validate: {
      validator: function(v: string) {
        return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
      },
      message: 'Opening time must be in HH:MM format (24-hour)'
    }
  },
  closingTime: {
    type: String,
    required: function(this: any) {
      return this.isOpen;
    },
    validate: {
      validator: function(v: string) {
        return /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/.test(v);
      },
      message: 'Closing time must be in HH:MM format (24-hour)'
    }
  }
}, { _id: false });

const professionalProfileSchema = new Schema({
  user: {
    type: Types.ObjectId,
    ref: 'User',
    required: true,
    unique: true
  },
  profilePicture: {
    type: String,
    trim: true,
  },
  subscriptionPlan: {
      type: Types.ObjectId,
      ref: 'SubscriptionPlan'
    },
  dob: {
    type: Date,
    required: true
  },
  gender: {
    type: String,
    enum: ['male', 'female', 'other'],
    required: true
  },
  location: locationSchema,
  country: {
    type: String,
    trim: true
  },
  workingHours: {
    type: [workingHoursSchema],
    validate: {
      validator: async function(hours: any[]) {
        if (!hours || hours.length === 0) return true;
        
        // Check for duplicate days
        const days = hours.map((h: any) => h.day);
        const uniqueDays = new Set(days);
        if (days.length !== uniqueDays.size) {
          throw new Error('Each day can only appear once in working hours');
        }

        // Fetch active platform configuration
        // const { PlatformConfigurationModel } = await import('./platformConfiguration');
        // const platformConfig = await PlatformConfigurationModel.findOne({ isActive: true });
        // 
        // if (!platformConfig || !platformConfig.defaultBookingHours) {
        //   // If no platform config exists, allow any hours (for backward compatibility)
        //   return true;
        // }

        // const { from: defaultFrom, to: defaultTo } = platformConfig.defaultBookingHours;
        // const defaultFromMinutes = timeToMinutes(defaultFrom);
        // const defaultToMinutes = timeToMinutes(defaultTo);

        // Validate each working hour entry
        for (const hour of hours) {
          if (!hour.isOpen) continue; // Skip closed days
          
          if (!hour.openingTime || !hour.closingTime) {
            throw new Error(`Working hours for ${hour.day} must have both opening and closing times`);
          }

          const openingMinutes = timeToMinutes(hour.openingTime);
          const closingMinutes = timeToMinutes(hour.closingTime);

          // Check if opening time is before closing time
          if (openingMinutes >= closingMinutes) {
            throw new Error(`Opening time must be before closing time for ${hour.day}`);
          }

          // Check if opening time is before default booking hours start
          // if (openingMinutes < defaultFromMinutes) {
          //   throw new Error(`Opening time for ${hour.day} (${hour.openingTime}) must be at or after platform default booking hours start (${defaultFrom})`);
          // }

          // Check if closing time is after default booking hours end
          // if (closingMinutes > defaultToMinutes) {
          //   throw new Error(`Closing time for ${hour.day} (${hour.closingTime}) must be at or before platform default booking hours end (${defaultTo})`);
          // }
        }

        return true;
      },
      message: 'Working hours validation failed'
    }
  },
  about: {
    type: String,
    trim: true,
  },
  portfolio: {
    type: [String],
    trim: true,
  },
  isDeleted: {
    type: Boolean,
    default: false
  }
}, timestampedSchemaOptions);

professionalProfileSchema.index({ 'location.coordinates': '2dsphere' }); 
professionalProfileSchema.index({ gender: 1 }); 
professionalProfileSchema.index({ 'workingHours.day': 1 }); 

export interface IWorkingHours {
  day: 'Monday' | 'Tuesday' | 'Wednesday' | 'Thursday' | 'Friday' | 'Saturday' | 'Sunday';
  isOpen: boolean;
  openingTime?: string;
  closingTime?: string;
}

export interface IProfessionalProfile extends BaseDocument {
  user: Types.ObjectId;
  profilePicture?: string;
  subscriptionPlan: Types.ObjectId;
  dob: Date;
  gender: 'male' | 'female' | 'other';
  location?: {
    type: 'Point';
    coordinates: [number, number];
    address: string;
  };
  country?: string;
  workingHours?: IWorkingHours[];
  about?: string;
  portfolio?: string[];
  isDeleted: boolean;
}

export const ProfessionalProfileModel = model<IProfessionalProfile>('ProfessionalProfile', professionalProfileSchema);

