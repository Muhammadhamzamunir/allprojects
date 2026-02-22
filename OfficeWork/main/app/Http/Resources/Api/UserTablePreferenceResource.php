<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class UserTablePreferenceResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'table_name' => $this->table_name,
            'user_id' => UserResource::make($this->user),
            'columns' => !is_null($this->columns) ? json_decode($this->columns) : [],
            'favourite_filters' => !is_null($this->favourite_filters) ? json_decode($this->favourite_filters) : [],
            'metadata'=> !is_null($this->metadata) ? json_decode($this->metadata) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
