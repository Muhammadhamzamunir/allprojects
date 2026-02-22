<?php

namespace App\Events;

use App\Models\Admin\BusinessBranch;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RegisterBranch
{
    use SerializesModels;

    public $data;

    /**
     * @param BusinessBranch $business_branch
     */
    public function __construct($data)
    {
        $this->data = $data;
    }
}
