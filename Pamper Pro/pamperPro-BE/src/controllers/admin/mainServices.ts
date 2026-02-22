import { Request, Response } from 'express';
import { MainServicesModel } from '../../models/mainService';
import { uploadToS3, deleteFromS3 } from '../../utils/s3';

export const createMainService = async (req: Request, res: Response) => {
    try {
     const userId = req?.user?.userId;
    const { name, description, featureIcon } = req.body;
      if (!name || !description) {
        return res.status(400).json({ success: false, message: 'name and description are required' });
      }
  
      const existing = await MainServicesModel.findOne({ name: name.trim() });
      if (existing) {
        return res.status(409).json({ success: false, message: 'Main service with this name already exists' });
      }
  
      const featureIconFile = req.file;
    const uploadedFeatureIcon = featureIconFile
      ? await uploadToS3(featureIconFile, 'main-service-icons', name)
      : (typeof featureIcon === 'string' ? featureIcon.trim() : '');

    if (!uploadedFeatureIcon) {
      return res.status(400).json({ success: false, message: 'featureIcon is required (upload a file or provide a URL)' });
    }
  
      const mainService = await MainServicesModel.create({
        name: name.trim(),
        description,
        icon: uploadedFeatureIcon,
        createdBy: userId
      });
  
      return res.status(201).json({
        success: true,
        message: 'Main service created successfully',
        data: mainService
      });
    } catch (error: any) {
      return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
  };

  export const 
  getMainServiceById = async (req: Request, res: Response) => {
    try {
        const { id } = req.params;
        const mainService = await MainServicesModel.findById(id);
        return res.status(200).json({ success: true, message: 'Main service fetched successfully', data: mainService });
    } catch (error: any) {
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
  }
  export const updateMainService = async (req: Request, res: Response) => { 
    try {
        const { id } = req.params;
        const { name, featureIcon, description } = req.body;
        const featureIconFile = req.file;
        let featureIconUrl = '';
        let mainService = await MainServicesModel.findById(id);
        
        if(featureIconFile){
            await deleteFromS3(mainService?.icon || ''); 
            featureIconUrl = await uploadToS3(featureIconFile, 'main-service-icons', name);
        }else if(featureIcon){
            featureIconUrl = featureIcon.trim();
        }
  
        if (!featureIconUrl) {
            return res.status(400).json({ success: false, message: 'featureIcon is required (upload a file or provide a URL)' });
        }
        
        mainService = await MainServicesModel.findByIdAndUpdate(id, { name, icon:featureIconUrl, description }, { new: true });
        return res.status(200).json({ success: true, message: 'Main service updated successfully', data: mainService });
    } catch (error: any) {
        return res.status(500).json({ success: false, message: 'Server error', error: error.message });
    }
  }