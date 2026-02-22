import { Request, Response } from 'express';
import { BookingModel } from '../../models/booking';
import { UserModel } from '../../models/userModel';
import { userRole } from '../../utils/enums';
import { ProfessionalReviewModel } from '../../models/professionalReview';
import { EarningsTransactionModel } from '../../models/earningsTransaction';
import { AdminAnnouncementsModel } from '../../models/adminAnnouncements';
import { MainServicesModel } from '../../models/mainService';

/**
 * Query builders for common filters
 */
const getVerifiedProfessionalsQuery = () => ({
  role: userRole.PROFESSIONAL,
  kycVerified: true,
  isDeleted: false,
  signupOtpVerified: true,
});

const getVerifiedClientsQuery = () => ({
  role: userRole.CLIENT,
  isDeleted: false,
  signupOtpVerified: true,
});

const getDisputedReviewsQuery = () => ({
  dispute: {
    isDisputed: true,
  },
});
const getCommonStats = async () => {
  const [
    totalVerifiedProfessionals,
    totalVerifiedClients,
    totalDisputedReviews,
  ] = await Promise.all([
    UserModel.countDocuments(getVerifiedProfessionalsQuery()),
    UserModel.countDocuments(getVerifiedClientsQuery()),
    ProfessionalReviewModel.countDocuments(getDisputedReviewsQuery()),
  ]);

  return {
    totalVerifiedProfessionals,
    totalVerifiedClients,
    totalDisputedReviews,
  };
};

const getMonthlyBookingsRevenue = async () => {
  const now = new Date();
  const currentYear = now.getFullYear();
  const currentMonth = now.getMonth(); // 0-indexed (0 = January, 11 = December)
  
  // Calculate date range: last 8 months (June to January)
  // If current month is before June, show previous year's June to current year's January
  // Otherwise, show current year's June to next year's January
  const baseYear = currentMonth < 5 ? currentYear - 1 : currentYear;
  const startDate = new Date(baseYear, 5, 1); // June (month 5)
  const endDate = new Date(baseYear + 1, 1, 1); // February of next year (exclusive)
  
  // Calculate number of weeks in the period
  const timeDiff = endDate.getTime() - startDate.getTime();
  const daysDiff = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
  const weeksInPeriod = daysDiff / 7;
  
  // Get all bookings in the date range
  const bookings = await BookingModel.find({
    date: { $gte: startDate, $lt: endDate }
  }).populate('services', 'price').lean();
  
  // Get all earnings transactions for these bookings
  const bookingIds = bookings.map(b => b._id);
  const earningsTransactions = await EarningsTransactionModel.find({
    booking: { $in: bookingIds }
  }).lean();
  
  // Create a map of booking ID to bookingAmount for quick lookup
  const earningsMap = new Map<string, number>();
  earningsTransactions.forEach(et => {
    earningsMap.set(et.booking.toString(), et.bookingAmount);
  });
  
  // Calculate total bookings and revenue for average calculation
  let totalBookings = 0;
  let totalRevenue = 0;
  
  // Group bookings by month and calculate stats
  const monthMap = new Map<string, { month: string; bookings: number; revenue: number; sortOrder: number }>();
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  
  bookings.forEach(booking => {
    const bookingDate = new Date(booking.date);
    const month = bookingDate.getMonth();
    const year = bookingDate.getFullYear();
    const monthKey = `${year}-${month}`;
    
    if (!monthMap.has(monthKey)) {
      monthMap.set(monthKey, {
        month: monthNames[month],
        bookings: 0,
        revenue: 0,
        sortOrder: year * 12 + month
      });
    }
    
    const monthData = monthMap.get(monthKey)!;
    monthData.bookings += 1;
    totalBookings += 1;
    
    // Calculate revenue: prefer earnings transaction, otherwise sum service prices
    const bookingIdStr = booking._id.toString();
    let bookingRevenue = 0;
    if (earningsMap.has(bookingIdStr)) {
      bookingRevenue = earningsMap.get(bookingIdStr)!;
      monthData.revenue += bookingRevenue;
      totalRevenue += bookingRevenue;
    } else if (booking.services && Array.isArray(booking.services)) {
      // Sum up service prices
      const totalPrice = booking.services.reduce((sum: number, service: any) => {
        return sum + (service?.price || 0);
      }, 0);
      monthData.revenue += totalPrice;
      totalRevenue += totalPrice;
    }
  });
  
  // Convert to array and sort by date
  const monthlyData = Array.from(monthMap.values())
    .sort((a, b) => a.sortOrder - b.sortOrder)
    .map(({ month, bookings, revenue }) => ({
      month,
      bookings,
      revenue: Math.round(revenue)
    }));
  
  // Build result array with target months in order: Jun, Jul, Aug, Sep, Oct, Nov, Dec, Jan
  const result: Array<{ month: string; bookings: number; revenue: number }> = [];
  const targetMonths = ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'];
  
  // Create a lookup map by month name (since we're already filtering by date range)
  const dataByMonth = new Map<string, { month: string; bookings: number; revenue: number }>();
  monthlyData.forEach(data => {
    dataByMonth.set(data.month, data);
  });
  
  targetMonths.forEach((monthName) => {
    const existingData = dataByMonth.get(monthName);
    if (existingData) {
      result.push(existingData);
    } else {
      result.push({
        month: monthName,
        bookings: 0,
        revenue: 0
      });
    }
  });
  
  // Calculate average per week
  const averageBookingsPerWeek = weeksInPeriod > 0 ? totalBookings / weeksInPeriod : 0;
  const averageRevenuePerWeek = weeksInPeriod > 0 ? totalRevenue / weeksInPeriod : 0;
  
  // Calculate average as percentage (could be growth rate or completion rate)
  // For now, calculating as percentage of average monthly bookings/revenue
  const averageMonthlyBookings = result.length > 0 
    ? result.reduce((sum, month) => sum + month.bookings, 0) / result.length 
    : 0;
  const averageMonthlyRevenue = result.length > 0 
    ? result.reduce((sum, month) => sum + month.revenue, 0) / result.length 
    : 0;
  
  // Calculate percentage: average weekly bookings as % of average monthly bookings
  const averagePerWeekPercentage = averageMonthlyBookings > 0 
    ? Math.round((averageBookingsPerWeek / averageMonthlyBookings) * 100) 
    : 0;
  
  return {
    monthlyData: result,
    averagePerWeek: {
      bookings: Math.round(averageBookingsPerWeek * 100) / 100, // Round to 2 decimal places
      revenue: Math.round(averageRevenuePerWeek),
      percentage: averagePerWeekPercentage
    }
  };
};

