<?php

namespace App\Listeners\Api;

use App\Events\Api\SendNotification;
use App\Http\Services\Api\EmailSettingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmailNotificationListener implements ShouldQueue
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
        Log::info("SendEmailNotificationListener triggered", [
            'sendAs' => $event->sendAs,
            'recipient' => $event->recipient,
            'subject' => $event->subject
        ]);

        if ($event->sendAs === 'email') {
            $businessEmailSettings = EmailSettingService::build()->first();

            if (!$businessEmailSettings) {
                Log::error('Email settings not found for notification.');
                return;
            }

            try {
                Config::set('mail.mailers.dynamic', [
                    'transport' => 'smtp',
                    'host' => $businessEmailSettings['host'],
                    'port' => $businessEmailSettings['port'],
                    'username' => $businessEmailSettings['username'],
                    'password' => $businessEmailSettings['password'],
                    'encryption' => $businessEmailSettings['encryption'],
                ]);

                $business = business();
                
                // Determine sender email - use business email or fallback to SMTP username
                $senderEmail = $business->email ?? $businessEmailSettings['username'];
                $senderName = $business->name ?? 'System';
                
                if (empty($senderEmail)) {
                    Log::error('No valid sender email found', [
                        'business_email' => $business->email ?? 'null',
                        'smtp_username' => $businessEmailSettings['username'] ?? 'null'
                    ]);
                    return;
                }

                Mail::mailer('dynamic')->send([], [], function ($message) use ($event, $senderEmail, $senderName) {
                    $message->html($event->content)
                        ->to($event->recipient)
                        ->subject($event->subject)
                        ->from($senderEmail, $senderName);
                });

                Log::info("Email notification sent successfully to {$event->recipient}");
            } catch (\Exception $e) {
                Log::error("Failed to send email notification to {$event->recipient}: {$e->getMessage()}", [
                    'exception' => $e->getTraceAsString()
                ]);
                throw $e;
            }
        } else {
            Log::warning("SendEmailNotificationListener received non-email event", [
                'sendAs' => $event->sendAs
            ]);
        }
    }
}
