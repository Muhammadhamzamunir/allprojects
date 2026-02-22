<?php

namespace App\Listeners;

use App\Mail\WelcomeMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * @param Registered $event
     * @return mixed
     */
    public function handle(Registered $event)
    {
        Mail::to($event->user['user']->email)->send(new WelcomeMail($event->user));
    }
}
