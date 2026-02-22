<?php

namespace App\Http\Services\Api;

use App\Models\Admin\StatusGroup;
use App\Models\Api\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatusService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Status::query();
    }

    /**
     * @param $name
     * @param $groupable_type
     * @return Model|Builder
     */
    public static function find($groupable_type, $name = ''): Model|Builder
    {
        return self::build()->when(!empty($name), function ($query) use ($name){
                                $query->where('name', $name);
                            })->whereHas('status_group', function (Builder $builder) use ($groupable_type) {
                                $builder->where('groupable_type', $groupable_type);
                            })->firstOrFail();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$status) {
            $status = self::build()->create($data);
        });
        return $status->refresh();
    }

    /**
     * @param $data
     * @param $status
     * @return mixed
     */
    public static function update($data, $status): mixed
    {
        DB::transaction(function () use ($data, $status) {
            $status->update($data);
        });
        return $status->refresh();
    }
}
