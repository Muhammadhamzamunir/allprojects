import { Router } from 'express';
import { authenticateToken } from '../middlewares/auth';
import { requireRole, requirePermission } from '../middlewares/permissions';
import { userRole } from '../utils/enums';
import { getAllVerifiedProfessionals, getProfessionalById, deleteProfessional, getprofessionalDisputedReviews, getProfessionalDisputedReviewsById, resolveProfessionalDisputedReview, getSuspendedProfessionals } from '../controllers/admin/professionalData';
import { getAllClients, getClientById, deleteClient } from '../controllers/admin/ClientsData';
import { setMaintenanceMode, getMaintenanceMode } from '../controllers/admin/maintenanceMode';
import { setDefaultTimeZone, setCancellationTimeBeforeBooking, getPlatformConfiguration, setRescheduleTimeBeforeBooking, setContactInfo, setPlatformFee } from '../controllers/admin/platformConfiguration';
import { createAdmin, createStaff, getAdminById, deleteAdmin, getStaffById, deleteStaff, updateStaff, getAllAdmin, getAllStaff, updateAdmin } from '../controllers/admin/userRole&Permissions';
import { 
  initializeSubscriptionPlans, 
  getSubscriptionPlans, 
  updateSubscriptionPlan, 
  togglePlanStatus,
  getStripeDashboardLink 
} from '../controllers/admin/stripeController';
import { createStripeConnectAccount, getAdminPaymentConfig, removeAdminBankAccount } from '../controllers/admin/adminbankingDetails';
import {getDashboardStats, getUserManagementStats, getBookingStats, getReviewStats, getAnnouncementsCount, getTotalMainServicesCount} from '../controllers/admin/stats';
import { getBookingsSummary, getBookingsDataClientById, getBookingsDataProfessionalById } from '../controllers/admin/bookingsData';
import { userAnalytics, bookingAnalytics, professionalSubscriptionAnalytics } from '../controllers/admin/analytics';
import { createAnnouncement, getAnnouncements, updateAnnouncement } from '../controllers/admin/announcement';
import { createMainService, getMainServiceById, updateMainService } from '../controllers/admin/mainServices';
import { createBlog, updateBlog, deleteBlog, getBlogById, getAllBlogs, saveImageTemporarily, getTotalBlogsCount } from '../controllers/blogController';
import { upload } from '../middlewares/upload';
const router = Router();
router.use(authenticateToken);
router.use(requireRole([userRole.ADMIN, userRole.STAFF]));

// Dashboard Data
router.get('/dashboard-stats', requirePermission('home'), getDashboardStats);
router.get('/user-management-stats', requirePermission('users'), getUserManagementStats);
router.get('/bookings-oversight-stats', requirePermission('booking'), getBookingStats);
// Reviews
router.get('/reviews-stats', requirePermission('review'), getReviewStats )
router.get('/professionals/:id/disputed-reviews', requirePermission('users'), getProfessionalDisputedReviewsById);
router.get('/professionals/disputed-reviews', requirePermission('users'), getprofessionalDisputedReviews);
router.put('/reviews/:id/dispute/resolve', requirePermission('review'), resolveProfessionalDisputedReview)

// Professional Data
//suspend professional apis missing
router.get('/professionals/suspended', requirePermission('users'), getSuspendedProfessionals)
router.get('/professionals', requirePermission('users'), getAllVerifiedProfessionals);
router.get('/professionals/:id', requirePermission('users'), getProfessionalById);
router.delete('/professionals/:id', requirePermission('users'), deleteProfessional);

// Client Data
router.get('/clients', requirePermission('users'), getAllClients);
router.get('/clients/:id', requirePermission('users'), getClientById);
router.delete('/clients/:id', requirePermission('users'), deleteClient);

// Maintenance Mode
router.post('/maintenance-mode', requirePermission('settings'), setMaintenanceMode);
router.get('/maintenance-mode', requirePermission('settings'), getMaintenanceMode);

