<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class StatusGroupResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'color' => $this->color,
            'default' => $this->default,
            'groupable_type' => $this->groupable_type,
            'statuses' => StatusResource::collection($this->statuses),
            'business' => $this->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
