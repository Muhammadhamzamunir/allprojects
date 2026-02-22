<?php

namespace App\Http\Resources\Api;

use App\Models\Admin\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkOrderResource extends JsonResource
{

    public function toArray($request)
    {
        //Todo: change it from this query to relationship in workorder
//        $tasks = Task::where('work_order_id', $this->id)->get();
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'barcode_number' => $this->barcode_number,
            'type' => $this->type,
            'order_type' => OrderTypeResource::make($this->orderType),
            'order_type_id' => OrderTypeResource::make($this->orderType)?->id ?? null,
            'due_date' => $this->due_date,
            'priority' => $this->priority,
            'leave_time'=>$this->leave_time,
            'lead' => LeadResource::make($this->lead),
            'employee' => UserResource::make($this->employee),
            'fault_items' => $this->faultItems,
            'quote' => QuoteResource::make($this->quote),
            'payments' => PaymentResource::collection($this->payments),
            'invoices' => InvoiceResource::collection($this->invoices),
            'balances' => $this->references,
            'estimates' => EstimateResource::collection($this->estimates),
            'notes' => NoteResource::collection($this->notes),
            'dynamic_attributes' => json_decode($this->dynamic_attributes),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
