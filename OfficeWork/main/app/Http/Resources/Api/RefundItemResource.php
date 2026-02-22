<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class RefundItemResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'reason' => $this->reason,
            'note' => $this->note,
            'serials' => $this->serials,
            'inventory_item' => empty($this->inventory_item) ? null : InventoryResource::make($this->inventory_item->inventory),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
