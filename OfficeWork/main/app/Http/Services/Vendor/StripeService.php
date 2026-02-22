<?php

namespace App\Http\Services\Vendor;

use App\Models\Api\Package;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class StripeService
{
    /**
     * @param $product
     * @return void
     */
    public static function handleProductEvent($product): void
    {
        $package = Package::updateOrCreate(
            ['stripe_id' => $product->id],
            [
                'name' => $product->name,
                'description' => $product->description,
                'active' => $product->active,
            ]
        );

        if(!empty($product->features)){
            foreach ($product->features as $feature){
                $package->features()->updateOrCreate(['name' => $feature->name]);
            }
        }

        Log::info('Product synced: ' . $product->id);
    }

    /**
     * @param $product
     * @return void
     */
    public static function handleProductDeletedEvent($product): void
    {
        $package = Package::where('stripe_id', $product->id)->first();

        if ($package) {
            $package->delete();
            Log::info('Product deleted: ' . $product->id);
        }
    }

    /**
     * @param $price
     * @return void
     */
    public static function handlePriceEvent($price): void
    {
        $product = Package::where('stripe_id', $price->product)->first();

        if ($product) {
            $product->prices()->updateOrCreate(
                ['stripe_price_id' => $price->id],
                [
                    'unit_amount' => $price->unit_amount / 100,
                    'currency' => $price->currency,
                    'active' => $price->active,
                    'interval' => $price->recurring['interval'] ?? null,
                ]
            );

            Log::info('Price synced for product: ' . $price->product);
        }
    }

    /**
     * @param $price
     * @return void
     */
    public static function handlePriceDeletedEvent($price): void
    {
        $product = Package::where('stripe_id', $price->product)->first();

        if ($product) {
            $priceEntry = $product->prices()->where('stripe_price_id', $price->id)->first();

            if ($priceEntry) {
                $priceEntry->delete();
                Log::info('Price deleted: ' . $price->id);
            }
        }
    }

    /**
     * @param $customer
     * @return void
     */
    public static function handleCustomerCreated($customer): void
    {
        Log::info('Customer Created: ', (array) $customer);

        $tenant = Tenant::where('email', $customer->email)->first();

        if ($tenant) {
            $tenant->stripe_id = $customer->id;
            $tenant->pm_type = $customer->pm_type;
            $tenant->pm_last_four = $customer->pm_last_four;
            $tenant->trial_ends_at = $customer->trial_ends_at;
            $tenant->save();

            Log::info('Stripe customer ID associated with tenant: ' . $tenant->id);
        } else {
            Log::warning('No tenant found for email: ' . $customer->email);
        }
    }

    /**
     * @param $invoice
     * @return void
     */
    public static function handlePaymentSucceeded($invoice): void
    {
        Log::info('Invoice Payment Succeeded: ', (array) $invoice);

        $stripeCustomerId = $invoice->customer;

        $user = Tenant::where('stripe_id', $stripeCustomerId)->first();

        if ($user) {
            $user->update([
                'last_payment_date' => now(),
                'pm_type' => $invoice->pm_type,
                'pm_last_four' => $invoice->pm_last_four,
                'trial_ends_at' => $invoice->trial_ends_at,
            ]);

            Log::info('Payment succeeded for user: ' . $user->id);
        } else {
            Log::warning('User not found for Stripe customer ID: ' . $stripeCustomerId);
        }
    }

    public static function handleSubscriptionUpdateOrCreate($subscription): void
    {
        $stripeCustomerId = $subscription->customer;

        $user = Tenant::where('stripe_id', $stripeCustomerId)->first();

        Log::info('Subscription created: ' . $subscription);
        $user->subscriptions()->updateOrCreate(
            ['stripe_id' => $subscription->id],
            [
                'stripe_status' => $subscription->status,
                'stripe_price' => $subscription->plan->id,
                'quantity' => $subscription->quantity,
                'ends_at' => $subscription->cancel_at ? Carbon::createFromTimestamp($subscription->cancel_at) : null,
            ]
        );

        Log::info('Subscription created for user: ' . $user->id);
    }

    public static function handleSubscriptionDeleted($subscription): void
    {

    }
}
