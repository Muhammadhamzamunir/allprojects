import { Request, Response } from 'express';
import Stripe from 'stripe';
import { BookingModel, IBooking } from '../../models/booking';
import { paymentStatus, bookingStatus } from '../../utils/enums';
import { updateOrCreateTransaction } from './transaction';
import { TransactionModel } from '../../models/transaction';

const stripe = new Stripe(process.env.STRIPE_SECRET_KEY!);
export const createCheckoutSession = async (req: Request, res: Response) => {
  try {
    const { bookingId } = req.body;
    const booking = await BookingModel.findById(bookingId) as IBooking;
    if (!booking) {
      return res.status(400).json({ success: false, error: 'Booking not found' });
    }

    const existingSuccessfulTransaction = await TransactionModel.findOne({
      booking: bookingId,
      status: paymentStatus.PAYMENT_SUCCESSFUL
    });

    if (existingSuccessfulTransaction) {
      return res.status(400).json({
        success: false,
        error: 'This booking has already been paid successfully',
        message: 'This booking has already been paid successfully'
      });
    }

    const line_items = [...booking.services, ...booking.subServices].map((service: any) => ({
      price_data: {
        currency: service.currency,
        product_data: {
          name: service.title,
        },
        unit_amount: service.price * 100,
      },
      quantity: 1,
    }));

    const session = await stripe.checkout.sessions.create({
      customer_email: req.user?.email as string,
      line_items: line_items,
      mode: 'payment',
      success_url: `${process.env.FRONTEND_URL}/client/bookings`,
      cancel_url: `${process.env.FRONTEND_URL}/client/bookings`,
      metadata: {
        bookingId: booking._id?.toString() as string,
      },
      payment_intent_data: {
        metadata: {
          bookingId: booking._id?.toString() as string,
        },
      },
    });
    await updateOrCreateTransaction(session, paymentStatus.PENDING, 'payment', req.user?.userId);

    return res.status(200).json({ success: true, checkoutUrl: session.url });
  } catch (error: any) {
    console.error('Error creating checkout session:', error);
    const errorMessage = error?.message || error?.raw?.message || 'An error occurred while creating checkout session';
    return res.status(500).json({ 
      success: false, 
      error: errorMessage,
      message: errorMessage 
    });
  }
};

export const handlePaymentStatus = async (session: Stripe.Checkout.Session | Stripe.PaymentIntent, status: paymentStatus) => {
  const bookingId = session.metadata?.bookingId;

  if (!bookingId) {
    console.error('No bookingId in Stripe metadata');
    return;
  }

  const booking = await BookingModel.findById(bookingId);
  if (!booking) {
    console.error(`Booking ${bookingId} not found`);
    return;
  }

  const existingSuccessfulTransaction = await TransactionModel.findOne({
    booking: bookingId,
    status: paymentStatus.PAYMENT_SUCCESSFUL,
  });

  const transaction = await updateOrCreateTransaction(session, status, 'payment');

  if (existingSuccessfulTransaction) {
    console.log(`Booking ${bookingId} already has a successful payment. Not updating booking status.`);
    return;
  }

  if (transaction && (transaction.status === paymentStatus.PAYMENT_SUCCESSFUL || transaction.status === paymentStatus.PAYMENT_FAILED)) {
    (booking as any).paymentStatus = transaction.status;
  }
  else if (transaction && transaction.status === paymentStatus.AUTO_REFUNDED) {
    return;
  }

  await booking.save();
};


export const handleBookingStripeWebhook = async (req: Request, res: Response) => {
  try {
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

    switch (event.type) {
      case 'checkout.session.completed':
        const checkoutSession = event.data.object as Stripe.Checkout.Session;
        await handlePaymentStatus(checkoutSession, paymentStatus.PAYMENT_SUCCESSFUL);
        break;
      case 'checkout.session.expired':
        const expiredCheckoutSession = event.data.object;
        handlePaymentStatus(expiredCheckoutSession, paymentStatus.PAYMENT_FAILED);
        break;
      case 'payment_intent.succeeded':
        const paymentSucceededIntent = event.data.object as Stripe.PaymentIntent;
        await handlePaymentStatus(paymentSucceededIntent, paymentStatus.PAYMENT_SUCCESSFUL);
        break;
      case 'payment_intent.payment_failed':
        const paymentFailedIntent = event.data.object as Stripe.PaymentIntent;
        await handlePaymentStatus(paymentFailedIntent, paymentStatus.PAYMENT_FAILED);
        break;
      default:
        console.log(`Unhandled event type ${event.type}`);
        break;
    }
    return res.status(200).json({ success: true, message: 'Booking stripe webhook handled successfully' });
  } catch (error) {
    console.error('Error handling booking stripe webhook:', error);
    return res.status(500).json({ success: false, error: error });
  }
};