<?php

namespace App\Events;

use App\Models\Api\EmailSetting;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WorkOrderStatusChangeEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $emailSettings;
    public $recipient;
    public $subject;
    public $body;

    /**
     * Create a new event instance.
     */
    public function __construct(EmailSetting $emailSettings, string $recipient, string $subject, string $body)
    {
        $this->emailSettings = $emailSettings;
        $this->recipient = $recipient;
        $this->subject = $subject;
        $this->body = $body;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
