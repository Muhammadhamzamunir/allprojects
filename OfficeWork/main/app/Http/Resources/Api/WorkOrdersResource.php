<?php

namespace App\Http\Resources\Api;

use App\Models\Admin\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkOrdersResource extends JsonResource
{

    public function toArray($request)
    {
        $asset = $this->fault_item?->asset;
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'barcode_number' => $this->barcode_number,
            'type' => $this->type,
            'status' => StatusResource::make($this->status),
            'order_type' => OrderTypeResource::make($this->orderType),
            'due_date' => $this->due_date,
            'schedule_date' => $this->schedule_date,
            'priority' => $this->priority,
            'duration' => !is_null($this->duration) ? json_decode($this->duration) : null,
            'note' => $this->note,
            'timer_status' => $this->timer_status,
            'lead' => $this->lead,
            'employee' => $this->employee,
            'item_or_service' =>[
                'asset' => $asset ? [
                    'id' => $asset->id,
                    'reference' => $asset->fault_item,
                    'registry' => RegistryResource::make($asset->registry),
                    'directories' => json_decode($asset->directories),
                ] : null,
            'service' => $this->fault_item?->service,
            'directories' => json_decode($this->fault_item?->directories) ?? [],
            'location' => $this->fault_item?->location_catalog,
            'serial_number' => $this->fault_item?->serial_number,
            'dynamic_attributes' => json_decode($this->fault_item?->dynamic_attributes),
            ],
            'quote' => $this->quote?->only(['total']),
            'payments' => $this->payments,
            'invoices' => InvoiceResource::collection($this->invoices),
            'balances' => $this->references,
            'dynamic_attributes' => json_decode($this->dynamic_attributes),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
