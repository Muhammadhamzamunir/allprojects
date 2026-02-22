<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\BaseSalary;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BaseSalaryService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return BaseSalary::query();
    }

    /**
     * @return BaseSalaryService
     */
    public static function query(): BaseSalaryService
    {
        return new self();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function get($request): Collection|array
    {
        return self::build()->where('employee_id', $request->input('employee_id'))->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$baseSalary) {
            $baseSalary = self::build()->create($request->validated());
        });

        return $baseSalary->refresh();
    }

    /**
     * @param $request
     * @param $baseSalary
     * @return mixed
     */
    public static function update($request, $baseSalary): mixed
    {
        DB::transaction(function () use ($request, $baseSalary) {
            $baseSalary->update($request->validated());
        });

        return $baseSalary->refresh();
    }
}
