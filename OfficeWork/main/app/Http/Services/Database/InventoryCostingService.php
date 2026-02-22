<?php

namespace App\Http\Services\Database;

use App\Models\Admin\InventoryCosting;

class InventoryCostingService
{
    /**
     * @return InventoryCosting
     */
    public static function query(): InventoryCosting
    {
        return new InventoryCosting();
    }

    /**
     * @return InventoryCostingService
     */
    public static function build(): InventoryCostingService
    {
        return new self();
    }

    public function unit_cost($inventory_item)
    {

    }
}
