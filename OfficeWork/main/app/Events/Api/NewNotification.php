<?php

namespace App\Events\Api;

use App\Http\Services\Api\NotificationService;
use App\Models\Admin\User;
use App\Models\Api\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NewNotification implements ShouldBroadcastNow
{
    use SerializesModels;

    public $notifications = [];
    public $tenantChannel;

    /**
     * @param $entity
     * @param $message
     */
    public function __construct($entity, $message, $userIds = null)
    {
        Log::info("NewNotification event constructed", ['entity' => $entity, 'message' => $message]);

        $businessId = tenant()->business->id;
        $this->tenantChannel = "business.{$businessId}.notifications";

        $authId = auth()->id();

        $recipients = $userIds ?? User::when($authId, function ($query, $authId) {
            return $query->where('id', '!=', $authId);
        })->pluck('id')->toArray();

        $notification = NotificationService::build()->create([
            'notifiable_id' => $entity->id,
            'notifiable_type' =>  get_class($entity),
            'message' => $message,
        ]);

        $notification->recipients()->attach($recipients);

        $notification->load('recipients');

        $notification->setRelation('recipients', $notification->recipients->pluck('id'));

        $this->notifications = [$notification];
    }

    /**
     * @return Channel
     */
    public function broadcastOn(): Channel
    {
        return new Channel($this->tenantChannel);
    }

    /**
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'new-notification';
    }
}
