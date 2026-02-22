// src/utils/email.ts
import sgMail from '@sendgrid/mail';
import dotenv from 'dotenv';

// Ensure env vars are loaded for this module regardless of import order
dotenv.config();

const SENDGRID_API_KEY = process.env.SENDGRID_API_KEY as string | undefined;
const DEFAULT_FROM = process.env.SENDGRID_FROM as string | undefined;

if (!SENDGRID_API_KEY) {
  // Fail fast with a clear message if API key is missing
  throw new Error('Missing environment variable: SENDGRID_API_KEY');
}

sgMail.setApiKey(SENDGRID_API_KEY);

export interface SendEmailOptions {
  to: string;
  subject: string;
  html: string;
  from?: string; // optional, defaults to env var
}
export async function sendEmail({
  to,
  subject,
  html,
  from = process.env.SENDGRID_FROM as string,
}: SendEmailOptions): Promise<void> {
  if (!from && !DEFAULT_FROM) {
    throw new Error('Missing environment variable: SENDGRID_FROM');
  }
  const msg = {
    to,
    from,
    subject,
    html,
  };

  try {
    await sgMail.send(msg);
    console.log(`✅ Email sent to ${to}`);
  } catch (error: any) {
    console.error(`❌ Failed to send email to ${to}`, error.response?.body || error.message);
    throw new Error('Email sending failed');
  }
}
