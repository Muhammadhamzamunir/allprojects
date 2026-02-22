<?php

namespace App\Jobs\PricingGroup;

use App\Http\Services\Api\InventoryService;
use App\Models\Api\PricingGroup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DeletePricingGroupInventoryPrice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $pricingGroupId;

    /**
     * @param $pricingGroupId
     */
    public function __construct($pricingGroupId)
    {
        $this->pricingGroupId = $pricingGroupId;
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        Log::info("App\Jobs\DeletePricingGroupInventoryPrice .................. RUNNING");

        InventoryService::deleteBranchInventoryPrice($this->pricingGroupId);

        Log::info("App\Jobs\DeletePricingGroupInventoryPrice .................. DONE");
    }
}
