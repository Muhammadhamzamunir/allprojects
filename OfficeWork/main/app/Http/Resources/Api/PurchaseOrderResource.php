<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'status' => $this->status,
            'type' => $this->type,
            'reference_number' => $this->reference_number,
            'due_date' => $this->due_date,
            'ordered_date' => $this->ordered_date,
            'receive_date' => $this->receive_date,
            'tracking_number' => $this->tracking_number,
            'shipping_via' => $this->shipping_via,
            'ship_to' => $this->ship_to,
            'subtotal' =>$this->subtotal,
            'shipping' => $this->shipping,
            'others' => $this->others,
            'total' => $this->total,
            'vendor_note' => $this->vendor_note,
            'vendor_id' => $this->vendor_id,
            'payment_status' => $this->payment_status,
            'created_by' => UserResource::make($this->createdBy),
            'purchase_order_item' => PurchaseOrderItemResource::collection($this->purchase_order_item),
            'grn_purchase_order_items' => GRNPurchaseOrderItemResource::collection($this->grnPurchaseOrderItems),
            'expenses' => $this->references,
            'vendor' => VendorResource::make($this->vendor),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
