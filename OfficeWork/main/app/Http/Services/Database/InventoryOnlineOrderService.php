<?php

namespace App\Http\Services\Database;

use App\Models\Admin\InventoryOnlineOrder;
use App\Models\Admin\TransactionRegister;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InventoryOnlineOrderService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return InventoryOnlineOrder::query();
    }

    /**
     * @return InventoryOnlineOrderService
     */
    public static function query(): InventoryOnlineOrderService
    {
        return new self();
    }

    /**
     * @param $data
     * @return mixed
     */
    public function create($request): mixed
    {
        DB::transaction(function() use ($request, &$onlineOrder)  {
            $onlineOrder = $this->build()->create([
                'status' => 'processed',
                'order_qty' => $request->qty,
                'store_name' => $request->store_name,
                'weblink' => $request->weblink,
                'tracking_number' => $request->tracking_number,
                'receipt_number' => $request->receipt_number,
                'notes' => $request->notes,
                'branch_inventory_id' => $request->branch_inventory_id,
            ]);
        });
        return $onlineOrder->refresh();
    }
}
