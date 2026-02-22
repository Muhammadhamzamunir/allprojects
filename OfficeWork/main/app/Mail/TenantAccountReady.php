<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TenantAccountReady extends Mailable
{
    use Queueable, SerializesModels;

    public $tenant;
    public $domain;
    public $loginUrl;
    public $businessName;
    public $firstName;
    public $lastName;

    /**
     * Create a new message instance.
     */
    public function __construct(Tenant $tenant, string $domain)
    {
        $this->tenant = $tenant;
        $this->domain = $domain;
        $this->loginUrl = 'https://' . $domain . '/login';
        $this->businessName = $tenant->business_name;
        $this->firstName = $tenant->first_name;
        $this->lastName = $tenant->last_name;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Fixitize Account is Ready!')
                    ->view('emails.tenant.account-ready')
                    ->with([
                        'loginUrl' => $this->loginUrl,
                        'domain' => $this->domain,
                        'businessName' => $this->businessName,
                        'firstName' => $this->firstName,
                        'lastName' => $this->lastName,
                    ]);
    }
}

