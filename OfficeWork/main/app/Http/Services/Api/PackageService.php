<?php

namespace App\Http\Services\Api;

use App\Models\Api\Package;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class PackageService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Package::query();
    }

    /**
     * @return PackageService
     */
    public static function query(): PackageService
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
}
