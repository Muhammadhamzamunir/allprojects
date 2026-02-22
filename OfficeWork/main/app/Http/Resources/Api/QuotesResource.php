<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class QuotesResource extends JsonResource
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
            'subtotal'=> $this->subtotal,
            'total'=> $this->total,
            'items'=> $this->quoteItems,
            'business' => $this->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
