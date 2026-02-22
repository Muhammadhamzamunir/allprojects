import Stripe from 'stripe';
import { paymentStatus } from '../../utils/enums';
import { TransactionModel } from '../../models/transaction';
import { BookingModel } from '../../models/booking';
import { Types } from 'mongoose';

const stripe = new Stripe(process.env.STRIPE_SECRET_KEY!);

const extractIds = async (session: Stripe.Checkout.Session | Stripe.PaymentIntent | any) => {
  if (session.object === 'checkout.session') {
    const cs = session as Stripe.Checkout.Session;
    const pi = cs.payment_intent;
    return {
      sessionId: cs.id,
      paymentIntentId: typeof pi === 'string' ? pi : pi?.id ?? null,
    };
  }
  const pi = session as Stripe.PaymentIntent | any;
  let sessionId = pi.metadata?.stripeCheckoutSessionId ?? null;
  if (!sessionId) {
    try {
      const { data } = await stripe.checkout.sessions.list({ payment_intent: pi.id, limit: 1 });
      sessionId = data[0]?.id ?? null;
    } catch (err) {
      console.log('Could not retrieve checkout session from Stripe:', err);
    }
  }
  return { sessionId, paymentIntentId: pi.id };
};

/**
 * Get payment method details from payment intent
 */
const getPaymentMethodDetails = async (paymentIntentId: string) => {
  try {
    const paymentIntent = await stripe.paymentIntents.retrieve(paymentIntentId, {
      expand: ['payment_method', 'charges.data.payment_method_details'],
    });
    
    if (paymentIntent.latest_charge) {
      const chargeId = typeof paymentIntent.latest_charge === 'string' ? paymentIntent.latest_charge : paymentIntent.latest_charge.id;

      const charge = await stripe.charges.retrieve(chargeId, {
        expand: ['payment_method_details'],
      });

      if (charge.payment_method_details?.card) {
        return {
          type: charge.payment_method_details.type,
          last4: charge.payment_method_details.card.last4,
          brand: charge.payment_method_details.card.brand,
        };
      }
    }
  } catch (err) {
    console.log('Could not retrieve payment method details:', err);
  }
  return null;
};


const findExistingTransactionBySessionId = async (sessionId: string | null) => {
  if (sessionId) {
    const bySession = await TransactionModel.findOne({ stripeCheckoutSessionId: sessionId });
    if (bySession) return bySession;
  }
  return null;
};

/**
 * Build transaction data from Stripe session
 */
const buildTransactionData = async (
  session: Stripe.Checkout.Session | Stripe.PaymentIntent,
  bookingId: string,
  status: paymentStatus,
  transactionType: 'payment' | 'refund',
  paymentIntentId: string | null,
  sessionId: string | null,
  reason?: string,
  existingTransaction?: any,
  userId?: string
): Promise<any> => {

  let userIdValue = userId;
  if (!userIdValue) {
    const booking = await BookingModel.findById(bookingId).select('client');
    if (!booking) {
      throw new Error(`Booking ${bookingId} not found`);
    }
    userIdValue = (booking as any).client?.toString();
  }

  const data: any = {
    booking: new Types.ObjectId(bookingId),
    user: new Types.ObjectId(userIdValue),
    status,
    transactionType,
    amount: null,
    currency: null,
    paymentMethodDetails: { type: null, last4: null, brand: null },
    receiptUrl: null,
    failureReason: null,
  };

  if (session.object === 'checkout.session') {
    const cs = session as Stripe.Checkout.Session;
    data.stripeCheckoutSessionId = cs.id;
    data.amount = cs.amount_total != null ? cs.amount_total / 100 : null;
    data.currency = cs.currency ?? null;
    if (paymentIntentId) data.stripePaymentIntentId = paymentIntentId;
  } else {
    const pi = session as Stripe.PaymentIntent;
    data.stripePaymentIntentId = pi.id;
    data.stripeCheckoutSessionId = sessionId;
    const amt = pi.amount_received ?? pi.amount ?? null;
    data.amount = amt != null ? amt / 100 : null;
    data.currency = pi.currency ?? null;

    data.failureReason = reason ??
      (status === paymentStatus.PAYMENT_FAILED && pi.last_payment_error
        ? pi.last_payment_error.message ?? pi.last_payment_error.type ?? 'Payment failed'
        : null);

    data.receiptUrl = (pi as any).charges?.data?.[0]?.receipt_url ?? null;
  }

  if (paymentIntentId) {
    const pm = await getPaymentMethodDetails(paymentIntentId);
    if (pm) {
      data.paymentMethodDetails = {
        type: pm.type ?? null,
        last4: pm.last4 ?? null,
        brand: pm.brand ?? null,
      };
    }
  }

  return data;
};


