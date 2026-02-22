<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'barcode_number'=> $this->barcode_number,
            'payment_link'=> $this->payment_link,
            'invoice_amount' => $this->invoice_amount,
            'status'  => StatusResource::make($this->status),
            'work_order' => $this->work_order?->load('payments'),
            'sale'  => $this->sale,
            'reference_no'=> $this->work_order?->uid ?? $this->sale?->uid,
            'business_branch'=> BusinessBranchResource::make($this->businessBranch),
            'created_at' => $this->created_at,
            'updated_at'=> $this->updated_at,
        ];
    }
}
