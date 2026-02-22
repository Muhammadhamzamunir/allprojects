<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionRegisterHistoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'action' => $this->action,
            'denominations'=> json_decode($this->denominations),
            'total_amount'=> $this->total_amount,
            'extra_amount'=> $this->extra_amount,
            'note'=> json_decode($this->note),
            'employee'=> UserResource::make($this->user),
            'payment'=> PaymentResource::make($this->payment),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
