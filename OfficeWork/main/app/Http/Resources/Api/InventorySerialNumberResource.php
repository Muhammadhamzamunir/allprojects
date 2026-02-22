<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class InventorySerialNumberResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'serial_number' => $this->serial_number,
            'sell_at' => $this->sell_at,
            'warranty' => json_decode($this->warranty),
            'warranty_date' => $this->warranty_date,
            'refund_at' => $this->refund_at,
            'quote_item_id' => $this->quote_item_id,
        ];
    }
}
