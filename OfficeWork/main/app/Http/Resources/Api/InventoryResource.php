<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{

    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uid' => $this?->uid,
            'item_type' => $this?->item_type,
            'serialized' => (bool) $this->serialized,
            'name' => $this->name,
            'warranty' => json_decode($this->warranty),
            'image' => json_decode($this->image),
            'duration' => json_decode($this->duration),
            'taxable' => (bool) $this->taxable,
            'is_warranty_enabled'=> $this->is_warranty_enabled,
            'tax_class' => TaxClassResource::make($this->tax_class),
            'discount' => DiscountResource::make($this->discount),
            'discounts_allowed' => (bool) $this->discounts_allowed,
            'brand' => $this->brand,
            'vendor' => $this->vendor,
            'category' => $this->category,
            'category_text' => $this->category_text,
            'inventory_type' => $this->inventory_type,
            'inventory_unit' => $this->inventory_unit,
            'condition' => $this->condition,
            'type' => $this->type,
            'matrix_attributes' => json_decode($this->matrix_attributes),
            'inventory_item' => InventoryItemResource::collection($this->inventory_item),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
