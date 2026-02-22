<?php

namespace App\Http\Services\Api;

use App\Http\Services\Api\AssetLocationService;
use App\Http\Services\Api\AssetService;
use App\Models\Admin\FaultItem;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class FaultItemService
{

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return FaultItem::query();
    }

    /**
     * @return FaultItemService
     */
    public static function query(): FaultItemService
    {
        return new self();
    }

    /**
     * @param $id
     * @return Builder|Builder[]|Collection|Model|null
     */
    public function getFaultItem($id): Model|Collection|Builder|array|null
    {
       return $this->build()->find($id);
    }

    /**
     * @param $data
     * @return CursorPaginator
     */
    public function get($data): CursorPaginator
    {
        $query = self::build()->whereNotNull('serial_number');

        if (isset($data['query'])) {
            $query->where('serial_number', 'like', '%' . $data['query'] . '%')
                ->orWhereHas('registry', fn($rq) => $rq->whereNameLikeWithParents($data['query']));
        }

        if (isset($data['client_id'])) {
            $query->where('client_id', $data['client_id']);
        }

        $query->whereIn('id', function ($sub) {
            $sub->selectRaw('MAX(id)')
                ->from('fault_items')
                ->groupBy('serial_number');
        });

        $query->select(['id', 'registry_id', 'serial_number','asset_id', 'client_id', 'catalog_id', 'work_order_id', 'created_at', 'updated_at']);

        $query->with([
            'location_catalog',
            'status.status_group',
            'registry',
            'asset.client.clientable.business',
            'client.clientable',
            'client.business',
            'sameSerialFaultItems.status',
            'sameSerialFaultItems.workOrder',
        ]);

        return $query->latest()->cursorPaginate(10);
    }

    /**
     * @param $data
     * @return mixed
     * @throws \Throwable
     */
    public function create($data): mixed
    {
        DB::transaction(function() use ($data, &$faultItem)  {
            $asset = null;
            if(data_get($data, 'add_to_asset')){
                $asset = AssetService::query()->create($data);
            }

            if (!$statusId = data_get($data, 'status_id')) {
                $statusId = StatusService::build()->whereHas('status_group', function ($query) {
                    $query->where('groupable_type', 'work_order');
                })->first()?->id;
            }

            $faultItem = self::build()->create([
                'asset_id' => $asset?->id,
                'client_id' => data_get($data, 'client_id') ?? $asset?->client_id,
                'status_id' => $statusId,
                'employee_id' => data_get($data, 'employee_id'),
                'schedule_date' => data_get($data, 'schedule_date'),
                'duration' => data_get($data, 'duration'),
                'checklist' => data_get($data, 'checklist'),
                'tasks' => data_get($data, 'tasks'),
                'registry_id' => data_get($data, 'registry_id'),
                'serial_number' => data_get($data, 'serial_number'),
                'dynamic_attributes' => data_get($data, 'dynamic_attributes'),
                'catalog_id' => data_get($data, 'dynamic_attributes.assets.Location.0', null),
                'work_order_id' => data_get($data, 'work_order_id'),
                'other_breadcrumbs' => data_get($data, 'other_breadcrumbs'),
            ]);
         });
         return $faultItem->refresh();
    }

    /**
     * @param $data
     * @param $faultItem
     * @return mixed
     * @throws \Throwable
     */
    public function update($data, $faultItem): mixed
    {
        DB::transaction(function() use ($data, $faultItem)  {
            $asset = null;
            if(data_get($data, 'add_to_asset')){
               $asset = AssetService::query()->update(
                    (data_get($data, 'asset') ?? [] )+ ['client_id' => data_get($data, 'client_id')]
                );
            }

            $updateData = [
                'asset_id' => $asset?->id,
                'registry_id' => data_get($data, 'registry_id'),
                'serial_number' => data_get($data, 'serial_number'),
                'dynamic_attributes' => data_get($data, 'dynamic_attributes'),
                'catalog_id' => data_get($data, 'dynamic_attributes.assets.Location.0', null),
                'other_breadcrumbs' => data_get($data, 'other_breadcrumbs'),
            ];

            if (array_key_exists('client_id', $data)) {
                $updateData['client_id'] = data_get($data, 'client_id');
            }
            

            $faultItem->update($updateData);
        });

        return $faultItem->refresh();
    }

    public function extrasUpdate($data, $faultItem)
    {
        DB::transaction(function() use ($data, $faultItem) {
            $updatable = collect([
                'status_id',
                'schedule_date',
                'duration',
                'employee_id',
                'checklist',
                'dynamic_attributes',
                'tasks',
                'note',
                'client_id'

            ])->filter(fn ($key) => array_key_exists($key, $data))
                ->mapWithKeys(fn ($key) => [$key => $data[$key]]);

            if ($updatable->isNotEmpty()) {
                $faultItem->update($updatable->toArray());
            }
        });

       return $faultItem->refresh();
    }

    /**
     * @param $faultItem
     * @return bool
     * @throws \Throwable
     */
    public function delete($faultItem): bool
    {
        DB::transaction(function() use ($faultItem)  {
            if ($faultItem->asset) {
                $faultItem->asset()->delete();
            }
            $faultItem->workOrder()->detach();
            $faultItem->delete();
        });
        return true;
    }
}
