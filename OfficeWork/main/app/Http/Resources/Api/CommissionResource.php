<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CommissionResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'employee' => $this->employee_id,
            'commission_rule' => $this->commission_rule,
            'reference' => $this->resolveReference(),
            'commissionable' => $this->formatCommissionable(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Resolve the reference identifier for the commissionable model.
     *
     * @return string|null
     */
    public function resolveReference(): ?string
    {
        $commissionable = $this->commissionable;

        if (!$commissionable) {
            return null;
        }

        if ($commissionable instanceof \App\Models\Admin\Sale) {
            return $commissionable->uid ?? null;
        }

        if ($commissionable instanceof \App\Models\Admin\FaultItem) {
            return $commissionable->workOrder?->uid ?? null;
        }

        return null;
    }

    /**
     * Shape the commissionable resource for frontend consumption.
     *
     * @return array|null
     */
    protected function formatCommissionable(): ?array
    {
        $commissionable = $this->commissionable;

        if (!$commissionable) {
            return null;
        }

        $type = class_basename($commissionable);

        $payload = [
            'id' => $commissionable->id ?? null,
            'type' => $type,
        ];

        if ($type === 'FaultItem') {
            $payload['work_order'] = [
                'id' => $commissionable->workOrder?->id,
                'uid' => $commissionable->workOrder?->uid,
            ];
        }

        if ($type === 'Sale') {
            $payload['uid'] = $commissionable->uid ?? null;
        }

        return $payload;
    }
}
