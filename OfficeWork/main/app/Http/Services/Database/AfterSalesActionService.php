<?php

namespace App\Http\Services\Database;

use App\Models\Admin\AfterSalesActions;
use App\Models\Admin\InventorySerialNumber;
use Carbon\Carbon;

class AfterSalesActionService
{
    /**
     * @return AfterSalesActions
     */
    public static function query(): AfterSalesActions
    {
        return new AfterSalesActions();
    }

    /**
     * @return AfterSalesActionService
     */
    public static function build(): AfterSalesActionService
    {
        return new self();
    }

    public function get()
    {
        return $this->query()->currentBranch()->get();
    }

    /**
     * @param $data
     * @return mixed
     */
    public function create($data): mixed
    {
       $sale_action = $this->query()->create([
             'type' => $data->action,
             'quantity' => $data->quantity,
             'reason' => $data->reason,
             'other_reason' => $data->other_reason,
             'inventory_serial_numbers' => json_encode($data->applied_serial_numbers),
             'sale_id' => $data->sale_id,
             'quote_item_id' => $data->quote_item_id
        ]);

        return $sale_action->refresh();
    }
}
