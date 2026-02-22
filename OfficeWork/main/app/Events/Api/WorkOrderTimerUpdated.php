<?php

namespace App\Events\Api;

use App\Models\Admin\WorkOrder;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class WorkOrderTimerUpdated implements ShouldBroadcastNow
{
    use SerializesModels;

    public $workorder;
    public $businessId;
    public $tenantChannel;
    public $workOrderId;

    public function __construct(WorkOrder $workorder)
    {
        $this->workorder = $workorder->load('workOrderTimers.user')->toArray();
        $this->workOrderId = $workorder->id;
        $this->businessId = tenant()->business->id;
        $this->tenantChannel = "business.{$this->businessId}.workorder";
        Log::info('Constructor completed');
    }

    public function broadcastOn(): Channel
    {
        return new Channel($this->tenantChannel);
    }

//    public function broadcastWith(): array
//    {
//        return [
//            'workorder' => $this->workorder,
//        ];
//    }

    public function broadcastAs(): string
    {
        return 'timer-updated';
    }

}
