import { Request, Response } from 'express';
import { stripe, SUBSCRIPTION_PRICES } from '../../config/stripe';
import { SubscriptionPlanModel } from '../../models/subscription';
import { ProfessionalPlanType, ClientPlanType } from '../../utils/enums';

// Initialize/Sync subscription plans with Stripe
export const initializeSubscriptionPlans = async (req: Request, res: Response) => {
  try {
    const plans = [];
    const adminUserId = (req as any).user?.userId;
    if (!adminUserId) {
      return res.status(401).json({
        success: false,
        message: 'Unauthorized'
      });
    }
    // Professional Plans
    const professionalPlans = [
      {
        name: 'Free Trial / Starter Plan',
        planType: ProfessionalPlanType.FREE_TRIAL,
        userType: 'professional' as const,
        priceAmount: SUBSCRIPTION_PRICES.professional.free_trial.price,
        currency: 'ngn',
        interval: 'month' as const,
        features: [
          'Create a basic profile',
          'List up to 5 services',
          'Limited to 10 bookings per month',
          'Access to basic dashboard features',
          '20% cut per booking',
          'Pay only when you earn',
          'Core platform features',
          'Standard support'
        ],
        bookingLimit: SUBSCRIPTION_PRICES.professional.free_trial.bookingLimit,
        servicesLimit: SUBSCRIPTION_PRICES.professional.free_trial.servicesLimit,
        bookingCutPercentage: SUBSCRIPTION_PRICES.professional.free_trial.bookingCutPercentage,
        trialDays: SUBSCRIPTION_PRICES.professional.free_trial.trialDays,
        isActive: true
      },
      {
        name: 'Standard Plan',
        planType: ProfessionalPlanType.STANDARD,
        userType: 'professional' as const,
        priceAmount: SUBSCRIPTION_PRICES.professional.standard.price,
        currency: 'ngn',
        interval: 'month' as const,
        features: [
          'Unlimited services listing',
          'Unlimited bookings',
          'Free studio photo session offered by PamperPro',
          'Access to analytics and customer management tools',
          'Highlighted profile/status in search results',
          'Priority support'
        ],
        bookingLimit: null,
        servicesLimit: null,
        bookingCutPercentage: 0,
        trialDays: 0,
        isActive: true
      },
      {
        name: 'Premium Plan',
        planType: ProfessionalPlanType.PREMIUM,
        userType: 'professional' as const,
        priceAmount: SUBSCRIPTION_PRICES.professional.premium.price,
        currency: 'ngn',
        interval: 'month' as const,
        features: [
          'All Standard features',
          'Feature in premium listings',
          'Free studio photo and video session offered by PamperPro',
          'Promotion through featured banners',
          'Advanced analytics',
          'Ability to create promotional offers and discounts'
        ],
        bookingLimit: null,
        servicesLimit: null,
        bookingCutPercentage: 0,
        trialDays: 0,
        isActive: true
      }
    ];

    // Client Plans
    const clientPlans = [
      {
        name: 'Free Basic Access',
        planType: ClientPlanType.FREE_BASIC,
        userType: 'client' as const,
        priceAmount: SUBSCRIPTION_PRICES.client.free_basic.price,
        currency: 'ngn',
        interval: 'month' as const,
        features: [
          'Browse all services and professionals',
          'Create and manage profile',
          'View booking history',
          'Save favourites',
          'Can book 10 bookings per month'
        ],
        bookingLimit: SUBSCRIPTION_PRICES.client.free_basic.bookingLimit,
        servicesLimit: null,
        bookingCutPercentage: 0,
        trialDays: 0,
        isActive: true
      },
      {
        name: 'Premium Membership',
        planType: ClientPlanType.PREMIUM,
        userType: 'client' as const,
        priceAmount: SUBSCRIPTION_PRICES.client.premium.price,
        currency: 'ngn',
        interval: 'month' as const,
        features: [
          'All Basic Features',
          'Early access to new services and promotions',
          'Priority customer support',
          'Ability to receive exclusive discounts',
          'Option to subscribe for unlimited bookings'
        ],
        bookingLimit: null,
        servicesLimit: null,
        bookingCutPercentage: 0,
        trialDays: 0,
        isActive: true
      }
    ];

    // Create Stripe products and prices for paid plans
    for (const plan of [...professionalPlans, ...clientPlans]) {
      let stripeProductId: string | undefined;
      let stripePriceId: string | undefined;

      // Check if plan already exists in database
      const existingPlan = await SubscriptionPlanModel.findOne({
        userType: plan.userType,
        planType: plan.planType
      });

      // Only create Stripe product/price for paid plans
      if (plan.priceAmount > 0) {
        // If plan exists and has Stripe product ID, use it; otherwise create new
        if (existingPlan?.stripeProductId) {
          stripeProductId = existingPlan.stripeProductId;
          
          // Update existing Stripe product with latest name and features
          try {
            await stripe.products.update(stripeProductId, {
              name: `${plan.name} (${plan.userType})`,
              description: plan.features.join(', '),
              metadata: {
                planType: plan.planType,
                userType: plan.userType
              }
            });
          } catch (error: any) {
            console.error(`Error updating Stripe product ${stripeProductId}:`, error.message);
            // Continue even if update fails
          }

          // Check if we need to create a new price (if price changed)
          if (existingPlan.stripePriceId && existingPlan.priceAmount === plan.priceAmount) {
            // Price hasn't changed, use existing price
            stripePriceId = existingPlan.stripePriceId;
          } else {
            // Price changed or doesn't exist, create new price
            const price = await stripe.prices.create({
              product: stripeProductId,
              unit_amount: plan.priceAmount,
              currency: plan.currency,
              recurring: {
                interval: plan.interval
              },
              metadata: {
                planType: plan.planType,
                userType: plan.userType
              }
            });
            stripePriceId = price.id;

            // Archive old price if it exists
            if (existingPlan.stripePriceId) {
              try {
                await stripe.prices.update(existingPlan.stripePriceId, { active: false });
              } catch (error: any) {
                console.error(`Error archiving old price ${existingPlan.stripePriceId}:`, error.message);
              }
            }
          }
        } else {
          // Create new Stripe product
          const product = await stripe.products.create({
            name: `${plan.name} (${plan.userType})`,
            description: plan.features.join(', '),
            metadata: {
              planType: plan.planType,
              userType: plan.userType
            }
          });
          stripeProductId = product.id;

          // Create Stripe price
          const price = await stripe.prices.create({
            product: product.id,
            unit_amount: plan.priceAmount,
            currency: plan.currency,
            recurring: {
              interval: plan.interval
            },
            metadata: {
              planType: plan.planType,
              userType: plan.userType
            }
          });
          stripePriceId = price.id;
        }
      }

      // Upsert plan in database
      const savedPlan = await SubscriptionPlanModel.findOneAndUpdate(
        { userType: plan.userType, planType: plan.planType },
        {
          ...plan,
          stripeProductId,
          stripePriceId
        },
        { upsert: true, new: true, createdBy: adminUserId }
      );
      plans.push(savedPlan);
    }

    res.status(200).json({
      success: true,
      message: 'Subscription plans initialized successfully',
      data: plans
    });
  } catch (error: any) {
    console.error('Error initializing subscription plans:', error);
    res.status(500).json({
      success: false,
      message: 'Failed to initialize subscription plans',
      error: error.message
    });
  }
};