export const getDashboardStats = async (req: Request, res: Response) => {
  try {
    const commonStats = await getCommonStats();
    const allTimeBookings = await BookingModel.countDocuments({});
    const monthlyBookingsRevenueData = await getMonthlyBookingsRevenue();

    return res.status(200).json({
      success: true,
      message: 'Dashboard data fetched successfully',
      data: {
        totalVerifiedProfessionals: commonStats.totalVerifiedProfessionals,
        totalVerifiedClients: commonStats.totalVerifiedClients,
        totalDisputedReviews: commonStats.totalDisputedReviews,
        allTimeBookings,
        monthlyBookingsRevenue: monthlyBookingsRevenueData.monthlyData,
        averagePerWeek: monthlyBookingsRevenueData.averagePerWeek,
      },
    });
  } catch (error: any) {
    res
      .status(500)
      .json({ success: false, message: 'Failed to get dashboard data', error: error.message });
  }
};

export const getUserManagementStats = async (req: Request, res: Response) => {
  try {
    const commonStats = await getCommonStats();
    const suspendedUser = await UserModel.countDocuments({ suspended: true });

    return res.status(200).json({
      success: true,
      message: 'User management stats fetched successfully',
      data: {
        totalVerifiedProfessionals: commonStats.totalVerifiedProfessionals,
        totalVerifiedClients: commonStats.totalVerifiedClients,
        totalDisputedReviews: commonStats.totalDisputedReviews,
        suspendedUser,
      },
    });
  } catch (error: any) {
    res.status(500).json({ success: false, message: 'Failed to get user management stats', error: error.message });
  }
};

export const getBookingStats = async (req: Request, res: Response) => {
  try {
    const now = new Date();
    const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const endOfToday = new Date(startOfToday);
    endOfToday.setDate(endOfToday.getDate() + 1);

    const startOfWeek = new Date(startOfToday);
    startOfWeek.setDate(startOfWeek.getDate() - 6);
    const endOfWeek = new Date(startOfToday.getTime() + 24 * 60 * 60 * 1000);

    const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);

    // Get all counts in parallel
    const [monthlyBookings, todayBookings, weeklyBookings] = await Promise.all([
      BookingModel.countDocuments({
        date: { $gte: startOfMonth, $lt: endOfMonth }
      }),
      BookingModel.countDocuments({
        date: { $gte: startOfToday, $lt: endOfToday }
      }),
      BookingModel.countDocuments({
        date: { $gte: startOfWeek, $lt: endOfWeek }
      })
    ]);

    return res.status(200).json({
      success: true,
      data: {
        monthlyBookings,
        todayBookings,
        weeklyBookings
      }
    });
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Error fetching booking analytics',
      error: error.message
    });
  }
};

export const getReviewStats = async (req: Request, res: Response) => {
  try {
    const totalDisputedReviews = await ProfessionalReviewModel.countDocuments({ "dispute.isDisputed": true });

    return res.status(200).json({
      success: true,
      data: {
        totalDisputedReviews
      }
    })
  } catch (error: any) {
    return res.status(500).json({
      success: false,
      message: 'Failed to get reviews stats',
      error: error.message
    });
  }

}

export const getAnnouncementsCount = async (req: Request, res: Response) => {
  try {
      const count = await AdminAnnouncementsModel.countDocuments();
      return res.status(200).json({ success: true, message: 'Announcements count fetched successfully', data: count });
  } catch (error: any) {
      return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
}

export const getTotalMainServicesCount = async (req: Request, res: Response) => {
  try {
      const count = await MainServicesModel.countDocuments();
      return res.status(200).json({ success: true, message: 'Total main services count fetched successfully', data: count });
  } catch (error: any) {
      return res.status(500).json({ success: false, message: 'Server error', error: error.message });
  }
}
