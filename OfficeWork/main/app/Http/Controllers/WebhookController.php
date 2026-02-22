<?php

namespace App\Http\Controllers;

use App\Http\Services\Api\PackageService;
use App\Http\Services\Vendor\StripeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        Log::info('Webhook received: ', $request->all());

        // Verify the webhook signature
        $signature = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $request->getContent(),
                $signature,
                $endpointSecret
            );

            // Handle the event
            switch ($event->type) {
                case 'product.created':
                case 'product.updated':
                    StripeService::handleProductEvent($event->data->object);
                    break;
                case 'product.deleted':
                    StripeService::handleProductDeletedEvent($event->data->object);
                    break;
                case 'price.created':
                case 'price.updated':
                    StripeService::handlePriceEvent($event->data->object);
                    break;
                case 'price.deleted':
                    StripeService::handlePriceDeletedEvent($event->data->object);
                    break;
                case 'customer.created':
                    StripeService::handleCustomerCreated($event->data->object);
                    break;
                case 'customer.subscription.created':
                case 'customer.subscription.updated':
                    StripeService::handleSubscriptionUpdateOrCreate($event->data->object);
                    break;
                case 'customer.subscription.deleted':
                    StripeService::handleSubscriptionDeleted($event->data->object);
                    break;
                case 'invoice.payment_succeeded':
                    StripeService::handlePaymentSucceeded($event->data->object);
                    break;
                default:
                    Log::info('Unhandled event type: ' . $event->type);
            }

            return response()->json(['status' => 'success'], 200);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['error' => 'Invalid signature'], 400);
        }
    }
}
