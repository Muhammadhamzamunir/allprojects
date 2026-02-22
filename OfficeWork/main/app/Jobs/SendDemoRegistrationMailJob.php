<?php

namespace App\Jobs;

use App\Mail\DemoRegisterationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDemoRegistrationMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $demoUser;
    /**
     * Create a new job instance.
     */
    public function __construct($demoUser)
    {
        $this->demoUser = $demoUser;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Mail::to(config('app.admin_mail'))->send(new DemoRegisterationMail($this->demoUser));
    }
}
