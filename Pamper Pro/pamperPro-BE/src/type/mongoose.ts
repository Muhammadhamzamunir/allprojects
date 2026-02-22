import { Document } from 'mongoose';

/**
 * Base interface for all Mongoose model documents.
 * Extends Mongoose Document with timestamp fields (createdAt, updatedAt).
 * Used in all model interfaces throughout the application.
 */
export interface BaseDocument extends Document {
  createdAt: Date;
  updatedAt: Date;
}

/**
 * Schema options to enable automatic timestamp fields (createdAt, updatedAt)
 * in Mongoose schemas. Add this to your schema definition.
 * 
 * Example:
 * const mySchema = new Schema({ ... }, timestampedSchemaOptions);
 */
export const timestampedSchemaOptions = {
  timestamps: true,
};
