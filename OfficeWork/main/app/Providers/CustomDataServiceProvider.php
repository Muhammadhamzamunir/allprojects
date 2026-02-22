<?php

namespace App\Providers;

use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\DiscountService;
use App\Http\Services\Database\TaxService;
use App\Models\Admin\BusinessBranch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class CustomDataServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton('branch', function () {
           return BusinessBranchService::query()->where('id', session()->get('business_branch')?->id)->with(['business'])->first();
        });

        $this->app->singleton('user', function () {
            return  Auth::user();
        });

        $this->app->singleton('register', function () {
            return  app('user')->transactionRegisters->where('business_branch_id', app('branch')?->id)->first();
        });

        $this->app->singleton('app_lock', function () {
            return  session()->get('app_lock');
        });

        $this->app->singleton('taxes', function () {
            return TaxService::query()->get(true, true);
        });

        $this->app->singleton('discounts', function () {
            return DiscountService::query()->getInventoryDiscount();
        });
    }

}
