<?php

namespace App\Http\Services\Api;

use App\Models\Admin\PurchaseOrder;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Api\Accessory;
use App\Models\Api\GRN;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class GRNService
{

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return GRN::query();
    }

    /**
     * @return GRNService
     */
    public static function query(): GRNService
    {
        return new self();
    }

    /**
     * @return Collection|array
     */
    public static function get(): Collection|array
    {
        return self::build()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$GRN) {
            $received_by = $request->input("received_by.id");
            $data = array_merge($request->except(['purchase_order_items']), ['received_by' => $received_by]);
            $GRN = self::build()->create($data);
            PurchaseOrder::find($request->purchase_order_id)->update(['receive_date' => $request->receive_date ?? Carbon::now()]);
            foreach ($request->purchase_order_items as $item) {
                $GRN->purchaseOrderItems()->create([
                    'purchase_order_item_id' => $item['purchase_order_item_id'],
                    'received_quantity' => $item['received_quantity'],
                ]);

                PurchaseOrderItem::query()->find($item['purchase_order_item_id'])->increment('received_qty', $item['received_quantity']);
            }
        });

        return $GRN->refresh();
    }

    /**
     * @param $request
     * @param $gRN
     * @return mixed
     */
    public static function update($request, $gRN): mixed
    {
        DB::transaction(function () use ($request, $gRN) {
            $gRN->update($request->except(['purchase_order_items']));
        });

        return $gRN->refresh();
    }
}
