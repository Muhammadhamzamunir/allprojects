<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\EntityEventMapping;
use App\Models\Api\Registry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EntityEventMappingService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return EntityEventMapping::query();
    }

    /**
     * @return EntityEventMappingService
     */
    public static function query(): EntityEventMappingService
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
       DB::transaction(function () use ($data, &$mapping) {
           $mapping = self::build()->create($data);
       });
       return $mapping->refresh();
    }

    /**
     * @param $data
     * @param $mapping
     * @return mixed
     */
    public static function update($data, $mapping): mixed
    {
       DB::transaction(function () use ($data, $mapping) {
           $mapping->update($data);
       });
       return $mapping->refresh();
    }
}
