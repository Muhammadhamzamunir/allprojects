<?php

namespace App\Listeners\Api;

use App\Events\Api\SendNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendSmsNotificationListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SendNotification $event): void
    {
        if ($event->sendAs === 'sms') {
            try {
                // Replace with your SMS provider (e.g., Twilio, Nexmo)
                // Example: \Twilio\Rest\Client->messages->create($event->recipient, ['body' => strip_tags($event->content)]);
                Log::info("SMS sent to {$event->recipient}: " . strip_tags($event->content));
            } catch (\Exception $e) {
                Log::error("Failed to send SMS notification to {$event->recipient}: {$e->getMessage()}");
            }
        }
    }
}
