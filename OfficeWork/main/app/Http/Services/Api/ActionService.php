<?php

namespace App\Http\Services\Api;

use App\Models\Api\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ActionService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Action::query();
    }

    /**
     * @return ActionService
     */
    public static function query(): ActionService
    {
        return new self();
    }


    /**
     * @param $request
     * @return array|Collection
     */
    public static function get($request): Collection|array
    {
        return self::build()->when(!is_null($request->input('type')), function ($query) use ($request) {
            $query->where('type', $request->input('type'));
        })->get();
    }

    /**
     * @param $accessories
     * @return void
     */
    public static function create($accessories): void
    {
        foreach ($accessories as $accessory) {
            self::build()->create([
                'name' => $accessory['name']
            ]);
        }
    }
}
