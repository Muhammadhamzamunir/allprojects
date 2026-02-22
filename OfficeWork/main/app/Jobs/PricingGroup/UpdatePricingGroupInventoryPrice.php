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

class UpdatePricingGroupInventoryPrice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private PricingGroup $pricingGroup;

    /**
     * @param PricingGroup $pricingGroup
     */
    public function __construct(PricingGroup $pricingGroup)
    {
        $this->pricingGroup = $pricingGroup;
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        Log::info("App\Jobs\UpdatePricingGroupInventoryPrice .................. RUNNING");

        InventoryService::updateBranchInventoryPrice($this->pricingGroup);

        Log::info("App\Jobs\UpdatePricingGroupInventoryPrice .................. DONE");
    }
}
