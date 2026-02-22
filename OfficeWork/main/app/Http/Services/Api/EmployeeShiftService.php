<?php

namespace App\Http\Services\Api;

use App\Http\Resources\Api\TimesheetResource;
use App\Models\Admin\EmployeeShift;
use App\Models\Admin\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeShiftService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return EmployeeShift::query();
    }

    /**
     * @param User $user
     * @return mixed
     */
    public static function getSheet(User $user, $clock_in = null): mixed
    {
       return static::build()
           ->currentBranch()
           ->where('user_id', $user->id)
           ->whereNull('clock_out')
           ->orderBy('created_at', 'desc')
           ->first();
    }

    /**
     * @param $data
     * @return Builder|Model
     */
    public static function create($data): Model|Builder
    {
       return static::build()->currentBranch()->create($data);
    }

    /**
     * @param $data
     * @param $employeeShift
     * @return mixed
     */
    public static function update($data, $employeeShift): mixed
    {
       return $employeeShift->update($data);
    }

    /**
     * @param $user
     * @return null
     */
    public static function getTodayEmploymentShift($user = null)
    {
        if (is_null($user)){
            $user = app('user');
        }
        return $user->employment_shifts?->filter(function ($employee_shift) {
            return Carbon::parse($employee_shift->checkin_time)->isSameDay(Carbon::today());
        })->last();
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public static function getClockEntries($request): \Illuminate\Http\JsonResponse
    {
        $employeeIds = json_decode($request->input('employees'));
        $branches = json_decode($request->input('branches'));

        $employees = UserService::build()->when(!empty($employeeIds), function ($query) use ($employeeIds) {
            $query->whereIn('id', $employeeIds);
        })->when($request->filled('branches'), function ($query) use ($branches) {
            $query->whereHas('business_branch_users', function ($query) use ($branches) {
                if (!empty($branches)) {
                    $query->whereIn('business_branch_id', $branches);
                } else {
                    $branchId = app('branch')->id ?? request()->branch;
                    $query->where('business_branch_id', $branchId);
                }
            });
        })->get();

        $responseData = $employees->map(function ($employee) use ($request) {
            $entries = self::build()
                ->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
                    $query->whereBetween('clock_in', json_decode($request->input('date_range')));
                })
                ->when($request->filled('branches'), function ($query) use ($request) {
                    $query->whereIn('business_branch_id', json_decode($request->get('branches')));
                })
                ->where('user_id', $employee->id)
                ->latest()
                ->get();

            $employee->entries = $entries->isEmpty() ? [] : TimesheetResource::collection($entries);
            return $employee;
        });
        return response()->json(['data' => $responseData]);
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public static function getTimesheetReport($request): \Illuminate\Http\JsonResponse
    {
        $employeeIds = json_decode($request->input('employees'));
        $date_range = json_decode($request->input('date_range'));
        $branches = json_decode($request->input('branches'));

        // Set a default date range if $date_range is empty
        if (empty($date_range) || !is_array($date_range) || count($date_range) < 2) {
            $date_range = [
                Carbon::now()->startOfMonth()->toDateString(), // Default: start of current month
                Carbon::now()->endOfMonth()->toDateString(),   // Default: end of current month
            ];
        }

        $employees = UserService::build()
            ->when(!empty($employeeIds), function ($query) use ($employeeIds) {
                $query->whereIn('id', $employeeIds);
            })
            ->when($request->filled('branches'), function ($query) use ($branches) {
                $query->whereHas('business_branch_users', function ($query) use ($branches) {
                    if (!empty($branches)) {
                        $query->whereIn('business_branch_id', $branches);
                    } else {
                        $branchId = app('branch')->id ?? request()->branch;
                        $query->where('business_branch_id', $branchId);
                    }
                });
            })
            ->get();

        $responseData = $employees->map(function ($employee) use ($request, $date_range, $branches) {
            $entries = self::build()
                ->when(!empty($date_range), function ($query) use ($date_range) {
                    $query->whereBetween('clock_in', $date_range);
                })
                ->when($request->filled('branches'), function ($query) use ($branches) {
                    $query->whereIn('business_branch_id', $branches);
                })
                ->where('user_id', $employee->id)
                ->get();

            $schedules = EmployeeScheduleService::build()
                ->where('employee_id', $employee->id)
                ->whereBetween('date', $date_range)
                ->get(['date', 'total_hours'])
                ->mapWithKeys(function ($schedule) {
                    $formattedDate = Carbon::parse($schedule->date)->format('Y-m-d');
                    return [$formattedDate => $schedule->total_hours ?? "0.00"];
                });

            $allDates = collect();
            $start = Carbon::parse($date_range[0]);
            $end = Carbon::parse($date_range[1]);

            while ($start->lte($end)) {
                $allDates->push($start->format('Y-m-d'));
                $start->addDay();
            }

            $workingHoursByDate = $entries->groupBy(function ($entry) {
                return Carbon::parse($entry->clock_in)->format('Y-m-d');
            })->map(function ($dailyEntries) {
                $totalHours = $dailyEntries->reduce(function ($carry, $entry) {
                    $clockIn = Carbon::parse($entry->clock_in);
                    $clockOut = Carbon::parse($entry->clock_out);
                    $hoursWorked = $clockOut->diffInHours($clockIn);
                    return $carry + $hoursWorked;
                }, 0);

                return $totalHours;
            });

            $workingHoursSummary = $allDates->mapWithKeys(function ($date) use ($workingHoursByDate, $schedules) {
                $workHours = $workingHoursByDate->get($date, 0);
                $scheduledHours = $schedules->get($date, 0);
                $date = Carbon::parse($date)->addHours(5)->format('Y-m-d');
                return [
                    $date => [
                        'date' => $date,
                        'work_hours' => $workHours,
                        'scheduled_hours' => (float)$scheduledHours,
                    ],
                ];
            });

            $employee->working_hours = $workingHoursSummary->values();
            return $employee;
        });

        return response()->json(['data' => $responseData]);
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function createClockEntry($request): mixed
    {
        return static::build()->currentBranch()->create([
            'user_id' => $request['user']['id'],
            'clock_in' => $request['clock_in'],
            'clock_out' => $request['clock_out'],
            'business_branch_id' => $request['branch']
        ]);
    }

    /**
     * @param $request
     * @param $id
     * @return Model|Collection|Builder|array|null
     */
    public static function updateClockEntry($request, $id): Model|\Illuminate\Database\Eloquent\Collection|Builder|array|null
    {
        $entry = static::build()->find($id);
        $entry->update([
            'clock_in' => $request['clock_in'],
            'clock_out' => $request['clock_out'],
            'user_id' => $request['user']['id']
        ]);
        $entry->save();
        return $entry->refresh();
    }

    /**
     * @param $request
     * @param $id
     * @return bool
     */
    public static function deleteClockEntry($request, $id): bool
    {
        $entry = static::build()->find($id);
        $entry->delete();
        return true;
    }
}
