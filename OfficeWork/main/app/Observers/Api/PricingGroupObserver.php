<?php

namespace App\Observers\Api;

use App\Http\Services\Api\InventoryService;
use App\Jobs\PricingGroup\DeletePricingGroupInventoryPrice;
use App\Jobs\PricingGroup\NewPricingGroupInventoryPrice;
use App\Jobs\PricingGroup\UpdatePricingGroupInventoryPrice;
use App\Models\Api\PricingGroup;

class PricingGroupObserver
{
    /**
     * @param PricingGroup $pricingGroup
     * @return void
     */
    public function created(PricingGroup $pricingGroup): void
    {
        NewPricingGroupInventoryPrice::dispatch($pricingGroup);
    }

    /**
     * @param PricingGroup $pricingGroup
     * @return void
     */
    public function updated(PricingGroup $pricingGroup): void
    {
        if($pricingGroup->wasChanged(['amount', 'type'])){
            UpdatePricingGroupInventoryPrice::dispatch($pricingGroup);
        }
    }

    /**
     * @param PricingGroup $pricingGroup
     * @return void
     */
    public function deleted(PricingGroup $pricingGroup): void
    {
        InventoryService::deleteBranchInventoryPrice($pricingGroup);
    }

    /**
     * Handle the PricingGroup "restored" event.
     */
    public function restored(PricingGroup $pricingGroup): void
    {
        //
    }

    /**
     * Handle the PricingGroup "force deleted" event.
     */
    public function forceDeleted(PricingGroup $pricingGroup): void
    {
        //
    }
}
