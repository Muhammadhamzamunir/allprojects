import { Request, Response } from 'express';
import { Types } from 'mongoose';
import { ProfessionalServicesCategoryModel } from '../../models/professionalServicesCategory';
import { ProfessionalService } from '../../models/professionalService';
import { ProfessionalSubService } from '../../models/professionalSubService';
import { uploadToS3, deleteFromS3 } from '../../utils/s3';

export const createCategory = async (req: Request, res: Response) => {
    try {
        const { name } = req.body;
        const userId = (req as any)?.user?.userId;
        const category = await ProfessionalServicesCategoryModel.create({
            name,
            createdBy: userId
        });
        return res.status(200).json({
            success: true,
            message: 'Category created successfully',
            data: category
        });
    } catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const getCurrentUserCategories = async (req: Request, res: Response) => {
    try {
        const userId = (req as any)?.user?.userId;
        const categories = await ProfessionalServicesCategoryModel.find({ createdBy: userId });
        return res.status(200).json({
            success: true,
            message: 'Categories fetched successfully',
            data: categories
        });
    } catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const createService = async (req: Request, res: Response) => {
  try {
    const userId = (req as any)?.user?.userId;
    const userEmail = (req as any)?.user?.email;

    let {
      title,
      description,
      category,
      price,
      currency,
      duration,
      featureImage,
      customImages,
      subServices
    } = req.body;

    if (!title || !description || !category || price == null || !currency || duration == null) {
      return res.status(400).json({
        success: false,
        message: 'Missing required fields'
      });
    }

    const priceNum = Number(price);
    const durationNum = Number(duration);

    if (Number.isNaN(priceNum) || Number.isNaN(durationNum)) {
      return res.status(400).json({
        success: false,
        message: 'price and duration must be numbers'
      });
    }

    const parseJsonField = (val: any) => {
      if (typeof val === 'string') {
        const trimmed = val.trim();
        if (trimmed.startsWith('[') || trimmed.startsWith('{')) {
          try {
            return JSON.parse(trimmed);
          } catch {
            return undefined;
          }
        }
      }
      return val;
    };

    category = parseJsonField(category) || JSON.parse(category);
    subServices = parseJsonField(subServices);

    const files: Express.Multer.File[] = Array.isArray(req.files)
      ? (req.files as Express.Multer.File[])
      : [];

    const featureImageFile = files.find(f => f.fieldname === 'featureImage');
    const customImageFiles = files.filter(f => f.fieldname === 'customImages');

    const uploadedFeatureImage = featureImageFile
      ? await uploadToS3(featureImageFile, 'professional-services', userEmail)
      : featureImage;

    const uploadedCustomImages = customImageFiles.length
      ? await Promise.all(
          customImageFiles.map(file =>
            uploadToS3(file, 'professional-services', userEmail)
          )
        )
      : customImages;

    const service = await ProfessionalService.create({
      professional: userId,
      title,
      description,
      category,
      price: priceNum,
      currency,
      duration: durationNum,
      featureImage: uploadedFeatureImage,
      customImages: uploadedCustomImages
    });

    // Handle subServices creation if provided
    const createdSubServices = [];
    if (subServices && Array.isArray(subServices)) {
      for (let i = 0; i < subServices.length; i++) {
        const subServiceData = subServices[i];
        
        if (!subServiceData.title || subServiceData.price == null || 
            subServiceData.duration == null || !subServiceData.currency) {
          continue; // Skip invalid subservices
        }

        const subPriceNum = Number(subServiceData.price);
        const subDurationNum = Number(subServiceData.duration);

        if (Number.isNaN(subPriceNum) || Number.isNaN(subDurationNum)) {
          continue; // Skip invalid numbers
        }

        // Look for files with fieldname pattern like 'subServices[0][featureImage]'
        const subServiceImageFile = files.find((f) => 
          f.fieldname === `subServices[${i}][featureImage]` || 
          f.fieldname === `subServices.${i}.featureImage`
        );

        const uploadedSubFeatureImage = subServiceImageFile
          ? await uploadToS3(subServiceImageFile, 'professional-subservices', userEmail)
          : subServiceData.featureImage;

        const subService = await ProfessionalSubService.create({
          professional: userId,
          service: service._id,
          title: subServiceData.title,
          price: subPriceNum,
          duration: subDurationNum,
          currency: subServiceData.currency,
          featureImage: uploadedSubFeatureImage,
          order: i
        });

        createdSubServices.push(subService);
        service.subServices.push(subService._id as any);
      }
      
      // Save the service with updated subServices array
      if (createdSubServices.length > 0) {
        await service.save();
      }
    }

    return res.status(201).json({
      success: true,
      message: 'Service created successfully',
      data: {
        service,
        subServices: createdSubServices
      }
    });

  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: error.message || 'Internal server error'
    });
  }
};

