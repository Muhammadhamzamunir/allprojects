<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TimesheetResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'clock_in' => $this->clock_in,
            'clock_out' => $this->clock_out,
            'break_start' => $this->break_start,
            'break_end' => $this->break_end,
            'hours_worked' => $this->hours_worked,
            'break_duration' => $this->break_duration,
            'decimal_hours_worked' => $this->decimal_hours_worked,
            'user' => $this->user,
            'business_branch' => $this->business_branch,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

}
