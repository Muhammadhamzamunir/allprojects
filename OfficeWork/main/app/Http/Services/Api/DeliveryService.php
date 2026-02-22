<?php

namespace App\Http\Services\Api;

use App\Models\Admin\Delivery;
use App\Models\Admin\Discount;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DeliveryService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Delivery::query();
    }

    /**
     * @return DeliveryService
     */
    public static function query(): DeliveryService
    {
        return new self();
    }

    /**
     * @param $request
     * @return Builder|Model
     */
    public function updateOrCreate($request): Model|Builder
    {
        $delivery = $this->build()->updateOrCreate(['id' => $request->input('delivery.id')],[
            'type' => $request->input('delivery.type'),
            'courier_type' => $request->input('delivery.courier_type'),
            'is_same_as_secondary_address' => $request->input('delivery.is_same_as_secondary_address'),
            'secondary_address' => $request->input('delivery.secondary_address'),
            'business_branch_id' => $request->branch,

        ]);

        return $delivery->refresh();
    }
}
