import { Request, Response } from 'express';
import { UserModel } from '../../models/userModel';
import { BookingModel } from '../../models/booking';
import { userRole, SubscriptionStatus, ProfessionalPlanType } from '../../utils/enums';
import { ProfessionalSubscriptionModel } from '../../models/subscription';

export const userAnalytics = async (req: Request, res: Response) => {
    try {
        const thirtyDaysAgo = new Date();
        thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
        const totalVerifiedProfessionals = await UserModel.countDocuments({
            role: userRole.PROFESSIONAL,
            kycVerified: true,
            isDeleted: false,
            signupOtpVerified: true
        });
        const totalRegisteredClients = await UserModel.countDocuments({
            role: userRole.CLIENT,
            isDeleted: false,
            signupOtpVerified: true
        });
        
        const inActiveUsers = await UserModel.countDocuments({
            'lastActivity.datetime': { $lt: thirtyDaysAgo }
        });
        const activeUsers = await UserModel.countDocuments({
            'lastActivity.datetime': { $gt: thirtyDaysAgo }
        });

        return res.status(200).json({
            success: true,
            message: 'User analytics fetched successfully',
            data: {
                totalVerifiedProfessionals,
                totalRegisteredClients,
                inActiveUsers,
                activeUsers
            }
        });

    } catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const bookingAnalytics = async (req: Request, res: Response) => {
    try {
        const { range } = req.query as { range?: string };
        
        // Default to 7 days if no range specified
        const rangeType = range || '7days';
        
        // Validate range parameter
        const validRanges = ['7days', '30days', '6months'];
        if (!validRanges.includes(rangeType)) {
            return res.status(400).json({
                success: false,
                message: 'Invalid range. Must be one of: 7days, 30days, 6months'
            });
        }

        const now = new Date();
        const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        startOfToday.setHours(0, 0, 0, 0);

        // Calculate date ranges and bucket keys based on range type
        let startDate: Date;
        let endDate: Date;
        let previousStartDate: Date;
        let previousEndDate: Date;
        let groupByFormat: string;
        let bucketKeys: string[] = [];
        let previousBucketKeys: string[] = [];

        if (rangeType === '7days') {
            // Current 7-day window (inclusive) ending today
            startDate = new Date(startOfToday);
            startDate.setDate(startDate.getDate() - 6);
            endDate = new Date(startOfToday);
            endDate.setDate(endDate.getDate() + 1); // exclusive

            // Previous 7-day window
            previousStartDate = new Date(startDate);
            previousStartDate.setDate(previousStartDate.getDate() - 7);
            previousEndDate = new Date(startDate); // exclusive for previous window

            groupByFormat = '%Y-%m-%d'; // Group by day

            // Build bucket keys (7 days)
            const buildKeys = (baseStart: Date, days: number) =>
                Array.from({ length: days }, (_, i) => {
                    const d = new Date(baseStart);
                    d.setDate(d.getDate() + i);
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    const day = String(d.getDate()).padStart(2, '0');
                    return `${y}-${m}-${day}`;
                });
            bucketKeys = buildKeys(startDate, 7);
            previousBucketKeys = buildKeys(previousStartDate, 7);
        } else if (rangeType === '30days') {
            // Current 30-day window ending today
            startDate = new Date(startOfToday);
            startDate.setDate(startDate.getDate() - 29);
            endDate = new Date(startOfToday);
            endDate.setDate(endDate.getDate() + 1); // exclusive

            // Previous 30-day window
            previousStartDate = new Date(startDate);
            previousStartDate.setDate(previousStartDate.getDate() - 30);
            previousEndDate = new Date(startDate); // exclusive for previous window

            groupByFormat = '%Y-%m-%d'; // Group by day

            // Build bucket keys (30 days)
            const buildKeys = (baseStart: Date, days: number) =>
                Array.from({ length: days }, (_, i) => {
                    const d = new Date(baseStart);
                    d.setDate(d.getDate() + i);
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    const day = String(d.getDate()).padStart(2, '0');
                    return `${y}-${m}-${day}`;
                });
            bucketKeys = buildKeys(startDate, 30);
            previousBucketKeys = buildKeys(previousStartDate, 30);
        } else { // 6months
            // Current 6-month window including current month (6 buckets)
            const startMonth = new Date(startOfToday.getFullYear(), startOfToday.getMonth(), 1);
            startMonth.setMonth(startMonth.getMonth() - 5); // include current month as sixth
            startDate = startMonth;
            endDate = new Date(startOfToday.getFullYear(), startOfToday.getMonth() + 1, 1); // first of next month

            // Previous 6-month window
            previousStartDate = new Date(startDate);
            previousStartDate.setMonth(previousStartDate.getMonth() - 6);
            previousEndDate = new Date(startDate); // exclusive for previous window

            groupByFormat = '%Y-%m'; // Group by month

            // Build bucket keys (6 months)
            const buildMonthKeys = (baseStart: Date, months: number) =>
                Array.from({ length: months }, (_, i) => {
                    const d = new Date(baseStart);
                    d.setMonth(d.getMonth() + i);
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    return `${y}-${m}`;
                });
            bucketKeys = buildMonthKeys(startDate, 6);
            previousBucketKeys = buildMonthKeys(previousStartDate, 6);
        }

        // Get category-based analytics with time series
        const categoryAnalytics = await BookingModel.aggregate([
            // Match bookings in the date range
            {
                $match: {
                    date: { $gte: startDate, $lt: endDate }
                }
            },
            // Lookup services
            {
                $lookup: {
                    from: 'professionalservices',
                    localField: 'services',
                    foreignField: '_id',
                    as: 'servicesData'
                }
            },
            // Unwind services to get individual service bookings
            {
                $unwind: '$servicesData'
            },
            // Lookup category
            {
                $lookup: {
                    from: 'professionalservicescategories',
                    localField: 'servicesData.category',
                    foreignField: '_id',
                    as: 'categoryData'
                }
            },
            // Unwind category
            {
                $unwind: {
                    path: '$categoryData',
                    preserveNullAndEmptyArrays: true
                }
            },
            // Group by category and date
            {
                $group: {
                    _id: {
                        category: { $ifNull: ['$categoryData.name', 'Other'] },
                        date: '$date'
                    },
                    count: { $sum: 1 }
                }
            },
            // Group by category to get totals
            {
                $group: {
                    _id: '$_id.category',
                    total: { $sum: '$count' },
                    timeSeries: {
                        $push: {
                            date: '$_id.date',
                            count: '$count'
                        }
                    }
                }
            },
            // Project final format
            {
                $project: {
                    _id: 0,
                    category: '$_id',
                    total: 1,
                    timeSeries: 1
                }
            },
            // Sort by total descending
            {
                $sort: { total: -1 }
            }
        ]);

        // Get previous period data for comparison (to calculate increases)
        const previousPeriodData = await BookingModel.aggregate([
            {
                $match: {
                    date: { $gte: previousStartDate, $lt: previousEndDate }
                }
            },
            {
                $lookup: {
                    from: 'professionalservices',
                    localField: 'services',
                    foreignField: '_id',
                    as: 'servicesData'
                }
            },
            {
                $unwind: '$servicesData'
            },
            {
                $lookup: {
                    from: 'professionalservicescategories',
                    localField: 'servicesData.category',
                    foreignField: '_id',
                    as: 'categoryData'
                }
            },
            {
                $unwind: {
                    path: '$categoryData',
                    preserveNullAndEmptyArrays: true
                }
            },
            {
                $group: {
                    _id: { $ifNull: ['$categoryData.name', 'Other'] },
                    total: { $sum: 1 }
                }
            },
            {
                $project: {
                    _id: 0,
                    category: '$_id',
                    total: 1
                }
            }
        ]);

        // Create a map of previous period totals
        const previousTotalsMap = new Map(
            previousPeriodData.map(item => [item.category, item.total])
        );

        // Format category data with booking count difference vs previous period
        const categories = categoryAnalytics.map(cat => {
            const previousTotal = previousTotalsMap.get(cat.category) || 0;
            const difference = cat.total - previousTotal; // positive or negative

            return {
                name: cat.category,
                total: cat.total,
                previousTotal,
                difference
            };
        })
        // Already sorted in aggregation, but ensure sorting and limit to top 6
        .sort((a, b) => b.total - a.total)
        .slice(0, 6);

        // Helper to build filled time series from an aggregation result and bucket keys
        const buildTimeSeries = async (matchStart: Date, matchEnd: Date, keys: string[]) => {
            const seriesAgg = await BookingModel.aggregate([
                { $match: { date: { $gte: matchStart, $lt: matchEnd } } },
                {
                    $group: {
                        _id: {
                            $dateToString: {
                                format: groupByFormat,
                                date: '$date'
                            }
                        },
                        bookings: { $sum: 1 }
                    }
                }
            ]);

            const map = new Map<string, number>(
                seriesAgg.map((item: any) => [item._id, item.bookings])
            );

            return keys.map(key => ({
                date: key,
                bookings: map.get(key) || 0
            }));
        };

        const timeSeries = await buildTimeSeries(startDate, endDate, bucketKeys);
        const previousTimeSeries = await buildTimeSeries(previousStartDate, previousEndDate, previousBucketKeys);

        return res.status(200).json({
            success: true,
            message: 'Booking analytics fetched successfully',
            data: {
                range: rangeType,
                categories,
                timeSeries,
                previousTimeSeries
            }
        });
    } catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}

export const professionalSubscriptionAnalytics = async (req: Request, res: Response) => {
    try {
        const now = new Date();
        const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1); 
        const prevStartOfMonth = new Date(startOfMonth);
        prevStartOfMonth.setMonth(prevStartOfMonth.getMonth() - 1);
        const prevEndOfMonth = new Date(startOfMonth);
        const purchasesByPlan = async (start: Date, end: Date) => {
            const agg = await ProfessionalSubscriptionModel.aggregate([
                { $match: { createdAt: { $gte: start, $lt: end } } },
                { $group: { _id: '$planType', count: { $sum: 1 } } }
            ]);
            return new Map(agg.map((i: any) => [i._id, i.count]));
        };

        const currentPurchases = await purchasesByPlan(startOfMonth, endOfMonth);
        const previousPurchases = await purchasesByPlan(prevStartOfMonth, prevEndOfMonth);
        const activeStatuses = [
            SubscriptionStatus.ACTIVE,
            SubscriptionStatus.TRIALING,
            SubscriptionStatus.PAST_DUE,
            SubscriptionStatus.INCOMPLETE
        ];

        const churnByPlan = async (planType: ProfessionalPlanType) => {
            const activeAtStart = await ProfessionalSubscriptionModel.countDocuments({
                planType,
                createdAt: { $lt: startOfMonth },
                status: { $in: activeStatuses }
            });

            const cancellationsThisMonth = await ProfessionalSubscriptionModel.countDocuments({
                planType,
                status: SubscriptionStatus.CANCELLED,
                updatedAt: { $gte: startOfMonth, $lt: endOfMonth }
            });

            const churnRate =
                activeAtStart > 0 ? parseFloat(((cancellationsThisMonth / activeAtStart) * 100).toFixed(1)) : 0;

            return { churnRate, cancellationsThisMonth, activeAtStart };
        };

        const plans: ProfessionalPlanType[] = [
            ProfessionalPlanType.FREE_TRIAL,
            ProfessionalPlanType.STANDARD,
            ProfessionalPlanType.PREMIUM
        ];

        const planStats = [];
        for (const plan of plans) {
            const current = currentPurchases.get(plan) || 0;
            const previous = previousPurchases.get(plan) || 0;
            const increase = current - previous; // can be negative
            const churn = await churnByPlan(plan);
            const totalOnPlan = await ProfessionalSubscriptionModel.countDocuments({ planType: plan });

            planStats.push({
                planType: plan,
                currentMonthPurchases: current,
                previousMonthPurchases: previous,
                increase,
                churnRate: churn.churnRate,
                cancellationsThisMonth: churn.cancellationsThisMonth,
                activeAtStartOfMonth: churn.activeAtStart,
                totalOnPlan
            });
        }

        const activeProfessionalSubscriptions = await ProfessionalSubscriptionModel.countDocuments({
            status: SubscriptionStatus.ACTIVE
        });

        return res.status(200).json({
            success: true,
            message: 'Professional subscription analytics fetched successfully',
            data: {
                activeProfessionalSubscriptions,
                plans: planStats,
                range: {
                    current: { start: startOfMonth, end: endOfMonth },
                    previous: { start: prevStartOfMonth, end: prevEndOfMonth }
                }
            }
        });
    } catch (error: any) {
        return res.status(500).json({
            success: false,
            message: 'Internal server error',
            error: error.message
        });
    }
}