// Get all subscription plans
export const getSubscriptionPlans = async (req: Request, res: Response) => {
  try {
    const { userType } = req.query;
    
    const filter: any = { isActive: true };
    if (userType) {
      filter.userType = userType;
    }

    const plans = await SubscriptionPlanModel.find(filter).sort({ priceAmount: 1 });

    res.status(200).json({
      success: true,
      data: plans
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: 'Failed to fetch subscription plans',
      error: error.message
    });
  }
};

// Update subscription plan
export const updateSubscriptionPlan = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;
    const updates = req.body;

    // Validate planType if provided (must match enum values)
    if (updates.planType) {
      const validProfessionalTypes = Object.values(ProfessionalPlanType);
      const validClientTypes = Object.values(ClientPlanType);
      const allValidTypes = [...validProfessionalTypes, ...validClientTypes];
      
      if (!allValidTypes.includes(updates.planType)) {
        return res.status(400).json({
          success: false,
          message: `Invalid planType. Must be one of: ${allValidTypes.join(', ')}`
        });
      }
    }

    // Don't allow changing planType or userType (these are identifiers)
    delete updates.planType;
    delete updates.userType;

    const plan = await SubscriptionPlanModel.findById(id);
    if (!plan) {
      return res.status(404).json({
        success: false,
        message: 'Subscription plan not found'
      });
    }

    // Sync name and features to Stripe product if they exist
    if (plan.stripeProductId && (updates.name || updates.features)) {
      try {
        const productUpdate: any = {};
        if (updates.name) {
          productUpdate.name = `${updates.name} (${plan.userType})`;
        }
        if (updates.features) {
          productUpdate.description = Array.isArray(updates.features) 
            ? updates.features.join(', ')
            : updates.features;
        }
        
        if (Object.keys(productUpdate).length > 0) {
          await stripe.products.update(plan.stripeProductId, productUpdate);
        }
      } catch (error: any) {
        console.error('Error updating Stripe product:', error);
        return res.status(500).json({
          success: false,
          message: 'Failed to update Stripe product',
          error: error.message
        });
      }
    }

    // If price changed and plan has Stripe product, create new Stripe price
    if (updates.priceAmount && updates.priceAmount !== plan.priceAmount && plan.stripeProductId) {
      const newPrice = await stripe.prices.create({
        product: plan.stripeProductId,
        unit_amount: updates.priceAmount,
        currency: plan.currency || updates.currency || 'ngn',
        recurring: {
          interval: plan.interval || updates.interval || 'month'
        },
        metadata: {
          planType: plan.planType,
          userType: plan.userType
        }
      });
      updates.stripePriceId = newPrice.id;

      // Archive old price
      if (plan.stripePriceId) {
        try {
          await stripe.prices.update(plan.stripePriceId, { active: false });
        } catch (error: any) {
          console.error('Error archiving old price:', error);
          // Continue even if archiving fails
        }
      }
    }

    const updatedPlan = await SubscriptionPlanModel.findByIdAndUpdate(
      id,
      updates,
      { new: true, runValidators: true }
    );

    res.status(200).json({
      success: true,
      message: 'Subscription plan updated successfully',
      data: updatedPlan
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: 'Failed to update subscription plan',
      error: error.message
    });
  }
};

