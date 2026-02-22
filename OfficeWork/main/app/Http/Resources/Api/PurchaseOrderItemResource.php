<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderItemResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'unit_cost' => $this->unit_cost,
            'total_cost' => $this->total_cost,
            'retail_price' => $this->retail_price,
            'order_qty' => $this->order_qty,
            'received_qty' => $this->received_qty,
            'total' => $this->total,
            'inventory_item' => $this->inventory_item,
            'special_orders' => $this->special_orders,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
