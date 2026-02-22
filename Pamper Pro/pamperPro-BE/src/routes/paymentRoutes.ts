import { Router } from 'express';
import { authenticateToken } from '../middlewares/auth';
import { requireRole } from '../middlewares/permissions';
import { userRole } from '../utils/enums';
import { checkClientMaintenanceMode } from '../middlewares/maintenanceMode';
import { checkProfessionalMaintenanceMode } from '../middlewares/maintenanceMode';
import { createCheckoutSession } from '../controllers/client/payment';


const router = Router();
router.use(authenticateToken);
router.use(requireRole([userRole.CLIENT]));
router.use(checkProfessionalMaintenanceMode);

router.post('/create-checkout-session', createCheckoutSession);

export default router;