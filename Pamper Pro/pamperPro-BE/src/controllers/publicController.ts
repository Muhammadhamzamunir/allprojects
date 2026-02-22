import { Request, Response } from 'express';
import { MainServicesModel } from '../models/mainService';

export const getMainServices = async (req: Request, res: Response) => {
    try {
        const { withProfessionalCount = false } = req.query;
        let mainServices = await MainServicesModel.find();
        if(withProfessionalCount){
            mainServices = await MainServicesModel.aggregate([
                {
                    $lookup: {
                        from: 'users',
                        let: { serviceId: '$_id' },
                        pipeline: [
                            {
                                $match: {
                                    $expr: {
                                        $and: [
                                            { $eq: ['$role', 'professional'] },
                                            { $in: ['$$serviceId', { $ifNull: ['$speciality', []] }] },
                                            { $eq: ['$isDeleted', false] }
                                        ]
                                    }
                                }
                            }
                        ],
                        as: 'professionals'
                    }
                },
                {
                    $addFields: {
                        professionalCount: { $size: '$professionals' }
                    }
                },
                {
                    $project: {
                        professionals: 0
                    }
                }
            ]);
        }
        return res.status(200).json({ success: true, message: 'Main services fetched successfully', data: mainServices });
    } catch (error) {
        return res.status(500).json({ success: false, message: 'Internal server error' });
    }
}