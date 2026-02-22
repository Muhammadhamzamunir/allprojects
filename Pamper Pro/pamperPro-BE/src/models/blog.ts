import { model, Schema, Types } from 'mongoose';
import { BaseDocument, timestampedSchemaOptions } from '../type/mongoose';

const blogSchema = new Schema(
    {
        title: {
            type: String,
            required: true,
            trim: true
        },
        tags: {
            type: [String],
            default: []
        },
        author: {
            type: Types.ObjectId,
            ref: 'User',
            required: true
        },
        content: {
            type: String,
            required: true
        },
        featureImage: {
            type: String,
            default: ''
        },
        status: {
            type: String,
            enum: ['draft', 'published', 'archived'],
            default: 'published'
        },
    },
    timestampedSchemaOptions
);

blogSchema.index({ status: 1 });
blogSchema.index({ author: 1 });
blogSchema.index({ createdAt: -1 });

export interface IBlog extends BaseDocument {
    title: string;
    tags: string[];
    author: Types.ObjectId;
    content: string;
    featureImage: string;
    status: 'draft' | 'published' | 'archived';
}

export const BlogModel = model<IBlog>('Blog', blogSchema);