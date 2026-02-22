<?php

namespace App\Http\Services\Api;

use App\Models\Api\Action;
use App\Models\Api\PaymentMethod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PaymentMethodService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return PaymentMethod::query();
    }

    /**
     * @return PaymentMethodService
     */
    public static function query(): PaymentMethodService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public static function get()
    {
        return self::build()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$paymentMethod) {
          $paymentMethod = self::build()->create([
              'name' => $request->input('name'),
              'active' => $request->input('active'),
              'short_name' => $request->input('short_name'),
              'code' => $request->input('code'),
              'business_branch_id' => $request->input('branch'),
          ]);
        });

        return $paymentMethod->refresh();
    }

    /**
     * @param $request
     * @param $paymentMethod
     * @return mixed
     */
    public static function update($request, $paymentMethod): mixed
    {
        DB::transaction(function () use ($request, $paymentMethod) {
           $paymentMethod->update([
              'name' => $request->input('name'),
              'active' => $request->input('active'),
              'short_name' => $request->input('short_name'),
              'code' => $request->input('code'),
          ]);
        });

        return $paymentMethod->refresh();
    }
}
