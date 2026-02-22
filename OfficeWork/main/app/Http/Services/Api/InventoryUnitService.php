<?php

namespace App\Http\Services\Api;

use App\Models\Api\AssetLocation;
use App\Models\Api\InventoryUnit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class InventoryUnitService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return InventoryUnit::query();
    }

    /**
     * @return InventoryUnitService
     */
    public static function query(): InventoryUnitService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public static function get(): mixed
    {
        return self::build()->get();
    }

    /**
     * @param $data
     * @return void
     */
    public static function create($data): void
    {
        foreach ($data as $unit) {
            self::build()->create([
                'name' => $unit['name'],
            ]);
        }
    }
}
