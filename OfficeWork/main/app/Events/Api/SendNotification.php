<?php

namespace App\Events\Api;

use Illuminate\Foundation\Events\Dispatchable;

class SendNotification
{
    use Dispatchable;

    public string $sendAs;
    public string $recipient;
    public string $subject;
    public string $content;

    public function __construct(string $sendAs, string $recipient, string $subject, string $content)
    {
        $this->sendAs = $sendAs;
        $this->recipient = $recipient;
        $this->subject = $subject;
        $this->content = $content;
    }
}
