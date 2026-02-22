<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseSalaryResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'salary_type' => $this->salary_type,
            'starting_date' => $this->starting_date,
            'base_salary' => $this->base_salary,
            'allowed_overtime' => (bool) $this->allowed_overtime,
            'overtime_hourly_rate' => $this->overtime_hourly_rate,
            'description' => $this->description,
            'employee_id' => $this->employee_id,
            'employee' => UserResource::make($this->employee),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
