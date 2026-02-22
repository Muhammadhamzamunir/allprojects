import Stripe from 'stripe';

if (!process.env.STRIPE_SECRET_KEY) {
  throw new Error('STRIPE_SECRET_KEY is not defined in environment variables');
}

export const stripe = new Stripe(process.env.STRIPE_SECRET_KEY, {
  apiVersion: '2025-11-17.clover',
});

// Subscription plan prices in Naira (kobo - smallest unit)
export const SUBSCRIPTION_PRICES = {
  professional: {
    free_trial: {
      price: 0,
      trialDays: 7,
      bookingCutPercentage: 20,
      bookingLimit: 10,
      servicesLimit: 5
    },
    standard: {
      price: 1635000, // ₦16,350 in kobo
      trialDays: 0,
      bookingCutPercentage: 0,
      bookingLimit: null, // unlimited
      servicesLimit: null // unlimited
    },
    premium: {
      price: 2385000, // ₦23,850 in kobo
      trialDays: 0,
      bookingCutPercentage: 0,
      bookingLimit: null,
      servicesLimit: null
    }
  },
  client: {
    free_basic: {
      price: 0,
      bookingLimit: 10
    },
    premium: {
      price: 1050000, // ₦10,500 in kobo
      bookingLimit: null // unlimited
    }
  }
};

