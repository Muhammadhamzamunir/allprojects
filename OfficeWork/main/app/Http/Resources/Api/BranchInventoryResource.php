<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BranchInventoryResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'location_type' => $this->location_type,
            'location_number' => $this->location_number,
            'in_transfer' => $this->in_transfer,
            'point' => $this->point,
            'level' => $this->level,
            'incoming' => $this->incoming,
            'outgoing' => $this->outgoing,
            'in_stock_quantity' => $this->in_stock_quantity,
            'in_order_quantity' => $this->in_order_quantity,
            'special_order_quantity' => $this->special_order_quantity,
            'purchase_order_quantity' => $this->purchase_order_quantity,
            'layaway_quantity' => $this->layaway_quantity,
            'pending_returns_quantity' => $this->pending_returns_quantity,
            'incoming_transfer_quantity' => $this->incoming_transfer_quantity,
            'outgoing_transfer_quantity' => $this->outgoing_transfer_quantity,
            'pricing_groups' => PricingGroupPivotResource::collection($this->pricing_groups),
        ];
    }
}
