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
  description: {
    type: String,
    required: true
  },
  createdBy: {
    type: Types.ObjectId,
    ref: 'User',
    required: true
  },
  updatedBy: {
    type: Types.ObjectId,
    ref: 'User'
  }
}, timestampedSchemaOptions);

mainServiceSchema.index({ name: 1 }); 
mainServiceSchema.index({ createdBy: 1 });

export interface IMainServices extends BaseDocument {
  name: string;
  icon: string;
  description: string;
  createdBy: Types.ObjectId;
  updatedBy: Types.ObjectId;
}
export const MainServicesModel = model<IMainServices>("MainServices", mainServiceSchema);