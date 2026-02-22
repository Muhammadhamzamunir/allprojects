<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PricingGroupPivotResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $pivot = $this->pivot;
        return [
            'default'         => (bool) $this->default,
            'price'           => (float)$pivot->price,
            'inclusive_price' => (float)$pivot->inclusive_price,
            'markup'          => (float)$pivot->markup,
            'margin'          => (float)$pivot->margin,
            'pricing_group_id'=> $this->id,
        ];
    }
}
