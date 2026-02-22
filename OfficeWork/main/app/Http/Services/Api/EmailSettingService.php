<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\EmailSetting;
use App\Models\Api\Registry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EmailSettingService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return EmailSetting::query();
    }

    /**
     * @return EmailSettingService
     */
    public static function query(): EmailSettingService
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
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$setting) {
            $setting = self::build()->create($data);
        });

        return $setting->refresh();
    }

    /**
     * @param $setting
     * @param $data
     * @return mixed
     */
    public static function update($setting, $data): mixed
    {
        DB::transaction(function () use ($data, $setting) {
            $setting->update($data);
        });

        return $setting->refresh();
    }
}
