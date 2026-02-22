<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'need_attention' => $this->need_attention,
            'tax'=> $this->tax,
            'discount'=> $this->discount,
            'profit'=> $this->profit,
            'cost'=> $this->cost,
            'subtotal'=> $this->subtotal,
            'total'=> $this->total,
            'items'=> QuoteItemResource::collection($this->quoteItems),
            'business' => BusinessResource::make($this->business),
            'fault_item_id' => $this->quotable->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
