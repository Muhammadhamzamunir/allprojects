<?php

namespace App\Http\Services\Api;

use App\Models\Api\UserTablePreference;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class UserTablePreferenceService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return UserTablePreference::query();
    }

    /**
     * @return UserTablePreferenceService
     */
    public static function query(): UserTablePreferenceService
    {
        return new self();
    }

    /**
     * @param $table
     * @return Model|null
     */
    public static function get($table): Model|null
    {
        return self::build()->where('table_name', '=', $table)->first();
    }

    /**
     * @param $preferences
     * @return Model
     */
    public static function create($preferences): Model
    {
        return self::build()->updateOrCreate(['table_name' => $preferences['table_name']],
            [
                'columns' => json_encode($preferences['columns']),
                'favourite_filters' => array_key_exists('favourite_filters', $preferences) ? json_encode($preferences['favourite_filters']) : null ,
                'metadata' => array_key_exists('metadata', $preferences) ? json_encode($preferences['metadata']) : null,
            ]
        );
    }

    /**
     * @param $preferences
     * @return Model|Builder
     */
    public static function storeMetadata($preferences): Model|Builder
    {
        return self::build()->updateOrCreate(['table_name' => $preferences['table_name']],
            [
                'metadata' => json_encode($preferences['metadata']),
            ]
        );
    }
}
