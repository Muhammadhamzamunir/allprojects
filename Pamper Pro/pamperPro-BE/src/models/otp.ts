import { Schema, model, Document } from 'mongoose';
import { OtpType } from '../utils/enums';

export interface IOtp extends Document {
  userId: string;
  otp: string;
  type: OtpType;
  expiresAt: Date;
  targetEmail?: string;
}

const otpSchema = new Schema<IOtp>({
  userId: { type: String, required: true },
  otp: { type: String, required: true },
  type: { type: String, required: true }, // e.g., signup, forgot_password, additional_email
  expiresAt: { type: Date, required: true },
  targetEmail: { type: String, required: true, lowercase: true, trim: true },
});

otpSchema.index({ expiresAt: 1 }, { expireAfterSeconds: 0 }); 
otpSchema.index({ userId: 1, type: 1 }); 
otpSchema.index({ targetEmail: 1, type: 1 }); 
otpSchema.index({ userId: 1, type: 1, expiresAt: 1 }); 

export const OtpModel = model<IOtp>('Otp', otpSchema);
