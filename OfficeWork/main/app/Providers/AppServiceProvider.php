<?php

namespace App\Providers;

use App\Facades\Helper;
use App\Models\Admin\BusinessSettings;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\FaultItem;
use App\Models\Admin\QuoteItem;
use App\Models\Admin\WorkOrder;
use App\Models\Api\PricingGroup;
use App\Models\Api\Subscription;
use App\Models\Tenant;
use App\Observers\BusinessSettingsObserver;
use App\Observers\Api\CustomerQuoteObserver;
use App\Observers\Api\FaultItemObserver;
use App\Observers\Api\PricingGroupObserver;
use App\Observers\Api\QuoteItemObserver;
use App\Observers\Api\WorkOrderObserver;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('Helper', function (){
            return new Helper();
        });

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Cashier::ignoreMigrations();

        // Set a custom customer model (Tenant model)
        Cashier::useCustomerModel(Tenant::class);

        // Set a custom subscription model (if you have a custom one)
        Cashier::useSubscriptionModel(Subscription::class);

        Carbon::macro('inAppTimezone', function () {
            return $this->tz(config('app.timezone'));
        });

        Carbon::macro('inUserTimezone', function () {
            return $this->tz(auth()->user()?->time_zone ?? config('app.timezone'));
        });

        Paginator::useBootstrapFive();

        /**
         * Customer Observer Classes
         * */
        WorkOrder::observe(WorkOrderObserver::class);
        CustomerQuote::observe(CustomerQuoteObserver::class);
        PricingGroup::observe(PricingGroupObserver::class);
        FaultItem::observe(FaultItemObserver::class);
        QuoteItem::observe(QuoteItemObserver::class);
        BusinessSettings::observe(BusinessSettingsObserver::class);
    }
}
