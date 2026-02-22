<?php

namespace App\Listeners;

use App\Events\WorkOrderStatusChangeEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

class WorkOrderStatusChangeListener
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
    public function handle(WorkOrderStatusChangeEvent $event): void
    {
        Config::set('mail.mailers.dynamic', [
            'transport' => 'smtp',
            'host' => $event->emailSettings['host'],
            'port' => $event->emailSettings['port'],
            'username' => $event->emailSettings['username'],
            'password' => $event->emailSettings['password'],
            'encryption' => $event->emailSettings['encryption'],
        ]);
        $business = business();
        Mail::mailer('dynamic')->raw($event->body, function ($message) use ($event, $business) {
            $message->to($event->recipient)
                ->subject($event->subject)
                ->from(
                    $business->email,
                    $business->name
                );
        });
    }
}
