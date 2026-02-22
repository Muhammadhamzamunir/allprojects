<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeScheduleShiftResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'start_time' => json_decode($this->start_time),
            'end_time' => json_decode($this->end_time),
            'range' => [json_decode($this->start_time),  json_decode($this->end_time)],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
