import { Request, Response } from 'express';
import crypto from 'crypto';
import { UserModel as User } from '../models/userModel';
import { PersonaStatus } from '../utils/enums';

interface PersonaEventData {
  id: string;
  attributes: {
    status?: string;
    name?: string;
    payload?: {
      data?: {
        id?: string;
        attributes?: {
          status?: string;
        };
      };
    };
    'created-at'?: string;
  };
}

/**
 * Handle Persona webhook event
 */
export async function handlePersonaWebhook(req: Request, res: Response) {
  try {
    // console.log('=== Persona webhook received ===');
    // console.log('Headers:', JSON.stringify(req.headers, null, 2));
    // console.log('Body:', JSON.stringify(req.body, null, 2));
    // console.log('Raw Body exists:', !!(req as any).rawBody);
    
    const signatureHeader = req.get('Persona-Signature');
    console.log('signatureHeader', signatureHeader);
    if (!signatureHeader) return res.status(400).send('Missing Persona-Signature header');

    const secret = process.env.PERSONA_WEBHOOK_SECRET;
    if (!secret) return res.status(500).send('Webhook secret not configured');

    // --- Verify Signature ---
    const { timestamp, signatures } = parseSignatureHeader(signatureHeader);
    if (!timestamp || signatures.length === 0) return res.status(400).send('Malformed signature');
    const tsNum = Number(timestamp);
    if (!Number.isFinite(tsNum) || Math.abs(Date.now() / 1000 - tsNum) > 300) {
      return res.status(401).send('Stale or invalid timestamp');
    }

    const expected = crypto
      .createHmac('sha256', secret)
      .update(`${timestamp}.${(req as any).rawBody}`)
      .digest('hex');

    const isValid = signatures.some(sig => timingSafeEqual(sig, expected));
    if (!isValid) return res.status(401).send('Invalid signature');

    // --- Extract Inquiry & Status ---
    const event: PersonaEventData | undefined = req.body?.data;
    console.log('📦 Event object:', JSON.stringify(event, null, 2));
    
    const payload = event?.attributes?.payload;
    console.log('📦 Payload object:', JSON.stringify(payload, null, 2));
    
    const inquiry = payload?.data;
    console.log('📦 Inquiry object:', JSON.stringify(inquiry, null, 2));

    if (!inquiry?.id) {
      console.log('⚠️ No inquiry ID found - stopping here');
      return res.status(200).send('ok'); // ignore invalid payload
    }

    const inquiryId = inquiry.id;
    const status = inquiry?.attributes?.status ?? 'unverified';
    console.log('✅ Extracted inquiryId:', inquiryId);
    console.log('✅ Extracted status:', status);

    // --- Update User in MongoDB ---
    console.log('🔍 Searching for user with personaInquiryId:', inquiryId);
    const user = await User.findOne({ personaInquiryId: inquiryId });
    
    if (!user) {
      console.warn(`❌ No user found for inquiryId: ${inquiryId}`);
      // List all users to debug
      const allUsers = await User.find({}, 'email personaInquiryId personaStatus').lean();
      console.log('📃 All users in DB:', JSON.stringify(allUsers, null, 2));
      return res.status(200).send('ok');
    }

    console.log('✅ User found:', user._id, 'Email:', user.email, 'Role:', user.role);
    console.log('📊 Current user data BEFORE update:', {
      personaInquiryId: user.personaInquiryId,
      personaStatus: user.personaStatus,
      kycVerified: user.kycVerified,
      kycVerifiedAt: user.kycVerifiedAt
    });

    const normalizedStatus = normalizePersonaStatus(status);
    console.log('🔄 Setting normalized status:', normalizedStatus);
    
    user.set('personaInquiryId', inquiryId);
    user.set('personaStatus', normalizedStatus);
    applyKycFlags(user, normalizedStatus);
    
    console.log('📊 User data AFTER setting (before save):', {
      personaInquiryId: user.personaInquiryId,
      personaStatus: user.personaStatus,
      kycVerified: user.kycVerified,
      kycVerifiedAt: user.kycVerifiedAt,
      isModified: user.isModified()
    });
    
    const savedUser = await user.save();
    console.log('💾 SAVED! User data after save:', {
      _id: savedUser._id,
      personaInquiryId: savedUser.personaInquiryId,
      personaStatus: savedUser.personaStatus,
      kycVerified: savedUser.kycVerified,
      kycVerifiedAt: savedUser.kycVerifiedAt
    });

    return res.status(200).send('ok');
  } catch (error) {
    console.error('Persona webhook error:', error);
    return res.status(500).send('Internal server error');
  }
}

// --- Helper functions ---
function normalizePersonaStatus(status?: string): PersonaStatus {
  if (!status) return PersonaStatus.UNVERIFIED;
  const normalized = status.toLowerCase();
  const match = (Object.values(PersonaStatus) as string[]).find(
    candidate => candidate === normalized
  );
  if (!match) {
    console.warn('Received unknown Persona status:', status);
    return PersonaStatus.UNVERIFIED;
  }
  return match as PersonaStatus;
}

function applyKycFlags(user: any, status: PersonaStatus) {
  const successStatuses = new Set<PersonaStatus>([
    PersonaStatus.APPROVED
  ]);
  if (successStatuses.has(status)) {
    console.log('Status indicates successful verification - enabling KYC');
    user.set('kycVerified', true);
    if (!user.get('kycVerifiedAt')) {
      user.set('kycVerifiedAt', new Date());
    }
    return;
  }

  console.log('Status is non-approved - ensuring KYC is disabled');
  if (user.get('kycVerified')) {
    user.set('kycVerified', false);
  }
  if (user.get('kycVerifiedAt')) {
    user.set('kycVerifiedAt', undefined);
  }
}

function parseSignatureHeader(header: string) {
  const pairs = header.split(',').map(s => s.trim());
  const signatures: string[] = [];
  let timestamp: string | null = null;
  for (const kv of pairs) {
    const [k, v] = kv.split('=');
    if (k === 't') timestamp = v;
    if (k === 'v1' && v) signatures.push(v);
  }
  return { timestamp, signatures };
}

function timingSafeEqual(a: string, b: string) {
  const bufA = Buffer.from(a, 'hex');
  const bufB = Buffer.from(b, 'hex');
  return bufA.length === bufB.length && crypto.timingSafeEqual(bufA, bufB);
}

  export const storeInquiry = async (req: Request, res: Response) => {
  try {
    const { userId, inquiryId } = req.body;
    
    if (!userId || !inquiryId) {
      return res.status(400).json({
        success: false,
        error: 'Missing userId or inquiryId'
      });
    }
    const user = await User.findOneAndUpdate(
      { _id: userId },
      { 
        personaInquiryId: inquiryId,
        personaStatus: 'pending'
      },
      { new: true }
    );

    if (!user) {
      return res.status(404).json({
        success: false,
        error: 'User not found'
      });
    }

    console.log(`Stored inquiryId ${inquiryId} for user ${userId}`);
    res.json({ 
      success: true,
      message: 'Inquiry stored successfully',
    });
  } catch (error: any) {
    console.error('Error storing inquiry:', error);
    res.status(500).json({
      success: false,
      error: error.message || 'Internal server error'
    });
  }
};
