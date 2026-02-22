<?php

namespace App\Http\Services\Api;

use App\Models\Api\RMA;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RMAService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return RMA::query();
    }

    /**
     * @return RMAService
     */
    public static function query(): RMAService
    {
        return new self();
    }

    /**
     * @param $request
     * @return LengthAwarePaginator
     */
    public static function get($request): LengthAwarePaginator
    {
        $queryValue = $request->input('query');

        $build = self::build()
            ->when($request->filled('query'), fn($query) =>
            $query->where('uid', 'like', '%'.$queryValue.'%')
                ->orWhere('status', 'like', '%'.$queryValue.'%')
                ->orWhere('qty', 'like', '%'.$queryValue.'%')
                ->orWhere('reason', 'like', '%'.$queryValue.'%')
                ->orWhereHas('inventoryItem.inventory', function ($query) use($request, $queryValue) {
                    $query->where('name', 'like', '%'.$queryValue.'%');
                }))->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = $request->get('date_range');
                $dateRangeArray = json_decode($dateRange);
                $query->whereBetween('created_at', $dateRangeArray);
            })->when($request->filled('filters'), function($query) use ($request) {
                $filters = json_decode($request->get('filters'));
                foreach ($filters as $filter){
                    if(!empty($filter->selected)){
                        $query->whereIn($filter->id, $filter->selected);
                    }
                }
            });
        return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$r_m_a) {
            $r_m_a = self::build()->create($data);
        });
        return $r_m_a->refresh();
    }
}
