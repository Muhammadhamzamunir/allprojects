<?php

namespace App\Http\Resources\Api;

use App\Http\Services\Api\EmployeeShiftService;
use App\Models\Api\CommissionRule;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $amount_payable = $this->payrolls->whereIn('status', ['unpaid', 'accrued'])->sum('amount');
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'name_prefix' => $this->name_prefix,
            'joining_date' => $this->joining_date,
            'email' => $this->email,
            'phone' => $this->phone,
            'image'=> $this->image,
            'time_zone' => $this->time_zone,
            'is_locked' => $this->is_locked,
            'is_active' => (bool) $this->is_active,
            'amount_payable' => $amount_payable,
            'workorders_count' => $this->workorders_count,
            'employee_shift' => EmployeeShiftService::getTodayEmploymentShift($this),
            'business' => $this->business,
            'created_at' => $this->created_at->inUserTimezone(),
            'updated_at' => $this->updated_at->inUserTimezone(),

            // ✅ Only show role if it's loaded
            'role' => $this->relationLoaded('roles') && $this->roles->isNotEmpty()
                ? RoleResource::make($this->roles->first())
                : null,

            // ✅ Only show commissions_rules if it's loaded
            'commissions_rules' => $this->relationLoaded('commissions_rules') && $this->commissions_rules->isNotEmpty()
                ? CommissionRuleResource::collection($this->commissions_rules)
                : [],

            // ✅ Only show base_salary if it's loaded
            'base_salary' => $this->relationLoaded('base_salary') && $this->base_salary
                ? $this->base_salary
                : null,

            // ✅ Only show base_salary if it's loaded
            'business_branches' => $this->relationLoaded('business_branch_users') && $this->business_branch_users
                ? $this->business_branch_users
                : null,
        ];
    }
}
