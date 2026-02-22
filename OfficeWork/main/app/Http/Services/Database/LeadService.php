<?php

namespace App\Http\Services\Database;

use App\Events\Api\NewNotification;
use App\Http\Services\Api\ClientService;
use App\Http\Services\Api\CustomerBusinessService;
use App\Models\Admin\User;
use App\Models\Api\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Http\Services\Api\ClientBusinessService;
use App\Models\Api\ClientBusiness;

class LeadService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return Lead::query();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $build = self::query()->with([
            'status.status_group',
            'client.clientable',
            'client.business',
            'employee'
        ]);

        $build->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        });

        $build->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            if (is_array($filters)) {
                $query->where(function ($query) use ($filters) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'status') {
                                $query->whereHas('status', function ($q) use ($filter) {
                                    $q->whereIn('name', $filter['selected']);
                                });
                            } elseif ($filter['id'] === 'branches') {
                                $query->whereIn('business_branch_id', $filter['selected']);
                            } else {
                                $query->whereIn($filter['id'], $filter['selected']);
                            }
                        }
                    }
                });
            }
        });

        $build->when($request->filled('query'), function ($query) use ($request) {
            $query->where(function ($query) use ($request) {
                $query->where('uid', 'like', '%' . $request->input('query') . '%')
                    ->orWhere('source', 'like', '%' . $request->input('query') . '%')
                    ->orWhere('note', 'like', '%' . $request->input('query') . '%')
                    ->orWhereHas('client.clientable', function ($query) use ($request) {
                        $query->where('first_name', 'like', '%' . $request->input('query') . '%')
                            ->orWhere('last_name', 'like', '%' . $request->input('query') . '%')
                            ->orWhere('phone', 'like', '%' . $request->input('query') . '%')
                            ->orWhere('email', 'like', '%' . $request->input('query') . '%');
                    })->orWhereHas('client.business', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('query') . '%');
                    })
                    ->orWhereHas('status', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('query') . '%');
                    })
                    ->orWhereHas('employee', function ($query) use ($request) {
                        $query->where('first_name', 'like', '%' . $request->input('query') . '%')
                            ->orWhere('last_name', 'like', '%' . $request->input('query') . '%');
                    });
            });
        });

        return (object)[
            'all' => $build->clone()->get(),
            'pagination' => $build->latest()->paginate((int)$request->input('count') ?? self::$COUNT)
        ];
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$lead) {
            $data = array_merge($request->validated(), [
                'status_id' => $request->input('status.id'),
                'employee_id' => $request->input('employee.id')
            ]);

            $client = ClientService::create(data_get($data, 'client', []));

            $lead =  self::query()->create(array_merge($data, [
                'client_id' => $client->id
            ]));

//            event(new NewNotification($lead, [
//                'title' => 'New Lead',
//                'content' => "New <b>Lead #{$lead->uid}</b> has been created.",
//                'icon' => null,
//                'image' => null
//            ]));
        });

        return $lead->fresh([
            'status',
            'client.clientable',
            'client.business',
            'employee',
        ]);
    }

    /**
     * @param $request
     * @return Builder|Model|null
     */
    public static function updateOrCreate($data): Model|Builder|null
    {
        if(empty($data)) return null;
        $client = CustomerService::query()->updateOrCreate(['id' => data_get($data, 'lead.client.id')], array_merge($data['client']));
        $data = array_merge($data, [
            'status_id' => $data['status']['id'],
            'client_id' => $client->id
        ]);
        self::handleBusiness($client, $data['client']['business']['name'] ?? $data['client']['business_name'] ?? '');
        return self::query()->updateOrCreate([ 'id' => $data['id']], $data);
    }

    /**
     * @param array $data
     * @param $lead
     * @return mixed
     * @throws \Throwable
     */
    public static function update(array $data, $lead): mixed
    {
        $lead->update($data);
        if (isset($data['client']) && is_array($data['client'])) {
            ClientService::update($data['client'], $lead->client);
        }
        return $lead->fresh([
            'status',
            'client.clientable',
            'client.business',
            'employee',
        ]);
    }


    /**
     * @param $lead
     * @return void
     */
    public function deleteCustomer($lead): void
    {
        $lead->delete();
    }
        /**
     * @param $customer
     * @param string $businessName
     * @return void
     */
    protected static function handleBusiness($customer, string $businessName): void
    {
        $business = ClientBusiness::query()->updateOrCreate(['name' => $businessName], ['name' => $businessName]);
        $customer->update([
            'client_business_id' => $business->id,
        ]);
    }
}

