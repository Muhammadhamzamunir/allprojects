<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\CustomerBusiness;
use App\Models\Api\Registry;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CustomerBusinessService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return CustomerBusiness::query();
    }

    /**
     * @return CustomerBusinessService
     */
    public static function query(): CustomerBusinessService
    {
        return new self();
    }


    /**
     * @param $request
     * @return CursorPaginator
     */
    public static function get($request): CursorPaginator
    {
        $query = $request->input('query');
        $perPage = 10;
        $result = self::build()->orderBy('id', 'desc');
        if ($query) {
           $result = self::build()->where('name', 'like', "%$query%");
        }

        return $result->cursorPaginate($perPage);
    }

    /**
     * @param $data
     * @return void
     */
    public static function create($data): void
    {
    }
}
