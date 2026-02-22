<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CommissionRuleResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'metadata' => $this->metadata,
            'amount' => $this->amount,
            'type' => $this->type,
            'commission_type' => $this->commission_type,
            'cancel_when_deleted' => (bool) $this->cancel_when_deleted,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
