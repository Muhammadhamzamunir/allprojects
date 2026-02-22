import { Router } from 'express';
import { authenticateToken } from '../middlewares/auth';
import { requireRole, requirePermission } from '../middlewares/permissions';
import {checkClientMaintenanceMode, checkProfessionalMaintenanceMode} from '../middlewares/maintenanceMode';
import { userRole } from '../utils/enums';
import { getAllVerifiedProfessionals, getProfessionalById, deleteProfessional } from '../controllers/admin/professionalData';
import { getAllClients, getClientById, deleteClient } from '../controllers/admin/ClientsData';
import { enableMaintenanceMode, disableMaintenanceMode, getMaintenanceMode } from '../controllers/admin/maintenanceMode';
import { setDefaultTimeZone, setDefaultBookingHours, setCancellationTimeBeforeBooking, getDefaultTimeZone } from '../controllers/admin/defaultTimeZone';
import { createAdmin, createStaff, getAdminById, deleteAdmin, getStaffById, deleteStaff, updateStaff } from '../controllers/admin/userRole&Permissions';


const router = Router();
router.use(authenticateToken);
router.use(requireRole([userRole.ADMIN, userRole.STAFF]));

// Professional Data
router.get('/professionals', checkProfessionalMaintenanceMode, requirePermission('users'), getAllVerifiedProfessionals);
router.get('/professionals/:id', requirePermission('users'), getProfessionalById);
router.delete('/professionals/:id', requirePermission('users'), deleteProfessional);

// Client Data
router.get('/clients', checkClientMaintenanceMode, requirePermission('users'), getAllClients);
router.get('/clients/:id', requirePermission('users'), getClientById);
router.delete('/clients/:id', requirePermission('users'), deleteClient);

// Maintenance Mode
router.post('/maintenance-mode/enable', requirePermission('settings'), enableMaintenanceMode);
router.post('/maintenance-mode/disable', requirePermission('settings'), disableMaintenanceMode);
router.get('/maintenance-mode', requirePermission('settings'), getMaintenanceMode);

// Default Time Zone
router.post('/default-time-zone', requirePermission('settings'), setDefaultTimeZone);
router.post('/default-booking-hours', requirePermission('settings'), setDefaultBookingHours);
router.post('/cancellation-time-before-booking', requirePermission('settings'), setCancellationTimeBeforeBooking);
router.get('/default-time-zone', requirePermission('settings'), getDefaultTimeZone);

// User Role & Permissions
router.post('/admin', requirePermission('settings'), createAdmin);
router.get('/admin/:id', requirePermission('settings'), getAdminById);
router.delete('/admin/:id', requirePermission('settings'), deleteAdmin);
router.post('/staff', requirePermission('settings'), createStaff);
router.get('/staff/:id', requirePermission('settings'), getStaffById);
router.delete('/staff/:id', requirePermission('settings'), deleteStaff);
router.put('/staff/:id', requirePermission('settings'), updateStaff);

export default router;