// Platform Configuration
router.post('/default-time-zone', requirePermission('settings'), setDefaultTimeZone);
// router.post('/default-booking-hours', requirePermission('settings'), setDefaultBookingHours);
router.post('/cancellation-time-before-booking', requirePermission('settings'), setCancellationTimeBeforeBooking);
router.get('/platform-configuration', requirePermission('settings'), getPlatformConfiguration);
router.post('/reschedule-policy', requirePermission('settings'), setRescheduleTimeBeforeBooking);
router.post('/contact-info', requirePermission('settings'), setContactInfo);
router.post('/platform-fee', requirePermission('settings'), setPlatformFee);

// User Role & Permissions
router.post('/admin', requirePermission('settings'), createAdmin);
router.get('/admin/:id', requirePermission('settings'), getAdminById);
router.delete('/admin/:id', requirePermission('settings'), deleteAdmin);
router.put('/admin/:id', requirePermission('settings'), updateAdmin);
router.post('/staff', requirePermission('settings'), createStaff);
router.get('/staff/:id', requirePermission('settings'), getStaffById);
router.delete('/staff/:id', requirePermission('settings'), deleteStaff);
router.put('/staff/:id', requirePermission('settings'), updateStaff);
router.get('/admin', requirePermission('settings'), getAllAdmin);
router.get('/staff', requirePermission('settings'), getAllStaff);

// Stripe Subscription Plans
router.post('/stripe/initialize-plans', requirePermission('settings'), initializeSubscriptionPlans);
router.get('/stripe/plans', requirePermission('settings'), getSubscriptionPlans);
router.put('/stripe/plans/:id', requirePermission('settings'), updateSubscriptionPlan);
router.patch('/stripe/plans/:id/toggle', requirePermission('settings'), togglePlanStatus);
router.get('/stripe/dashboard', requirePermission('settings'), getStripeDashboardLink);

// Admin Payment Configuration (Stripe Connect)
router.post('/stripe/connect-account', requirePermission('settings'), createStripeConnectAccount);
router.get('/stripe/payment-config', requirePermission('settings'), getAdminPaymentConfig);
router.delete('/stripe/remove-bank-account', requirePermission('settings'), removeAdminBankAccount);

// Bookings Data
router.get('/client-bookings/:id', requirePermission('booking'), getBookingsDataClientById);
router.get('/bookings-summary', requirePermission('booking'), getBookingsSummary);
router.get('/professional-client-bookings', requirePermission('booking'), getBookingsDataProfessionalById);
export default router;

// Analytics
router.get('/user-analytics', requirePermission('analytics'), userAnalytics);
router.get('/booking-analytics', requirePermission('analytics'), bookingAnalytics);
router.get('/professional-subscription-analytics', requirePermission('analytics'), professionalSubscriptionAnalytics);

// Announcements
router.post('/announcements', requirePermission('contentManagement'), createAnnouncement);
router.get('/announcements', requirePermission('contentManagement'), getAnnouncements);
router.put('/announcements/:announcementId', requirePermission('contentManagement'), updateAnnouncement);
router.get('/announcements/count', requirePermission('contentManagement'), getAnnouncementsCount);

// Main Services
router.post('/main-services', upload.single('featureIcon'), requirePermission('contentManagement'), createMainService);
router.get('/main-services/count', requirePermission('contentManagement'), getTotalMainServicesCount);
router.put('/main-services/:id', upload.single('featureIcon'), requirePermission('contentManagement'), updateMainService);
router.get('/main-services/:id', requirePermission('contentManagement'), getMainServiceById);

// Blogs
router.get('/blogs/count', requirePermission('contentManagement'), getTotalBlogsCount);
router.post('/blogs', upload.single('featureImage'), requirePermission('contentManagement'), createBlog);
router.get('/blogs', requirePermission('contentManagement'), getAllBlogs);
router.get('/blogs/:id', requirePermission('contentManagement'), getBlogById);
router.put('/blogs/:id', upload.single('featureImage'), requirePermission('contentManagement'), updateBlog);
router.delete('/blogs/:id', requirePermission('contentManagement'), deleteBlog);


//image upload
router.post('/upload-image', upload.single('image'), requirePermission('contentManagement'), saveImageTemporarily);
