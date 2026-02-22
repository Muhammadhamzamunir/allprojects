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
    lastUpdatedBy: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
      // Admin who last updated the maintenance mode
    }
  },
  timestampedSchemaOptions
);

export interface IMaintenanceMode extends BaseDocument {
  isClientMaintenanceMode: boolean;
  isProfessionalMaintenanceMode: boolean;
  lastUpdatedBy: Types.ObjectId;
}

export const MaintenanceModeModel = model<IMaintenanceMode>('MaintenanceMode', maintenanceModeSchema);



