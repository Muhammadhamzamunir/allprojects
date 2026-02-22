import { model, Schema, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";
import { locationSchema } from "./clientProfile";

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
  workingHours: {
    type: [workingHoursSchema],
    validate: {
      validator: function(hours: any[]) {
        if (!hours || hours.length === 0) return true;
        const days = hours.map((h: any) => h.day);
        const uniqueDays = new Set(days);
        return days.length === uniqueDays.size;
      },
      message: 'Each day can only appear once in working hours'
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
  dob: Date;
  gender: 'male' | 'female' | 'other';
  location?: {
    type: 'Point';
    coordinates: [number, number];
    address: string;
  };
  workingHours?: IWorkingHours[];
  about?: string;
  portfolio?: string[];
}

export const ProfessionalProfileModel = model<IProfessionalProfile>('ProfessionalProfile', professionalProfileSchema);