// Toggle plan active status
export const togglePlanStatus = async (req: Request, res: Response) => {
  try {
    const { id } = req.params;

    const plan = await SubscriptionPlanModel.findById(id);
    if (!plan) {
      return res.status(404).json({
        success: false,
        message: 'Subscription plan not found'
      });
    }

    plan.isActive = !plan.isActive;
    await plan.save();

    // Update Stripe product status if exists
    if (plan.stripeProductId) {
      await stripe.products.update(plan.stripeProductId, {
        active: plan.isActive
      });
    }

    res.status(200).json({
      success: true,
      message: `Plan ${plan.isActive ? 'activated' : 'deactivated'} successfully`,
      data: plan
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: 'Failed to toggle plan status',
      error: error.message
    });
  }
};

// Stripe webhook handler for subscription events
export const handleStripeWebhook = async (req: Request, res: Response) => {
  const sig = req.headers['stripe-signature'] as string;
  const webhookSecret = process.env.STRIPE_WEBHOOK_SECRET;

  if (!webhookSecret) {
    return res.status(500).json({ error: 'Webhook secret not configured' });
  }

  let event;

  try {
    event = stripe.webhooks.constructEvent(req.body, sig, webhookSecret);
  } catch (err: any) {
    console.error('Webhook signature verification failed:', err.message);
    return res.status(400).json({ error: `Webhook Error: ${err.message}` });
  }

  // Handle the event
  switch (event.type) {
    case 'customer.subscription.created':
    case 'customer.subscription.updated':
    case 'customer.subscription.deleted':
      const subscription = event.data.object;
      console.log(`Subscription ${event.type}:`, subscription.id);
      // TODO: Update user subscription status in database
      break;

    case 'invoice.paid':
      const invoice = event.data.object;
      console.log('Invoice paid:', invoice.id);
      // TODO: Handle successful payment
      break;

    case 'invoice.payment_failed':
      const failedInvoice = event.data.object;
      console.log('Invoice payment failed:', failedInvoice.id);
      // TODO: Handle failed payment
      break;

    default:
      console.log(`Unhandled event type: ${event.type}`);
  }

  res.status(200).json({ received: true });
};

// Get Stripe dashboard link for admin
export const getStripeDashboardLink = async (req: Request, res: Response) => {
  try {
    // This returns the Stripe dashboard URL
    // Admin can access this to manage payments, view transactions, etc.
    res.status(200).json({
      success: true,
      data: {
        dashboardUrl: 'https://dashboard.stripe.com',
        message: 'Access your Stripe dashboard to manage payments and view transactions'
      }
    });
  } catch (error: any) {
    res.status(500).json({
      success: false,
      message: 'Failed to get dashboard link',
      error: error.message
    });
  }
};



