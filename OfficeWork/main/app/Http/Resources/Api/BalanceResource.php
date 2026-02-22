<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BalanceResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'paid' => $this->paid,
            'balanceable' => $this->balanceable,
            'referenceable' => $this->referenceable,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
