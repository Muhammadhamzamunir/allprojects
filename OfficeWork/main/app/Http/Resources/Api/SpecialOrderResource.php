<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class SpecialOrderResource extends JsonResource
{

    public function toArray($request)
    {
        $inventory_item = $this->inventory_item;
        $inventory = $inventory_item->inventory;
        $inventory->image = is_string($inventory->image) ? json_decode($inventory->image) : $inventory->image;
        $quotable = $this->quote_item?->quote?->quotable;
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'status' => $this->status,
            'qty' => $this->qty,
            'quote_item' => $this->quote_item,
            'reference' => $quotable,
            'client' => $quotable?->lead?->client,
            'inventory_item' => $inventory_item,
            'inventory' => $inventory,
            'vendor' => $inventory->vendor,
            'purchase_order' => $this->purchase_order_item?->purchase_order,
            'business_branch_id' => $this->business_branch_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

        ];
    }
}
