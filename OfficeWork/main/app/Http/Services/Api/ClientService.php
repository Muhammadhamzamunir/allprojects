<?php

namespace App\Http\Services\Api;

use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\LeadService;
use App\Http\Services\Database\VendorService;
use App\Models\Api\Client;
use App\Models\Api\ClientBusiness;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ClientService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Client::query();
    }

    public static function query(): ClientService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($data): mixed
    {
        $build = self::build()->with([
            'business',
            'leads.status.status_group',
            'leads.employee',
        ]);

        $type = data_get($data, 'type') ? json_decode(data_get($data, 'type'), true) : null;

        $build->when($type, function($query) use ($data, $type) {
            $query->whereIn('type',$type);
        })->when(!empty(data_get($data, 'query')), function($query) use ($data) {
            $searchTerm = data_get($data, 'query');
            $query->whereHas('clientable', function($q) use ($searchTerm) {
                $q->where('first_name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('last_name', 'like', '%'.$searchTerm.'%')
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$searchTerm.'%'])
                    ->orWhere('email', 'like', '%'.$searchTerm.'%')
                    ->orWhere('phone', 'like', '%'.$searchTerm.'%');
            })->orWhereHas('business', function($q) use ($searchTerm) {
                $q->where('name', 'like', '%'.$searchTerm.'%');
            });
        })->when(!empty(json_decode(data_get($data, 'date_range'))), function($query) use ($data) {
            $dateRange = json_decode(data_get($data, 'date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when(!empty(data_get($data, 'filters')), function($query) use ($data) {
            $filters = json_decode(data_get($data, 'filters'), true);
            foreach ($filters as $filter) {
                if(!empty($filter['selected'])){
                    $query->whereIn($filter['id'], $filter['selected']);
                }
            }
        })->latest();

        $count = (int) data_get($data, 'count');
        $type = data_get($data, 'paginate_type') ?? 'page';

        if ($type === 'cursor') {
            return $build->cursorPaginate($count);
        }

        return $build->paginate($count);
    }

    public static function getBusinesses($data): CursorPaginator
    {
        $query = data_get($data, 'query');
        $perPage = 10;
        $result = ClientBusiness::query()->orderBy('id', 'desc');
        if ($query) {
            $result = ClientBusiness::query()->where('name', 'like', "%$query%");
        }

        return $result->cursorPaginate($perPage);
    }

    /**
     * @param $data
     * @return mixed
     * @throws \Throwable
     */
    public static function create($data): mixed
    {
        DB::transaction(function() use (&$client, $data)  {

            $clientBusiness = null;
            if (!is_null(data_get($data, 'business.name'))) {
                $clientBusiness = ClientBusiness::query()->updateOrCreate(['id' => data_get($data, 'business.id')],[
                    'name' => data_get($data, 'business.name') ?? '',
                ]);
            }
            match (data_get($data, 'type')) {
                'supplier' => $clientable = VendorService::build()->updateOrCreate(['id' => data_get($data, 'clientable.id')], data_get($data, 'clientable')),
                'customer' => $clientable = CustomerService::build()->updateOrCreate(['id' => data_get($data, 'clientable.id')], data_get($data, 'clientable')),
                default => null,
            };

            $client = self::build()->updateOrCreate(['id' => data_get($data, 'id')], [
                'type' => $data['type'],
                'clientable_id' => $clientable->id,
                'clientable_type' => $clientable->getMorphClass(),
                'client_business_id' => $clientBusiness->id ?? null,
            ]);

            if(data_get($data, 'lead')){
               LeadService::query()->updateOrCreate(['id' => data_get($data, 'lead.id')], array_merge(data_get($data, 'lead'), [
                    'status_id' => data_get($data, 'lead.status.id'),
                    'client_id' => $client->id
                ]));
            }
        });

        return $client->fresh([
            'clientable',
            'business',
        ]);
    }

    /**
     * @param $data
     * @param $client
     * @return mixed
     * @throws \Throwable
     */
    public static function update($data, $client): mixed
    {
        DB::transaction(function() use ($data, $client)  {

            $clientBusiness = null;
            if (!is_null(data_get($data, 'business'))) {
                $clientBusiness = ClientBusiness::query()->updateOrCreate(['id' => data_get($data, 'business.id')],[
                    'name' => data_get($data, 'business.name') ?? '',
                ]);
            }

            $client->clientable->update($data['clientable']);
            $client->update([
                'type' => $data['type'] ?? $client->type,
                'client_business_id' => $clientBusiness->id ?? null,
            ]);
        });

        return $client->fresh([
            'clientable',
            'business',
        ]);
    }

}
