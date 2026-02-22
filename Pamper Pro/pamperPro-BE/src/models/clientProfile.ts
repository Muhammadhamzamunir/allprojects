import { model, Schema, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";

export const locationSchema = new Schema({
  type: {
    type: String,
    enum: ['Point'],
    default: 'Point'
  },
  //[LONGITUDE, LATITUDE]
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

const isDeletedSchema = new Schema({
  status: {
    type: Boolean,
    default: false
  },
  reason: {
    type: String,
  }
}, { _id: false });
const customAddressSchema = new Schema({
  label: {
    type: String,
    trim: true
  },
  location: locationSchema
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
  subscriptionPlan: {
    type: Types.ObjectId,
    ref: 'SubscriptionPlan'
  },
  dob: {
    type: Date,
    default: null
  },
  gender: {
    type: String,
    enum: ['male', 'female', 'other', 'not specified'],
    default: 'not specified'
  },
  homeAddress: locationSchema,
  workAddress: locationSchema,
  customAddresses: [customAddressSchema],
  country: {
    type: String,
    trim: true
  },
  state: {
    type: String,
    trim: true
  },
  isDeleted: isDeletedSchema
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
  location: ILocation;
}

export interface IIsDeleted {
  type: boolean;
  reason?: string;
}
export interface IClientProfile extends BaseDocument {
  user: Types.ObjectId;
  profilePicture: string;
  subscriptionPlan: Types.ObjectId;
  dob: Date;
  gender: string;
  homeAddress?: ILocation;
  workAddress?: ILocation;
  customAddresses?: ICustomAddress[];
  country?: string;
  isDeleted: IIsDeleted;
}

export const ClientProfileModel = model<IClientProfile>('ClientProfile', clientProfileSchema);