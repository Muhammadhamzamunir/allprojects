<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ChecklistResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'groups' => json_decode($this->metadata),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
