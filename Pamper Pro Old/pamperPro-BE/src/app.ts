import express, { Express, Request, Response, NextFunction } from 'express';
import http from 'http';
import path from 'path';
import cors from 'cors';
import authRoutes from './routes/authRoutes';
import { handlePersonaWebhook } from './controllers/personaController';
import personaRoutes from './routes/personaRoutes';
import adminRoutes from './routes/adminRoutes';
// Create Express app
const app: Express = express();
const server = http.createServer(app);

// Middleware
app.use(cors({origin:['http://localhost:5173','http://localhost:4173'],
  credentials: true,
}))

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

// Regular JSON parsing for other routes
app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ extended: true, limit: '50mb' }));

app.use('/api/auth', authRoutes);
app.use('/api/persona', personaRoutes);
app.use('/api/admin', adminRoutes);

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