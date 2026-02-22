export enum userRole {
  ADMIN = 'admin',
  CLIENT = 'client',
  PROFESSIONAL = 'professional',
  STAFF = 'staff'
}
export enum OtpType {
  SIGNUP = 'signup',
  FORGOT_PASSWORD = 'forgot_password',
}

export enum PersonaStatus {
  CREATED = 'created',
  STARTED = 'started',
  SUBMITTED = 'submitted',
  RESUBMITTED = 'resubmitted',
  APPROVED = 'approved',
  COMPLETED = 'completed',
  FAILED = 'failed',
  DECLINED = 'declined',
  EXPIRED = 'expired',
  CANCELLED = 'cancelled',
  NEEDS_REVIEW = 'needs_review',
  PROCESSING = 'processing',
  PENDING = 'pending',
  UNVERIFIED = 'unverified'
}
export enum bookingStatus {
  PENDING = 'pending',
  CONFIRMED = 'confirmed',
  CANCELLED = 'cancelled',
  COMPLETED = 'completed',  
  MISSED = 'missed',
  NO_SHOW = 'no_show',
  CANCELLED_BY_CLIENT = 'cancelled_by_client',
  CANCELLED_BY_PROFESSIONAL = 'cancelled_by_professional',
  CANCELLED_BY_SYSTEM = 'cancelled_by_system',
  CANCELLED_BY_ADMIN = 'cancelled_by_admin',
  COMPLETED_BY_PROFESSIONAL = 'completed_by_professional'
}
export enum paymentStatus {
  PENDING = 'pending',
  PROCESSING = 'processing',
  PAYMENT_SUCCESSFUL = 'successful',
  PAYMENT_AMOUNT_CAPTURABLE_UPDATED = 'amount_capturable_updated',
  PAYMENT_FAILED = 'failed',
  PAYMENT_REQUIRES_ACTION = 'requires_action',
  REFUNDED = 'refunded',
  AUTO_REFUNDED = 'auto_refunded',
}
export enum earningsTransactionStatus {
  PENDING = 'pending',
  AVAILABLEFORWITHDRAWAL = 'availableforwithdrawal',
  TRANSFERRED = 'transferred',           
  REFUNDED = 'refunded',
  FAILED = 'failed',
  CANCELLED = 'cancelled',
  PROCESSING = 'processing',
  ON_HOLD = 'on_hold'      
}

// Professional Subscription Plans
export enum ProfessionalPlanType {
  FREE_TRIAL = 'free_trial',
  STANDARD = 'standard',
  PREMIUM = 'premium'
}

// Client Subscription Plans
export enum ClientPlanType {
  FREE_BASIC = 'free_basic',
  PREMIUM = 'premium'
}

export enum SubscriptionStatus {
  ACTIVE = 'active',
  CANCELLED = 'cancelled',
  EXPIRED = 'expired',
  PAST_DUE = 'past_due',
  TRIALING = 'trialing',
  INCOMPLETE = 'incomplete'
}
