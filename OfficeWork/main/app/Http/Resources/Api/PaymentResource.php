<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $transaction = $this->transactions->first();
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'status' => $this->status,
            'applied' => $this->applied,
            'total_amount' => $this->total_amount,
            'billing_type' => $this->billing_type,
            'payment_amount' => $this->payment_amount,
            'payment_method' => $this->payment_method,
            'balance_amount' => $this->balance_amount,
            'deposit_amount' => $this->deposit_amount,
            'work_order' => $this->work_order,
            'client' => $this->client,
            'transaction' => is_null($transaction) ? [] : TransactionResource::make($transaction),
            'invoice' => $this->invoice,
            'sale' => SaleResource::make($this->sale),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
