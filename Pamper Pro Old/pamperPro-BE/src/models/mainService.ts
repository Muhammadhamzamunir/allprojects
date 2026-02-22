import { model, Schema, Types } from "mongoose";
import { BaseDocument, timestampedSchemaOptions } from "../type/mongoose";


const mainServiceSchema = new Schema({
  name: {
    type: String,
    required: true
  },
  icon:{
    type: String,
    required: true
  },
  isActive: {
    type: Boolean,
    default: true
  },
  createdBy: {
    type: Types.ObjectId,
    ref: 'User',
    required: true
  }
}, timestampedSchemaOptions);

mainServiceSchema.index({ name: 1 }); 
mainServiceSchema.index({ isActive: 1 }); 
mainServiceSchema.index({ isActive: 1, name: 1 });
mainServiceSchema.index({ createdBy: 1 });

export interface IMainServices extends BaseDocument {
  name: string;
  icon: string;
  isActive: boolean;
}
export const MainServices = model<IMainServices>("MainServices", mainServiceSchema);