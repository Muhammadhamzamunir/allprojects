<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class RMAResource extends JsonResource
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
            'qty' => $this->qty,
            'reason' => $this->reason,
            'refund_item' => $this->refundItem,
            'inventory_item' =>  $this->inventoryItem->inventory,
            'purchase_order' =>  $this->purchaseOrder,
            'business_branch_id' => $this->business_branch_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
