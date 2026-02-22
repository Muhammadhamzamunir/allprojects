<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Admin\Customer;
use App\Models\Admin\Sale;
use App\Models\Admin\Task;
use App\Models\Api\Lead;
use App\Policies\Api\CustomerPolicy;
use App\Policies\Api\LeadPolicy;
use App\Policies\Api\SalePolicy;
use App\Policies\Api\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Lead::class => LeadPolicy::class,
        Task::class => TaskPolicy::class,
        Sale::class => SalePolicy::class,
        Customer::class => CustomerPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
