<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTenantCreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $tenant;
    public $domain;
    public $businessName;
    public $email;
    public $fullName;
    public $createdAt;

    /**
     * Create a new message instance.
     */
    public function __construct(Tenant $tenant, string $domain)
    {
        $this->tenant = $tenant;
        $this->domain = $domain;
        $this->businessName = $tenant->business_name;
        $this->email = $tenant->email;
        $this->fullName = $tenant->full_name;
        $this->createdAt = $tenant->created_at->format('F d, Y H:i:s');
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Tenant Created: ' . $this->businessName)
                    ->view('emails.admin.new-tenant-notification')
                    ->with([
                        'domain' => $this->domain,
                        'businessName' => $this->businessName,
                        'email' => $this->email,
                        'fullName' => $this->fullName,
                        'createdAt' => $this->createdAt,
                        'tenantUrl' => 'https://' . $this->domain,
                    ]);
    }
}

