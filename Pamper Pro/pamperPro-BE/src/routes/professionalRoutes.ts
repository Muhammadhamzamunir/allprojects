import { Router } from 'express';
import { authenticateToken } from '../middlewares/auth';
import { requireRole } from '../middlewares/permissions';
import { createOrUpdateProfile, getProfessionDetails } from '../controllers/professional/profile';
import { userRole } from '../utils/enums';
import {upload} from '../middlewares/upload';
import { checkProfessionalMaintenanceMode } from '../middlewares/maintenanceMode';
import { createCategory, getCurrentUserCategories, createService, getCurrentUserServices, getServiceStats, updateServiceStatus, getCurrentUserSubServices, getServiceById, updateService } from '../controllers/professional/service';
import { acceptBooking, getTodaysBookings, cancelBooking, completeBooking, getBookingsStat, getUpcomingBookings, getAcceptedBookings } from '../controllers/professional/booking';
import { getAnnouncementsForProfessional } from '../controllers/professional/announcment';

const router = Router();
router.use(authenticateToken);
router.use(requireRole([userRole.PROFESSIONAL]));
router.use(checkProfessionalMaintenanceMode);

// Profile
router.patch('/profile', upload.any(), createOrUpdateProfile);
router.get('/details', getProfessionDetails);

// Categories and Services
router.post('/categories', createCategory);
router.get('/categories', getCurrentUserCategories);
router.post('/services', upload.any(), createService);
router.get('/services', getCurrentUserServices); 
router.get('/services/:serviceId', getServiceById);
router.patch('/services/:serviceId', upload.any(), updateService);
router.get('/services-stats', getServiceStats);
router.patch('/services/:serviceId/status', updateServiceStatus);
router.get('/sub-services', getCurrentUserSubServices);

// Bookings
router.get('/bookings/stats', getBookingsStat);
router.get('/bookings/upcoming', getUpcomingBookings);
router.get('/bookings/accepted', getAcceptedBookings);
router.get('/bookings/todays', getTodaysBookings);
router.patch('/bookings/:bookingId/accept', acceptBooking);
router.patch('/bookings/:bookingId/cancel', cancelBooking);
router.patch('/bookings/:bookingId/complete', completeBooking); 
export default router;

// Announcements
router.get('/announcements', getAnnouncementsForProfessional);