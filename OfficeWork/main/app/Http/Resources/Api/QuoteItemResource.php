<?php

namespace App\Http\Resources\Api;

use App\Http\Resources\Api\CustomerQuote\RefurbishResource;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteItemResource extends JsonResource
{

    public function toArray($request)
    {
        $inventory_item = $this->inventory_item;
        $service = $this->service;
        $inventory = $inventory_item?->inventory;
        $branch_inventory = $inventory_item?->branch_inventory;
        return [
            'id' => $this->id,
            'name' =>  $this->type == 'inventory' ? $inventory->name : $this->name,
            'category' => $this->category,
            'type' => $this->type,
            'quantity' => (int) $this->quantity,
            'needed_quantity' => (int) $this->needed_quantity,
            'reserved_quantity' => (int) $this->reserved_quantity,
            'unchanged_quantity' => (int) $this->quantity,
            'price' => $this->price,
            'discount_data'  => json_decode($this->discount),
            'tax_data' => json_decode($this->tax),
            'subtotal' => $this->subtotal,
            'paid' => $this->paid,
            'is_warranty_enabled' => $this->is_warranty_enabled,
            'tax_class' => json_decode($this->tax_class),
            'note' => $this->note,
            'cost' => $this->inventory_item?->cost ??  $this->cost,
            'special_order' => SpecialOrderResource::make($this->special_order),
            'refurbish' => RefurbishResource::make($this->refurbish),
            'serialized' => $this->serialized,
            'serial_numbers' => $this->serial_numbers->values(),
            'inventory' => InventoryResource::make($inventory ?? $service),
            'inventory_item' => InventoryItemResource::make($inventory_item),
            'pricing_group_id' => $this->pricing_group_id,
            'parent_id' => $this->parent_id,
            'children' => QuoteItemResource::collection($this->children),
            'employee' => UserResource::make($this->user),
            'branch_inventory' => $branch_inventory,
            'warranty' =>$this->warranty,
            'warranty_expiry' => $this->warranty_expiry,
            'refund_item' => $this->refund_item,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
