<?php

namespace App\Http\Services\Api;

use App\Models\Api\OrderType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderTypeService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return OrderType::query();
    }

    /**
     * @return OrderTypeService
     */
    public static function query(): OrderTypeService
    {
        return new self();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function get(): Collection|array
    {
        return self::build()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$orderType) {
            $orderType = self::build()->create($request->validated());
        });

        return $orderType->refresh();
    }

    /**
     * @param $request
     * @param mixed $orderType
     * @return mixed
     */
    public static function update($request, mixed $orderType): mixed
    {
        DB::transaction(function () use ($request, &$orderType) {
            $orderType->update($request->validated());
        });

        return $orderType->refresh();
    }
}
