import { Router } from 'express';
import { storeInquiry } from '../controllers/personaController';

const router = Router();
router.post('/inquiries', storeInquiry);
export default router;