const handleDuplicateRefund = async (
  session: Stripe.Checkout.Session | Stripe.PaymentIntent,
  bookingId: string,
  paymentIntentId: string,
  sessionId: string | null,
  transactionType: 'payment' | 'refund',
  existingTransaction: any,
  userId?: string
) => {
 try {
  let refund = null;
  const refunds = await stripe.refunds.list({ payment_intent: paymentIntentId, limit: 1 });
  if (refunds.data.length === 0) {
    refund = await stripe.refunds.create({
      payment_intent: paymentIntentId,
      reason: 'duplicate',
      metadata: { bookingId, reason: 'duplicate_payment_auto_refund' },
    });
  }

  const transactionData = await buildTransactionData(
    session,
    bookingId,
    paymentStatus.AUTO_REFUNDED,
    'refund',
    paymentIntentId,
    sessionId,
    `Duplicate payment - auto refunded. Refund ID: ${refund?.id || 'unknown'}`,
    existingTransaction,
    userId
  );


  return await TransactionModel.findOneAndUpdate(
    { _id: existingTransaction._id },
    { $set: transactionData },
    { upsert: true, new: true, setDefaultsOnInsert: true }
  );
} catch (error: any) {
  console.error('Error creating refund:', error);
  return null;
}
};


export const updateOrCreateTransaction = async (session: Stripe.Checkout.Session | Stripe.PaymentIntent, status: paymentStatus, transactionType: 'payment' | 'refund' = 'payment', userId?: string) => {
  try {
    const bookingId = session.metadata?.bookingId;
    if (!bookingId) {
      console.error('No bookingId in session metadata');
      return null;
    }

    const { sessionId, paymentIntentId } = await extractIds(session);
    const existingTransaction = await findExistingTransactionBySessionId(sessionId);


    // Handle duplicate successful payments
    if (status === paymentStatus.PAYMENT_SUCCESSFUL) {
      const existingSuccessful = await TransactionModel.findOne({
        booking: bookingId,
        status: paymentStatus.PAYMENT_SUCCESSFUL,
        _id: existingTransaction ? { $ne: existingTransaction._id } : undefined,
      });

      if (existingSuccessful) {
        return await handleDuplicateRefund(session, bookingId, paymentIntentId, sessionId, transactionType, existingTransaction, userId);
      }
    }

    const transactionData = await buildTransactionData(session, bookingId, status, transactionType, paymentIntentId, sessionId, undefined, existingTransaction, userId);


    // Build update query
    const updateQuery = existingTransaction
      ? { _id: existingTransaction._id }
      : paymentIntentId
        ? { stripePaymentIntentId: paymentIntentId }
        : sessionId
          ? { stripeCheckoutSessionId: sessionId }
          : { booking: bookingId };

    return await TransactionModel.findOneAndUpdate(
      updateQuery,
      { $set: transactionData },
      { upsert: !existingTransaction && !updateQuery._id, new: true, setDefaultsOnInsert: true }
    );
  } catch (error: any) {
    console.error('Error creating/updating transaction:', error);
    if (error.code === 11000 && error.keyPattern?.booking) {
      throw new Error('Only one successful payment is allowed per booking');
    }
    return null;
  }
};