import { Request, Response } from 'express';
import { BlogModel } from '../models/blog';
import { uploadToS3, deleteFromS3, moveFromTemporaryToPermanent } from '../utils/s3';
import { getPaginationParams, getPaginationMeta } from '../utils/pagination';

const extractTemporaryUrls = (content: string): string[] => {
    const tempUrlPattern = /https:\/\/[^/]+\.s3[^/]*\.amazonaws\.com\/temporary-blog-images\/[^\s"']+/g;
    const matches = content.match(tempUrlPattern) || [];
    return [...new Set(matches)];
};

const extractPermanentImageUrls = (content: string): string[] => {
    const permanentUrlPattern = /https:\/\/[^/]+\.s3[^/]*\.amazonaws\.com\/blog-images\/[^\s"']+/g;
    const matches = content.match(permanentUrlPattern) || [];
    return [...new Set(matches)];
};

export const saveImageTemporarily = async (req: Request, res: Response) => {
    try {
        const image = req.file as Express.Multer.File;
        if (!image) {
            return res.status(400).json({ success: false, message: 'No image provided' });
        }
        const imageUrl = await uploadToS3(image, 'temporary-blog-images', req?.user?.userId);
        return res.status(200).json({ success: true, message: 'Image saved successfully', imageUrl: imageUrl });
    } catch (error: any) {
        console.error('Save image temporarily error:', error);
    }
};

export const createBlog = async (req: Request, res: Response) => {
    try {
        const userId = req?.user?.userId;
        const { title, content, tags, status, featureImage } = req.body;
        
        if (!title || !content) {
            return res.status(400).json({ 
                success: false, 
                message: 'Title and content are required' 
            });
        }

        if (!req.file) {
            return res.status(400).json({ success: false, message: 'No feature image provided' });
        }

        const tempUrls = extractTemporaryUrls(content);
        
        let updatedContent = content;
        for (const tempUrl of tempUrls) {
            try {
                const permanentUrl = await moveFromTemporaryToPermanent(tempUrl, 'blog-images', userId);
                updatedContent = updatedContent.replace(tempUrl, permanentUrl);
            } catch (error) {
                console.error('Error moving temporary image:', error);
            }
        }

        const featureImageUrl = await uploadToS3(req.file as Express.Multer.File, 'blog-images', userId);
        const tagsArray = tags.split(',').map((tag: string) => tag.trim()).filter((tag: string) => tag.length > 0) as string[] || [];

        const blog = await BlogModel.create({
            title: title.trim(),
            content: updatedContent,
            tags: tagsArray,
            author: userId,
            status: status || 'published',
            featureImage: featureImageUrl
        });

        return res.status(201).json({
            success: true,
            message: 'Blog created successfully',
            data: blog
        });
    } catch (error: any) {
        console.error('Create blog error:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Server error', 
            error: error.message 
        });
    }
};

export const updateBlog = async (req: Request, res: Response) => {
    try {
        const { id } = req.params;
        const { title, content, tags, status, featureImage } = req.body;
        const featureImageFile = req.file as Express.Multer.File;

        const blog = await BlogModel.findById(id);
        if (!blog) {
            return res.status(404).json({ 
                success: false, 
                message: 'Blog not found' 
            });
        }

        let featureImageUrl = blog.featureImage;
        
        if (featureImageFile) {
            if (featureImageUrl) {
                try {
                    await deleteFromS3(featureImageUrl);
                } catch (error) {
                    console.error('Error deleting old image:', error);
                }
            }
            featureImageUrl = await uploadToS3(featureImageFile, 'blog-images', req?.user?.userId);
        } else {
            featureImageUrl = featureImage?.trim();
        }

        let updatedContent = content || blog.content;
        
        const oldPermanentUrls = extractPermanentImageUrls(blog.content);
        const newPermanentUrls = content ? extractPermanentImageUrls(content) : oldPermanentUrls;
        const removedUrls = oldPermanentUrls.filter(url => !newPermanentUrls.includes(url));
        
        for (const removedUrl of removedUrls) {
            try {
                await deleteFromS3(removedUrl);
            } catch (error) {
                console.error('Error deleting removed image from S3:', error);
            }
        }
        
        if (content) {
            const tempUrls = extractTemporaryUrls(content);
            
            for (const tempUrl of tempUrls) {
                try {
                    const permanentUrl = await moveFromTemporaryToPermanent(tempUrl, 'blog-images', req?.user?.userId);
                    updatedContent = updatedContent.replace(tempUrl, permanentUrl);
                } catch (error) {
                    console.error('Error moving temporary image:', error);
                }
            }
        }

        let tagsArray = blog.tags as string[];
        if (tags !== undefined) {
            tagsArray = tags.split(',').map((tag: string) => tag.trim()).filter((tag: string) => tag.length > 0) as string[] || [];
        }

        const updatedBlog = await BlogModel.findByIdAndUpdate(
            id,
            {
                ...(title && { title: title.trim() }),
                ...(content && { content: updatedContent }),
                ...(tags !== undefined && { tags: tagsArray }),
                ...(status && { status }),
                ...(featureImageUrl && { featureImage: featureImageUrl }),
            },
            { new: true }
        ).populate('author', 'name email');

        return res.status(200).json({
            success: true,
            message: 'Blog updated successfully',
            data: updatedBlog
        });
    } catch (error: any) {
        console.error('Update blog error:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Server error', 
            error: error.message 
        });
    }
};

