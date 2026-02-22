<?php

namespace App\Providers;

use App\Events\Api\SendNotification;
use App\Events\RegisterBranch;
use App\Listeners\AdjustInventory;
use App\Listeners\Api\SendEmailNotificationListener;
use App\Listeners\Api\SendSmsNotificationListener;
use App\Listeners\SeedBusinessData;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
//            SendWelcomeEmail::class
        ],
        RegisterBranch::class => [
            AdjustInventory::class
        ],
        SendNotification::class => [
            SendEmailNotificationListener::class,
            SendSmsNotificationListener::class
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
