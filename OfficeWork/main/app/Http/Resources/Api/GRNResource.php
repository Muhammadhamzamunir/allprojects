<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class GRNResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'status' => $this->status,
            'received_qty' => $this->received_qty,
            'received_by' => $this->received_by,
            'received_date' => $this->received_date,
            'note' => $this->note,
            'subtotal' => $this->subtotal,
            'shipping' => $this->shipping,
            'other' => $this->other,
            'total' => $this->total,
            'purchase_order_items' => $this->purchaseOrderItems,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
