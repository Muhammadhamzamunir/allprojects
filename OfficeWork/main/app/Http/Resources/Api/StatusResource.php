<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class StatusResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $with = json_decode($request->input('with'), true) ?? [];
        return [
            'id' => $this->id,
            'name' => $this->name,
            'default' => (bool) $this->default,
            'is_visible' => (bool) $this->is_visible,
            'status_group_id' => $this->status_group_id,
            'status_group' => $this->status_group,
            'fault_items' => $this->when(
                in_array('statuses.fault_items', $with),
                fn () => $this->fault_items,
            ),
            'fault_items_pagination' => $this->fault_items_pagination,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
