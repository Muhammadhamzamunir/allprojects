<?php

namespace App\Events\Api;

use App\Http\Resources\Api\BookingResource;
use App\Http\Resources\Api\WorkOrderResource;
use App\Http\Services\Api\NotificationService;
use App\Models\Admin\User;
use App\Models\Admin\WorkOrder;
use App\Models\Api\Booking;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class WidgetNotification implements ShouldBroadcastNow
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

        $businessId = request()->attributes->get('tenant')->business_id;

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

        if($entity instanceof Booking){
            $notification->data = BookingResource::make($entity);
        }

        if($entity instanceof WorkOrder){
            $notification->data = WorkOrderResource::make($entity);
        }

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

    public function broadcastWith(): array
    {
        return [
            'notifications' => array_map(fn($n) => [
                'id'         => $n->id,
                'message'    => $n->message,
                'notifiable_id' => $n->notifiable_id,
                'notifiable_type'  => $n->notifiable_type,
                'recipients' => $n->recipients,
                'data'       => $n->data,
                'created_at'       => $n->created_at,
                'updated_at'       => $n->updated_at,
            ], $this->notifications),
        ];
    }
}
