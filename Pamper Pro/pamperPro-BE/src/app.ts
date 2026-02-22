import express, { Express, Request, Response, NextFunction } from 'express';
import http from 'http';
import path from 'path';
import cors from 'cors';
import authRoutes from './routes/authRoutes';
import { handlePersonaWebhook } from './controllers/personaController';
import { handleStripeWebhook } from './controllers/admin/stripeController';
import { handleBookingStripeWebhook } from './controllers/client/payment';
import personaRoutes from './routes/personaRoutes';
import adminRoutes from './routes/adminRoutes';
import clientRoutes from './routes/clientRoutes';
import professionalRoutes from './routes/professionalRoutes';
import publicRoutes from './routes/publicRoutes';
import paymentRoutes from './routes/paymentRoutes';
// Create Express app
const app: Express = express();
const server = http.createServer(app);

// Middleware
const corsOptions = {
  origin: [
    'http://localhost:5173',
    'http://localhost:4173',
    'https://pamper-pro-fe.vercel.app',
  ],
  credentials: true,
}

app.use(cors(corsOptions))
app.options('*', cors(corsOptions))

// Capture raw body for Persona webhook signature verification
app.post('/api/webhooks/persona', 
  express.raw({ type: 'application/json' }), 
  (req: Request, res: Response, next: NextFunction) => {
    // Store raw body and parse JSON manually
    (req as any).rawBody = req.body.toString('utf8');
    req.body = JSON.parse((req as any).rawBody);
    next();
  },
  handlePersonaWebhook
);

// Stripe webhook - needs raw body for signature verification
app.post('/api/webhooks/stripe',
  express.raw({ type: 'application/json' }),
  handleStripeWebhook
);

app.post('/api/webhooks/stripe/bookings',
  express.raw({ type: 'application/json' }),
  handleBookingStripeWebhook
);
// Regular JSON parsing for other routes
app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ extended: true, limit: '50mb' }));

app.use('/api/auth', authRoutes);
app.use('/api/persona', personaRoutes);
app.use('/api/admin', adminRoutes);
app.use('/api/client', clientRoutes);
app.use('/api/professional', professionalRoutes);
app.use('/api/public', publicRoutes);
app.use('/api/payment', paymentRoutes);
app.get('/', (req: Request, res: Response) => {
  res.json({ message: 'Welcome to PamperPro API' });
});


interface ErrorWithCode extends Error {
  code?: string;
  status?: number;
}

app.use((err: ErrorWithCode, _req: Request, res: Response, _next: NextFunction) => {
  console.error(err.stack);

  if (err.code === 'LIMIT_FILE_SIZE') {
    return res.status(400).json({
      success: false,
      message: 'File size exceeded. Maximum allowed size is 10 MB.',
    });
  }
  _next(err?.message);
});

export default server;