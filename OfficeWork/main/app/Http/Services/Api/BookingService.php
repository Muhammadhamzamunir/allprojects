<?php

namespace App\Http\Services\Api;

use App\Http\Services\Database\LeadService;
use App\Models\Admin\User;
use App\Models\Api\Accessory;
use App\Models\Api\Booking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Booking::query();
    }

    /**
     * @return BookingService
     */
    public static function query(): BookingService
    {
        return new self();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function get(): Collection|array
    {
        return self::build()->currentBranch()->get();
    }

    public function getAll(Request $request): object
    {
        $queryValue = $request->input('query');

        $build =  $this->build()->whereHas('lead', function ($q) {
            $q->whereDoesntHave('workOrder');
        })->when($request->filled('query'), fn($query) =>
            $query->where('uid', 'like', '%'.$queryValue.'%')
                ->orWhereHas('lead.customer', function ($query) use($request, $queryValue) {
                    $query->where('first_name', 'like', '%'.$queryValue.'%')
                        ->orWhere('last_name', 'like', '%'.$queryValue.'%')
                        ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%'.$queryValue.'%')
                        ->orWhere('email', 'like', '%'.$queryValue.'%')
                        ->orWhere('business_name', 'like', '%'.$queryValue.'%');
                })->orWhere(function($query) use($request, $queryValue) {
                    $query->whereHas('fault_item', function ($subQuery) use($request, $queryValue) {
                        $subQuery->where('task_type', 'like', '%'.$queryValue.'%')
                            ->orWhere('note', 'like', '%'.$queryValue.'%');
                    });
                })
            )->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = $request->get('date_range');
                $dateRangeArray = json_decode($dateRange);
                $query->whereBetween('schedule_date', $dateRangeArray);
            })->when($request->filled('employees'), function($query) use ($request) {
                $employeesIds = json_decode($request->get('employees'));
                if(count($employeesIds) > 0){
                    $query->whereIn('employee_id', $employeesIds);
                }
            })->with(['employee', 'lead.client.clientable']);

        return $build->get();
    }


    /**
     * @param $data
     * @return mixed
     */
    public function store($data): mixed
    {
        DB::transaction(function () use ($data, &$booking)  {
            $client = ClientService::create(data_get($data, 'lead.client'));
            $lead = LeadService::query()->updateOrCreate(['id' => data_get($data, 'lead.id')], array_merge(data_get($data, 'lead'), [
                'status_id' => data_get($data, 'lead.status.id'),
                'client_id' => $client->id
            ]));

            $booking = BookingService::build()->create([
                'schedule_date' => Carbon::parse(data_get($data, 'schedule_date'))->format('Y-m-d H:i:s'),
                'duration' => data_get($data, 'duration'),
                'booking_type' => data_get($data, 'booking_type'),
                'lead_id' =>  $lead->id,
                'employee_id' => data_get($data, 'employee.id'),
                'quote' => data_get($data, 'quote'),
                'note' => data_get($data, 'note'),
                'business_branch_id' => request()->branch,
            ]);
        });

        return $booking->refresh();
    }

    /**
     * @param $data
     * @param $booking
     * @return mixed
     * @throws \Throwable
     */
    public function update($data, $booking): mixed
    {
        DB::transaction(function () use ($data, $booking) {
            $booking->update([
                'schedule_date' => Carbon::parse(data_get($data, 'schedule_date'))->format('Y-m-d H:i:s'),
                'duration' => data_get($data, 'duration'),
                'booking_type' => data_get($data, 'booking_type'),
                'lead_id' =>  data_get($data, 'lead.id'),
                'employee_id' => data_get($data, 'employee.id'),
                'quote' => data_get($data, 'quote'),
                'note' => data_get($data, 'note'),
            ]);
            if ($booking->lead) {
                if (data_get($data, 'lead.status.id')) {
                $booking->lead->update([
                    'status_id' => data_get($data, 'lead.status.id'),
                ]);
            }}
        });
        return $booking->refresh();
    }
}
