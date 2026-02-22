<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class PayrollCollectionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $stats = $this->resource['stats'] ?? [];
        $data = $this->resource['data'] ?? collect();

        if (!$data instanceof Collection) {
            $data = collect($data);
        }

        return [
            'stats' => $stats,
            'data' => PayrollResource::collection($data),
        ];
    }
}

