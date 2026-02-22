<?php

namespace App\Http\Resources\Api;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PostingResource extends JsonResource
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
            'reference_no' => $this->reference_no,
            'vendor' => VendorResource::make($this->vendor),
            'date' => $this->date ? Carbon::parse($this->date)->toISOString() : null,
            'note' =>  $this->business,
            'subtotal' =>  $this->subtotal,
            'shipping' =>  $this->shipping,
            'other' =>  $this->other,
            'total' =>  $this->total,
            'posting_inventory_items' =>  $this->postingInventoryItems,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
