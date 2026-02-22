<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Resources\Api\EventResource;
use App\Http\Services\Database\AttachmentService;
use App\Models\Admin\Attachment;
use App\Models\Admin\Delivery;
use App\Models\Admin\Event;
use App\Models\Admin\Note;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class EventService
{

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Event::query();
    }


    /**
     * @return EventService
     */
    public static function query(): EventService
    {
        return new self();
    }


    /**
     * @param $request
     * @return array
     */
    public static function get($request): array
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $allDates = collect();
        while ($startDate->inUserTimezone()->lte($endDate->inUserTimezone())) {
            $allDates->push($startDate->format('Y-m-d'));
            $startDate->addDay();
        }
        $events = self::build()->whereIn('date', $allDates)->get();

        $groupedByDate = $events->groupBy(function ($item) {
            return \Illuminate\Support\Carbon::parse($item->date)->format('Y-m-d');
        });

        $eventsByDate = $allDates->map(function ($date) use ($groupedByDate) {
            return [
                'date' => $date,
                'events' => EventResource::collection($groupedByDate->get($date, collect()))
            ];
        });


        return [
            'data' => $eventsByDate,
        ];

    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::Transaction(function () use ($request, &$event) {
            $startDate = \Illuminate\Support\Carbon::parse($request['date']);
            $endDate = Carbon::parse($request['till_date'] ?? $request['date'])->endOfDay();

            while ($startDate->lte($endDate)) {
                $event =  self::build()->create([
                    'title' => $request['title'],
                    'description' => $request['description'],
                    'date' => $startDate->format('Y-m-d'),
                    'start_time' => json_encode($request['start_time']),
                    'end_time' => json_encode($request['end_time'])
                ]);
                $startDate->addDay();
            }
        });
        return $event;
     }

    /**
     * @param $event
     * @param $request
     * @return mixed
     */
    public static function update($event, $request): mixed
    {
         DB::Transaction(function () use ($event, $request) {
             $startDate = \Illuminate\Support\Carbon::parse($request['date']);
             $endDate = Carbon::parse($request['till_date'] ?? $request['date'])->endOfDay();
             while ($startDate->lte($endDate)) {
                 $eventToUpdate = self::build()->where('date', $startDate->format('Y-m-d'))->first();

                 $data = [
                     'title' => $request['title'],
                     'description' => $request['description'],
                     'start_time' => json_encode($request['start_time']),
                     'end_time' => json_encode($request['end_time']),
                     'date' => $startDate->format('Y-m-d')
                 ];

                 if ($eventToUpdate) {
                     $eventToUpdate->update($data);
                 } else {
                    self::build()->create($data);
                 }
                 $startDate->addDay();
             }
         });
         return $event->refresh();
    }
}
