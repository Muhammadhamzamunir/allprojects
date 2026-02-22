import { model, Schema, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";

export const locationSchema = new Schema({
  type: {
    type: String,
    enum: ['Point'],
    default: 'Point'
  },
  coordinates: {
    type: [Number],
    required: true
  },
  address: {
    type: String,
    required: true,
    trim: true
  }
}, { _id: false });
const customAddressSchema = new Schema({
  label: {
    type: String,
    trim: true
  },
  address: {
    type: String,
    required: true,
    trim: true
  },
  location: {
    type: {
      type: String,
      enum: ['Point'],
      default: 'Point'
    },
    coordinates: {
      type: [Number],
      required: true
    }
  }
}, { _id: false });

const clientProfileSchema = new Schema({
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
    required: true,
    default: null
  },
  gender: {
    type: String,
    enum: ['male', 'female', 'other'],
    required: true
  },
  homeAddress: locationSchema,
  workAddress: locationSchema,
  customAddresses: [customAddressSchema]
},
timestampedSchemaOptions
)


clientProfileSchema.index({ 'homeAddress.location': '2dsphere' }); 
clientProfileSchema.index({ 'workAddress.location': '2dsphere' }); 
clientProfileSchema.index({ 'customAddresses.location': '2dsphere' }); 
clientProfileSchema.index({ gender: 1 }); 

export interface ILocation {
  type: 'Point';
  coordinates: [number, number]; 
  address: string;
}

export interface ICustomAddress {
  label?: string;
  address: string;
  location: {
    type: 'Point';
    coordinates: [number, number];
  };
}

export interface IClientProfile extends BaseDocument {
  user: Types.ObjectId;
  profilePicture: string;
  dob: Date;
  gender: string;
  homeAddress?: ILocation;
  workAddress?: ILocation;
  customAddresses?: ICustomAddress[];
}

export const ClientProfileModel = model<IClientProfile>('ClientProfile', clientProfileSchema);