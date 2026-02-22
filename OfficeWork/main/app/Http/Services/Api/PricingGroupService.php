<?php

namespace App\Http\Services\Api;

use App\Models\Api\PricingGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PricingGroupService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return PricingGroup::query();
    }

    /**
     * @param $request
     * @return Collection|array
     */
    public static function get($request): \Illuminate\Database\Eloquent\Collection|array
    {
        $build = self::query();
        return $build->latest()->get();
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Throwable
     */
    public static function create(array $data): mixed
    {
        DB::transaction(function () use ($data, &$pricingGroup) {
            $build = self::query();
            if (isset($data['default']) && $data['default']) {
                $build->update(['default' => false]);
            }
            $pricingGroup = $build->create($data);
        });
        return $pricingGroup->refresh();
    }

    /**
     * @param PricingGroup $pricingGroup
     * @param array $data
     * @return PricingGroup
     * @throws \Throwable
     */
    public static function update(PricingGroup $pricingGroup, array $data): PricingGroup
    {
        DB::transaction(function () use ($pricingGroup, $data) {
            if (isset($data['default']) && $data['default']) {
                self::query()
                    ->where('id', '!=', $pricingGroup->id)
                    ->update(['default' => false]);
            }
            $pricingGroup->update($data);
        });

        return $pricingGroup;
    }

    /**
     * @param PricingGroup $pricingGroup
     * @return bool|null
     * @throws \Throwable
     */
    public static function delete(PricingGroup $pricingGroup): ?bool
    {
        DB::transaction(function () use ($pricingGroup) {
            if ($pricingGroup->default) {
                $replacement =   self::query()->where('id', '!=', $pricingGroup->id)
                    ->where('business_branch_id', $pricingGroup->business_branch_id)
                    ->first();

                if ($replacement) {
                    $replacement->default = true;
                    $replacement->save();
                }
            }
        });

        return $pricingGroup->delete();
    }

}