export const deleteBlog = async (req: Request, res: Response) => {
    try {
        const { id } = req.params;

        const blog = await BlogModel.findById(id);
        if (!blog) {
            return res.status(404).json({ 
                success: false, 
                message: 'Blog not found' 
            });
        }

        if (blog.featureImage) {
            try {
                await deleteFromS3(blog.featureImage);
            } catch (error) {
                console.error('Error deleting feature image from S3:', error);
            }
        }

        const imageUrls = extractPermanentImageUrls(blog.content);
        for (const imageUrl of imageUrls) {
            try {
                await deleteFromS3(imageUrl);
            } catch (error) {
                console.error('Error deleting image from S3:', error);
            }
        }
        await BlogModel.findByIdAndDelete(id);

        return res.status(200).json({
            success: true,
            message: 'Blog deleted successfully'
        });
    } catch (error: any) {
        console.error('Delete blog error:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Server error', 
            error: error.message 
        });
    }
};

export const getBlogById = async (req: Request, res: Response) => {
    try {
        const { id } = req.params;
        const query: any = { _id: id};
        const blog = await BlogModel.findOne(query)
            .populate('author', 'name email')
            .select('-__v');

        if (!blog) {
            return res.status(404).json({ 
                success: false, 
                message: 'Blog not found' 
            });
        }

        return res.status(200).json({
            success: true,
            message: 'Blog fetched successfully',
            data: blog
        });
    } catch (error: any) {
        console.error('Get blog error:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Server error', 
            error: error.message 
        });
    }
};

export const getAllBlogs = async (req: Request, res: Response) => {
    try {
        const { page, limit, skip } = getPaginationParams(req, 10);
        const query: any = { };
        const [total, blogs] = await Promise.all([
            BlogModel.countDocuments(query),
            BlogModel.find(query)
                .populate('author', 'name email')
                .select('-__v')
                .sort({ createdAt: -1 })
                .skip(skip)
                .limit(limit)
        ]);

        return res.status(200).json({
            success: true,
            message: 'Blogs fetched successfully',
            data: blogs,
            pagination: getPaginationMeta(total, page, limit)
        });
    } catch (error: any) {
        console.error('Get all blogs error:', error);
        return res.status(500).json({ 
            success: false, 
            message: 'Server error', 
            error: error.message 
        });
    }
};

export const getTotalBlogsCount = async (req: Request, res: Response) => {
    try {
        const count = await BlogModel.countDocuments();
        return res.status(200).json({ success: true, message: 'Total blogs count fetched successfully', data: count });
    } catch (error: any) {
        console.error('Get total blogs count error:', error);
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
};