<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistryResource extends JsonResource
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
            'registry_type' => $this->registry_type,
            'type' => $this->type,
            'image' => json_decode($this->image),
            'parent_id' => $this->parent_id,
            'catalog_item' => $this->catalog_item,
            'children' => $this->whenLoaded('children', function () {
                return RegistryResource::collection($this->children);
            }),
            'has_children' => $this->children()->exists(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
