<?php

namespace App\Http\Services\Api;

use App\Models\Api\Asset;
use App\Models\Api\AssetLocation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AssetLocationService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return AssetLocation::query();
    }

    /**
     * @return AssetLocationService
     */
    public static function query(): AssetLocationService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public static function get(): mixed
    {
        return self::build()->currentBranch()->whereNull('asset_id')->select(['id', 'name'])->get();
    }

    /**
     * @param $accessories
     * @return void
     */
    public static function create($accessories): void
    {
        foreach ($accessories as $accessory) {
            self::build()->create([
                'name' => $accessory['name'],
                'business_branch_id' => $accessory['business_branch_id'],
            ]);
        }
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function store($request): mixed
    {
        DB::transaction(function () use ($request, &$asset) {
            $asset_data = $request->input('item_or_service.asset');
            $customer_id = $request->input('lead.customer.id');
            $asset = self::build()->updateOrCreate(['id' => $asset_data['id']], [
                'serial_number' => $asset_data['serial_number'],
                'registry_id' => $asset_data['registry']['id'],
                'directories' => json_encode($request->input('item_or_service.directories'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'customer_id' => $customer_id
            ]);
        });
        return $asset->refresh();
    }
}
