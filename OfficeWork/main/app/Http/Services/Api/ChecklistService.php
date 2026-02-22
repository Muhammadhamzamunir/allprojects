<?php

namespace App\Http\Services\Api;

use App\Models\Admin\Checklist;
use App\Models\Admin\ChecklistGroup;
use App\Models\Admin\ChecklistHeader;
use App\Models\Api\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChecklistService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Checklist::query();
    }

    /**
     * @return mixed
     */
    public static function get(): mixed
    {
        return self::build()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$checklist) {
            $checklist = self::build()->create([
                'type' => $request->input('type'),
                'metadata' => json_encode($request->input('groups'))
            ]);
        });

        return $checklist->refresh();
    }


    /**
     * @param $request
     * @param $checklist
     * @return mixed
     */
    public static function update($request, $checklist): mixed
    {
        DB::transaction(function () use ($request, &$checklist) {
            $checklist->update([
                'type' => $request->input('type'),
                'metadata' => json_encode($request->input('groups')),
            ]);
        });

        return $checklist->refresh();
    }
}
