import { Schema, model, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const favoriteSchema = new Schema(
  {
    client: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
    },
    professional: {
      type: Types.ObjectId,
      ref: 'User',
      required: true,
    },
  },
  timestampedSchemaOptions
);

favoriteSchema.index({ client: 1, professional: 1 }, { unique: true });

export interface IFavorite extends BaseDocument {
  client: Types.ObjectId;
  professional: Types.ObjectId;
}

export const FavoriteModel = model<IFavorite>('Favorite', favoriteSchema);

