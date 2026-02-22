<?php

namespace App\Http\Services\Api;

use App\Models\Admin\Discount;
use App\Models\Admin\Inventory;
use Illuminate\Database\Eloquent\Builder;

class DiscountService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Discount::query();
    }

    /**
     * @return DiscountService
     */
    public static function query(): DiscountService
    {
        return new DiscountService();
    }

    public static function get($request)
    {
        $build = self::build();
        if($request->has('count')){
            return $build->paginate((int) $request->input('count', self::$COUNT));
        }
        return $build->latest()->get();
    }

}
