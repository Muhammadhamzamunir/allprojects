<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomFormResource extends JsonResource
{
    /**
     * @return array{id: mixed, custom_form_name: mixed, custom_form_type: mixed, dynamic_attributes: mixed}
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'custom_form_name' => $this->custom_form_name,
            'order_Type' => $this->orderType,
            'dynamic_attributes' => json_decode($this->dynamic_attributes),
        ];
    }
}
