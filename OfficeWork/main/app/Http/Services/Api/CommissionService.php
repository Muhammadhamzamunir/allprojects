<?php

namespace App\Http\Services\Api;

use App\Models\Api\Commission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CommissionService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Commission::query();
    }

    /**
     * @return CommissionService
     */
    public static function query(): CommissionService
    {
        return new self();
    }

    /**
     * @return Collection|array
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
       DB::transaction(function () use ($request, &$commission) {
           $commission = self::build()->create($request);
       });
       return $commission->refresh();
    }

    /**
     * @param $request
     * @param $commission
     * @return mixed
     */
    public static function update($request, $commission): mixed
    {
        DB::transaction(function () use ($request, $commission) {
            $commission->update($request->all());
        });

        return $commission->refresh();
    }

    public static function applyCommission($request, $employee){

    }
}
