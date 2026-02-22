<?php

namespace App\Http\Services\Api;

use App\Models\Api\Asset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AssetService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Asset::query();
    }

    /**
     * @return AssetService
     */
    public static function query(): AssetService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $query = self::build();

        if ($request->has('serial_number')) {
            $query->where('serial_number', 'like', '%' . $request->input('serial_number') . '%');
        }

        if ($request->has('client_id')) {
            $clientId = $request->input('client_id');
            $query->where('client_id',  $clientId);
        }

        $query = $query->when($request->filled('query'), function ($query) use ($request) {
            $search = $request->input('query');

            $query->where(function ($q) use ($search) {
                $q->whereHas('fault_items', fn($l) => $l->where('serial_number', 'like', "%{$search}%"))
                    ->orWhereHas('fault_items.location_catalog', fn($l) => $l->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('fault_items.registry', fn($rq) => $rq->whereNameLikeWithParents($search))
                    ->orWhereHas('client.clientable', function ($c) use ($search) {
                        $c->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('client.business', function ($c) use ($search) {
                        $c->where('name', 'like', "%{$search}%");
                    });
            });
        })->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'));
            foreach ($filters as $filter) {
                if (!empty($filter->selected)) {
                    if ($filter->id === 'branches') {
                        $query->whereIn('business_branch_id', $filter->selected);
                    }
                    else{
                        $query->whereIn($filter->id, $filter->selected);
                    }
                }
            }
        });

        $query->with([
            'client.clientable',
            'client.business',
            'fault_items.location_catalog',
            'fault_items.status.status_group',
            'fault_items.workOrder',
        ]);

        if ($request->has('count')) {
            return $query->latest()->paginate((int) $request->input('count') ?? self::$COUNT);
        }

        return $query->get();
    }


    /**
     * @param $data
     * @return Builder|Model
     */
    public function create($data): Model|Builder
    {
       return self::build()->create([
            'client_id' => data_get($data, 'client_id'),
        ]);
    }

    /**
     * @param $data
     * @return Model|Builder
     */
    public function update($data): Model|Builder
    {
        return self::build()->updateOrCreate(['id' => data_get($data, 'id')] ,[
            'client_id' => data_get($data, 'client_id'),
        ]);
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function store($request): mixed
    {
        $asset_data = $request->input('item_or_service.asset');
        $client_id = $request->input('lead.client.id');
        $asset = self::build()->updateOrCreate(['id' => $asset_data['id']], [
            'registry_id' => $asset_data['registry']['id'] ?? null,
            'directories' => json_encode($request->input('item_or_service.directories'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'client_id' => $client_id
        ]);

        return $asset->refresh();
    }


    /**
     * @param $request
     * @param $asset
     * @return Model|Builder
     */
    public static function createORUpdate($request, $asset): Model|Builder
    {
        $asset = self::build()->updateOrCreate(['id' => $request['id']], [
            'serial_number' => $request->input('serial_number'),
            'registry_id' => $request->input('registry_id'),
            'directories' => json_encode($request->input('directories'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'customer_id' => $request->input('customer_id'),
        ]);

        $requestedLocation = $request->input('location');
        $locationId = $requestedLocation['id'] ?? null;
        $existingLocation = $asset->location;
        $newLocation = null;

        if ($existingLocation) {
            $existingLocation->update(['asset_id' => null]);
        }
        if ($locationId) {
            $newLocation = AssetLocationService::build()->findOrFail($locationId);
            $newLocation->update(['asset_id' => $asset->id]);
        }

        $faultItem = $asset->fault_item;
        $workOrder = $faultItem->work_order;
        $faultItem->update(['asset_location_id' => $newLocation?->id]);
        if ($workOrder) {
            $dynamicAttributes = json_decode($workOrder->dynamic_attributes, true) ?? [];

            $dynamicAttributes['assets']['Location'] = $newLocation
                ? $newLocation->toArray()
                : null;

            $workOrder->dynamic_attributes = json_encode($dynamicAttributes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $workOrder->save();
        }


        return $asset->refresh()->load(['fault_item.work_orders.status.status_group']);
    }

}
