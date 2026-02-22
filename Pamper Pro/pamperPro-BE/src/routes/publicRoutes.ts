import { Router } from 'express';
import { getMainServices } from '../controllers/publicController';

const router = Router();
router.get('/main-services', getMainServices);

export default router;