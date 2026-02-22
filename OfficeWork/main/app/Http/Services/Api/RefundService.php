<?php

namespace App\Http\Services\Api;

use App\Models\Api\Refund;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Refund::query();
    }

    /**
     * @return RefundService
     */
    public static function query(): RefundService
    {
        return new self();
    }

    public static function get($request)
    {
        $build = self::build();

//        $build->when($request->filled('query'), function($query) use ($request) {
//            $searchTerm = $request->input('query');
//            $query->where(function($q) use ($searchTerm) {
//                $q->orWhereRaw("LOWER(JSON_UNQUOTE(note->'$.action')) like ?", ['%' . strtolower($searchTerm) . '%'])
//                    ->orWhereRaw("LOWER(JSON_UNQUOTE(note->'$.description')) like ?", ['%' . strtolower($searchTerm) . '%'])
//                    ->orWhereRaw("LOWER(JSON_UNQUOTE(note->'$.payment_method')) like ?", ['%' . strtolower($searchTerm) . '%']);
//            });
//        })->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
//            $dateRange = json_decode($request->get('date_range'), true);
//            if (count($dateRange) == 2) {
//                $query->whereBetween('created_at', $dateRange);
//            }
//        })->when($request->filled('filters'), function ($query) use ($request) {
//            $filters = json_decode($request->get('filters'), true);
//            $query->where(function($q) use ($filters) {
//                foreach ($filters as $filter) {
//                    if (!empty($filter['selected'])) {
//                        if ($filter['id'] === 'branches') {
//                            // Handle branches filter separately for business_branch_id column
//                            $q->whereIn('business_branch_id', (array) $filter['selected']);
//                        } else {
//                            // Group all selected values for this filter field (JSON metadata)
//                            $q->where(function ($subQuery) use ($filter) {
//                                foreach ($filter['selected'] as $selectedValue) {
//                                    $subQuery->orWhereRaw(
//                                        "LOWER(JSON_UNQUOTE(metadata->'$.{$filter['id']}')) LIKE ?",
//                                        ['%' . strtolower($selectedValue) . '%']
//                                    );
//                                }
//                            });
//                        }
//                    }
//                }
//            });
//        });

        return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$refund) {
            $refund = self::build()->create($data);
        });
        return $refund->refresh();
    }
}
