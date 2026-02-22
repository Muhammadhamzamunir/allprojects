<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BalanceSheetResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $balanceable = $this['balanceable'];

        return [
            'client' => $balanceable->client,
            'payable' => min($this['payable'], 0),
            'receivable' => max($this['receivable'], 0),
            'total_balance' => $this['total_balance'],
        ];
    }
}
