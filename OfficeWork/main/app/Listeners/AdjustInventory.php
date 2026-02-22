<?php

namespace App\Listeners;

use App\Events\RegisterBranch;
use App\Http\Services\Database\InventoryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AdjustInventory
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
     * Handle the event.
     *
     * @param  \App\Events\RegisterBranch  $event
     * @return void
     */
    public function handle(RegisterBranch $event)
    {
        InventoryService::build()->adjustInventoryforNewBraanch($event->data['branch']);
    }
}
