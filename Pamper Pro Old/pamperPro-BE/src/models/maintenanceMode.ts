import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const maintenanceModeSchema = new Schema(
  {
    isClientMaintenanceMode: {
      type: Boolean,
      default: false,
      // When true, all client APIs are blocked
    },
    isProfessionalMaintenanceMode: {
      type: Boolean,
      default: false,
      // When true, all professional APIs are blocked
    },
    message: {
      type: String,
      trim: true,
      default: 'System is under maintenance. Please try again later.',
      // Custom message to display to users when maintenance mode is active
    },
    reason: {
      type: String,
      trim: true,
      default: null,
      // Optional reason for maintenance (internal use)
    },
    enabledBy: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
      // Admin who enabled the maintenance mode
    },
    enabledAt: {
      type: Date,
      default: Date.now,
      // When maintenance mode was enabled
    },
    disabledAt: {
      type: Date,
      default: null,
      // When maintenance mode was disabled
    },
    disabledBy: {
      type: Types.ObjectId,
      ref: 'User',
      default: null,
      // Admin who disabled the maintenance mode
    }
  },
  timestampedSchemaOptions
);

// Indexes for efficient queries
maintenanceModeSchema.index({ isClientMaintenanceMode: 1 });
maintenanceModeSchema.index({ isProfessionalMaintenanceMode: 1 });
maintenanceModeSchema.index({ enabledBy: 1 });
maintenanceModeSchema.index({ createdAt: -1 }); // Get latest maintenance mode record

export interface IMaintenanceMode extends BaseDocument {
  isClientMaintenanceMode: boolean;
  isProfessionalMaintenanceMode: boolean;
  message: string;
  reason?: string;
  enabledBy: Types.ObjectId;
  enabledAt: Date;
  disabledAt?: Date;
  disabledBy?: Types.ObjectId;
}

export const MaintenanceModeModel = model<IMaintenanceMode>('MaintenanceMode', maintenanceModeSchema);

// Ensure only one active maintenance mode record exists
maintenanceModeSchema.pre('save', async function(next) {
  if ((this.isClientMaintenanceMode || this.isProfessionalMaintenanceMode) && this.isNew) {
    // If enabling maintenance mode, disable all previous active records
    await MaintenanceModeModel.updateMany(
      { _id: { $ne: this._id } },
      { 
        $set: { 
          isClientMaintenanceMode: false,
          isProfessionalMaintenanceMode: false,
          disabledAt: new Date()
        } 
      }
    );
  }
  next();
});

