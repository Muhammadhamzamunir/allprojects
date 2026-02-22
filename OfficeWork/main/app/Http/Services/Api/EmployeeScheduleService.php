<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\EmployeeSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeScheduleService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return EmployeeSchedule::query();
    }

    /**
     * @return EmployeeScheduleService
     */
    public static function query(): EmployeeScheduleService
    {
        return new self();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function get($data): Collection|array
    {
        $startDate = $data['start_date'];
        $endDate = $data['end_date'];

        return self::build()
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
    }


    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$employeeSchedule) {
            $startDate = Carbon::parse($request->date);
            $endDate = Carbon::parse($request->till_date ?? $request->date)->endOfDay();

            while ($startDate->lte($endDate)) {
                $shifts = $request->shifts;
                $data = $request->validated();
                $data['date'] = $startDate->toDateTimeString();

                $employeeSchedule = self::build()->create($data);

                if(!is_null($shifts)){
                    foreach ($shifts as $shift) {
                        $employeeSchedule->scheduleShifts()->create([
                            'start_time' => json_encode($shift['start_time']),
                            'end_time' => json_encode($shift['end_time']),
                        ]);
                    }
                }

                $startDate->addDay();
            }
        });

        return $employeeSchedule->refresh();
    }

    /**
     * @param $request
     * @param $employeeSchedule
     * @return mixed
     */
    public static function update($request, $employeeSchedule): mixed
    {
        DB::transaction(function () use ($request, $employeeSchedule) {
            $startDate = Carbon::parse($request->date);
            $endDate = Carbon::parse($request->till_date ?? $request->date)->endOfDay();
            $shifts = $request->shifts;
            while ($startDate->lte($endDate)) {
                $schedule = self::build()->where('date','=', $startDate->toDateTimeString())->where('employee_id', '=', $employeeSchedule->employee_id)->first();
                $data = $request->validated();
                $data['date'] = $startDate->toDateTimeString();
                if (!$schedule) {
                    $schedule = self::build()->create($data);
                } else {
                    $schedule->fill([
                        'date' => $startDate->toDateTimeString(),
                        'is_working_day' => $data['is_working_day'],
                        'leave_type' => $data['leave_type'] ?? null,
                        'reason' => $data['reason'] ?? null,
                        'total_hours' => $data['total_hours'] ?? null,
                        'employee_id' => $data['employee_id']
                    ])->save();
                }
                $schedule->scheduleShifts()->delete();
                if (!is_null($shifts)) {
                    foreach ($shifts as $shift) {
                        $schedule->scheduleShifts()->updateOrCreate(
                            ['id' => $shift['id']],
                            [
                                'start_time' => json_encode($shift['start_time']),
                                'end_time' => json_encode($shift['end_time']),
                                'date' => $schedule->date,
                            ]
                        );
                    }
                }
                $startDate->addDay();
            }
        });

        return $employeeSchedule->refresh();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function copySchedules($data): mixed
    {
        DB::transaction(function () use ($data, &$newSchedules) {
            $prevDateRange = $data['previous'];
            $currentDateRange = $data['current'];

            $startDate = Carbon::parse($currentDateRange[0]);
            $endDate = Carbon::parse($currentDateRange[1]);
            $currentDateRange = [];

            while ($startDate->lte($endDate)) {
                $currentDateRange[] = $startDate->format('Y-m-d');
                $startDate->addDay();
            }

            $prevSchedules = self::build()
                ->whereBetween('date', $prevDateRange)
                ->orderBy('date')
                ->get()
                ->groupBy(function ($schedule) {
                    return Carbon::parse($schedule->date)->format('Y-m-d');
                });

            $newSchedules = collect();
            $dateCounter = 0;
            foreach ($prevSchedules as $schedules) {
                foreach ($schedules as $schedule) {
                    $newSchedule = $schedule->replicate();
                    $newSchedule->date = $currentDateRange[$dateCounter];
                    $newSchedule->save();

                    foreach ($schedule->scheduleShifts as $shift) {
                        $newShift = $shift->replicate();
                        $newSchedule->scheduleShifts()->save($newShift);
                    }
                    $newSchedules->push($newSchedule);
                }
                $dateCounter++;
            }
        });

        return $newSchedules;
    }
}