export const getCurrentUserServices = async (req: Request, res: Response) => {
    try {
        const userId = (req as any)?.user?.userId;
        const services = await ProfessionalService.find({ professional: userId })
            .populate('category')
            .populate({
              path: 'subServices',
              model: 'ProfessionalSubService',
              match: { status: 'active' },
              select: ['title', 'price', 'duration', 'currency', 'featureImage'],
              options: { sort: { createdAt: -1 } },
            })
            .sort({ createdAt: -1 });
        return res.status(200).json({
            success: true,
            message: 'Services fetched successfully',
            data: services
        });
    }
    catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const getCurrentUserSubServices = async (req: Request, res: Response) => {
    try {
        const userId = (req as any)?.user?.userId;
        const subServices = await ProfessionalSubService
            .find({ 
                professional: userId,
                status: 'active'
            })
            .sort({ order: 1 }); 
        return res.status(200).json({
            success: true,
            message: 'SubServices fetched successfully',
            data: subServices
        });
    }
    catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const getServiceStats = async (req: Request, res: Response) => {
    try {
        const userId = (req as any)?.user?.userId;    
        const servicesCount = await ProfessionalService.countDocuments({ professional: userId });
        const subServicesCount = await ProfessionalSubService.countDocuments({ professional: userId });
        const totalCategoriesCount = await ProfessionalServicesCategoryModel.countDocuments({ createdBy: userId });

        return res.status(200).json({
            success: true,
            message: 'Service stats fetched successfully',
            data: {
                services: servicesCount,
                subServices: subServicesCount,
                totalCategories: totalCategoriesCount
            }
        });
    }
    catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const updateServiceStatus = async (req: Request, res: Response) => {
    try {
        const { serviceId } = req.params;
        const { status } = req.body;

        if (!['active', 'inactive'].includes(status)) {
            return res.status(400).json({
                success: false,
                message: 'Invalid status. Must be "active" or "inactive"'
            });
        }

        const service = await ProfessionalService.findByIdAndUpdate(
            serviceId, 
            { status }, 
            { new: true, runValidators: true }
        );
        return res.status(200).json({
            success: true,
            message: 'Service status updated successfully',
            data: service
        });
    }
    catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const getServiceById = async (req: Request, res: Response) => {
  try {
    const { serviceId } = req.params;
    const service = await ProfessionalService.findById(serviceId)
      .populate('category')
      .populate({
        path: 'subServices',
        model: 'ProfessionalSubService',
        match: { status: 'active' },
        options: { sort: { createdAt: -1 } },
      })
      .sort({ createdAt: -1 });
    
    return res.status(200).json({
      success: true,
      message: 'Service fetched successfully',
      data: service
    });
  }
  catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message
    });
  }
}

export const updateService = async (req: Request, res: Response) => {
  try {
    const { serviceId } = req.params;
    const userId = (req as any)?.user?.userId;
    const userEmail = (req as any)?.user?.email;

    let { title, description, category, price, currency, duration, featureImage, customImages, subServices } = req.body;

    const service = await ProfessionalService.findById(serviceId);
    
    if (!service) {
      return res.status(404).json({
        success: false,
        message: 'Service not found'
      });
    }

    if (service.professional.toString() !== userId) {
      return res.status(403).json({
        success: false,
        message: 'Unauthorized to update this service'
      });
    }

    const parseJsonField = (val: any) => {
      if (typeof val === 'string') {
        const trimmed = val.trim();
        if (trimmed.startsWith('[') || trimmed.startsWith('{')) {
          try {
            return JSON.parse(trimmed);
          } catch {
            return undefined;
          }
        }
      }
      return val;
    };

    category = parseJsonField(category);
    subServices = parseJsonField(subServices);

    const uploadedFiles: Express.Multer.File[] = Array.isArray(req.files) ? (req.files as Express.Multer.File[]) : [];
    const featureImageFile = uploadedFiles.find((f) => f.fieldname === 'featureImage');

    if (featureImageFile) {
      if (service.featureImage) {
        await deleteFromS3(service.featureImage);
      }
      const fileUrl = await uploadToS3(featureImageFile, 'professional-services', userEmail);
      service.featureImage = fileUrl;
    } else if (typeof featureImage === 'string' && featureImage.trim()) {
      service.featureImage = featureImage.trim();
    }

    const customImageFiles = uploadedFiles.filter((f) => f.fieldname === 'customImages');
    const customImagesFieldSent = 'customImages' in req.body || customImageFiles.length > 0;
    
    let newCustomImageUrls: string[] = [];
    if (customImages) {
      if (Array.isArray(customImages)) {
        newCustomImageUrls = customImages.filter((url: any) => typeof url === 'string' && url.trim());
      } else if (typeof customImages === 'string' && customImages.trim()) {
        newCustomImageUrls = [customImages.trim()];
      }
    }

    for (const file of customImageFiles) {
      const fileUrl = await uploadToS3(file, 'professional-services', userEmail);
      newCustomImageUrls.push(fileUrl);
    }

    if (customImagesFieldSent) {
      const oldCustomImageUrls = service.customImages || [];
      const urlsToDelete = oldCustomImageUrls.filter((oldUrl) => !newCustomImageUrls.includes(oldUrl));
      
      for (const urlToDelete of urlsToDelete) {
        await deleteFromS3(urlToDelete);
      }
      
      service.customImages = newCustomImageUrls;
    }

    if (title !== undefined) service.title = title;
    if (description !== undefined) service.description = description;
    if (category !== undefined) service.category = category;
    if (price !== undefined) service.price = Number(price);
    if (currency !== undefined) service.currency = currency;
    if (duration !== undefined) service.duration = Number(duration);

    await service.save();

    // Track which subservice IDs are being updated/created
    const providedSubServiceIds: string[] = [];

    if (subServices && Array.isArray(subServices)) {
      for (let i = 0; i < subServices.length; i++) {
        const subServiceData = subServices[i];
        
        // If _id exists, update existing subservice
        if (subServiceData._id) {
          const subService = await ProfessionalSubService.findById(subServiceData._id);
          
          if (!subService) continue;

          if (subService.professional.toString() !== userId) continue;

          if (subService.service.toString() !== serviceId) continue;

          // Track this subservice as active
          providedSubServiceIds.push(subServiceData._id);

          const subServiceImageFile = uploadedFiles.find((f) => 
            f.fieldname === `subServices[${i}][featureImage]` || 
            f.fieldname === `subServices.${i}.featureImage`
          );

          if (subServiceImageFile) {
            if (subService.featureImage) {
              await deleteFromS3(subService.featureImage);
            }
            const fileUrl = await uploadToS3(subServiceImageFile, 'professional-subservices', userEmail);
            subService.featureImage = fileUrl;
          } else if (subServiceData.featureImage && typeof subServiceData.featureImage === 'string' && subServiceData.featureImage.trim()) {
            subService.featureImage = subServiceData.featureImage.trim();
          }

          if (subServiceData.title !== undefined) subService.title = subServiceData.title;
          if (subServiceData.price !== undefined) subService.price = Number(subServiceData.price);
          if (subServiceData.duration !== undefined) subService.duration = Number(subServiceData.duration);
          if (subServiceData.currency !== undefined) subService.currency = subServiceData.currency;
          if (subServiceData.order !== undefined) subService.order = Number(subServiceData.order);
          
          // Set status to active
          subService.status = 'active';

          await subService.save();
        } 
        // If no _id, create new subservice
        else {
          if (!subServiceData.title || subServiceData.price == null || 
              subServiceData.duration == null || !subServiceData.currency) {
            continue;
          }

          const subPriceNum = Number(subServiceData.price);
          const subDurationNum = Number(subServiceData.duration);

          if (Number.isNaN(subPriceNum) || Number.isNaN(subDurationNum)) {
            continue;
          }

          const subServiceImageFile = uploadedFiles.find((f) => 
            f.fieldname === `subServices[${i}][featureImage]` || 
            f.fieldname === `subServices.${i}.featureImage`
          );

          const uploadedSubFeatureImage = subServiceImageFile
            ? await uploadToS3(subServiceImageFile, 'professional-subservices', userEmail)
            : subServiceData.featureImage;

          // Get order: use provided order or calculate next order
          let orderValue;
          if (subServiceData.order !== undefined) {
            orderValue = Number(subServiceData.order);
          } else {
            const lastSubService = await ProfessionalSubService
              .findOne({ service: serviceId })
              .sort({ order: -1 });
            orderValue = lastSubService ? lastSubService.order + 1 : service.subServices.length;
          }

          const newSubService = await ProfessionalSubService.create({
            professional: userId,
            service: serviceId,
            title: subServiceData.title,
            price: subPriceNum,
            duration: subDurationNum,
            currency: subServiceData.currency,
            featureImage: uploadedSubFeatureImage,
            order: orderValue,
            status: 'active' // New subservices are active by default
          });

          // Track this new subservice
          providedSubServiceIds.push((newSubService._id as Types.ObjectId).toString());

          // Add new subservice to service's subServices array
          service.subServices.push(newSubService._id as any);
          await service.save();
        }
      }

      // Set status to 'inactive' for subservices NOT in the provided array
      await ProfessionalSubService.updateMany(
        {
          service: serviceId,
          professional: userId,
          _id: { $nin: providedSubServiceIds }
        },
        {
          $set: { status: 'inactive' }
        }
      );
    }

    // Populate subservices and filter out inactive ones
    await service.populate('subServices');
    
    // Filter out inactive subservices from the response
    if (service.subServices && Array.isArray(service.subServices)) {
      service.subServices = service.subServices.filter((subService: any) => {
        return subService && subService.status === 'active';
      });
    }

    return res.status(200).json({
      success: true,
      message: 'Service updated successfully',
      data: service
    });
  }
  catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Internal server error',
      error: error.message
    });
  }
}