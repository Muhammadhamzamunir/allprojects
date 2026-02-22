<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryItemResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'image' => json_decode($this->image),
            'attributes' => $this->item_attributes,
            'inventory_item_id' => $this->id,
            'uid' => $this->uid,
            'cost' => $this->cost,
            'avg_cost' => $this->avg_cost,
            'upc' => $this->upc,
            'ean' => $this->ean,
            'sku' => $this->sku,
            'manufacturer_sku' => $this->manufacturer_sku,
            'serial_numbers' => InventorySerialNumberResource::collection($this->serial_numbers),
            'special_orders' => SpecialOrderResource::collection(
                $this->whenLoaded('special_order', function () {
                    return $this->special_order->where('status', 'not ordered');
                })
            ),
//            'branch_inventories' => $this->branch_inventories,
            'branch_inventory' => BranchInventoryResource::make($this->branch_inventory),
        ];
    }
}
