<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TimesheetResource;
use App\Http\Services\Api\EmployeeShiftService;
use App\Models\Admin\EmployeeShift;
use App\Models\Admin\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;

class TimesheetController extends Controller
{
    /**
     * @param Request $request
     * @param User $user
     * @return JsonResponse|void
     */
    public function timesheet(Request $request, User $user)
    {
        $request->validate([
            'action' => 'required',
            'email' => 'required_without:pin|nullable|email',
            'pin' => 'required_without:email|nullable',
        ]);

        if (isset($request->pin) && ($request->pin !== $user->pin)) {
            return response()->json(['message' => 'Incorrect Pin Code', 'errors'=> [ 'pin' => 'Incorrect Pin Code']], 403);
        }


        $timesheet = EmployeeShiftService::getSheet($user);

        if($request->input('action') === 'clock'){
            if (is_null($timesheet)) {
                $timesheet = EmployeeShiftService::create([
                    'user_id' => $user->id,
                    'clock_in' => Carbon::now(),
                    'business_branch_id' => $request->branch
                ]);


                return response()->json([
                    'message' => 'Clocked in successfully',
                    'action' => 'clocked in',
                    'user' => $user,
                    'timesheet' => TimesheetResource::make($timesheet)
                ] + $this->calculateTotals($user));
            }

            $clockOutTime =  Carbon::now();

            EmployeeShiftService::update([
                'clock_out' => $clockOutTime,
            ], $timesheet);


            return response()->json([
                'message' => 'Clocked out successfully',
                'action' => 'clocked out',
                    'user' => $user,
                    'timesheet' => TimesheetResource::make($timesheet)
            ] + $this->calculateTotals($user, $timesheet));

        }

        if($request->input('action') === 'break'){
            if(is_null($timesheet)){
                $timesheet = EmployeeShiftService::create([
                    'user_id' => $user->id,
                    'break_start' =>  Carbon::now(),
                    'business_branch_id' => $request->branch
                ]);

                return response()->json([
                        'message' => 'Break started successfully',
                        'action' => 'break start',
                        'user' => $user,
                        'timesheet' => TimesheetResource::make($timesheet)
                    ] + $this->calculateTotals($user));
            }

            if(is_null($timesheet->break_start)){
                EmployeeShiftService::update([
                    'break_start' =>  Carbon::now(),
                ], $timesheet);

                return response()->json([
                        'message' => 'Break started successfully',
                        'action' => 'break start',
                        'user' => $user,
                        'timesheet' => TimesheetResource::make($timesheet)
                    ] + $this->calculateTotals($user));
            }

            EmployeeShiftService::update([
                'break_end' =>  Carbon::now(),
            ], $timesheet);


            return response()->json([
                    'message' => 'Break ended successfully',
                    'action' => 'break end',
                    'user' => $user,
                    'timesheet' => TimesheetResource::make($timesheet)
                ] + $this->calculateTotals($user));

        }

    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function clockEntries(Request $request): JsonResponse
    {
        $request->validate([
            'employees' => 'required',
            'branches'  => 'required',
            'date_range'    => 'required',
            'date_range.*'  => 'required|date',
        ]);

        return EmployeeShiftService::getClockEntries($request);
    }

    public function timesheetReport(Request $request): JsonResponse
    {
        $request->validate([
            'employees' => 'required',
            'branches'  => 'required',
            'date_range'    => 'required',
            'date_range.*'  => 'required|date',
        ]);

        return EmployeeShiftService::getTimesheetReport($request);
    }


    protected function calculateTotals($user, $recentShift = null): array
    {
        $totalSeconds = Carbon::parse($recentShift?->clock_in)
            ->diffInSeconds(Carbon::parse($recentShift?->clock_out));

        $hours   = floor($totalSeconds / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        $seconds = $totalSeconds % 60;

        $dailyWorkedHours = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $weeklyTotal = EmployeeShift::where('user_id', $user->id)
            ->whereBetween('clock_in', [$startOfWeek, $endOfWeek])
            ->get();

        $weeklyWorkedSeconds = 0;

        foreach ($weeklyTotal as $shift) {
            $workedSeconds = Carbon::parse($shift->clock_in)
                ->diffInSeconds(Carbon::parse($shift->clock_out));

            $weeklyWorkedSeconds += $workedSeconds;
        }

        $totalWeeklySeconds = $weeklyWorkedSeconds;

        $hours   = floor($totalWeeklySeconds / 3600);
        $minutes = floor(($totalWeeklySeconds % 3600) / 60);
        $seconds = $totalWeeklySeconds % 60;

        $weeklyWorkedHours = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        return [
            'daily' => [
                'work' => $dailyWorkedHours,
                'break' => 0,
            ],
            'weekly' => [
                'work' => $weeklyWorkedHours,
                'break' => 0,
            ],
        ];
    }

    /**
     * @param Request $request
     * @return TimesheetResource
     */
    protected function createClockEntry(Request $request): TimesheetResource
    {
        $request->validate([
            'clock_in' => 'required',
            'user' => 'required'
        ]);

        $entry = EmployeeShiftService::createClockEntry($request->all());
        return TimesheetResource::make($entry);
    }

    /**
     * @param Request $request
     * @param $id
     * @return TimesheetResource
     */
    protected function updateClockEntry(Request $request, $id): TimesheetResource
    {

        $request->validate([
            'clock_in' => 'required',
            'user' => 'required'
        ]);

        $entry = EmployeeShiftService::updateClockEntry($request->all(), $id);
        return TimesheetResource::make($entry);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    protected function deleteClockEntry(Request $request, $id): JsonResponse
    {
        $entry = EmployeeShiftService::deleteClockEntry($request->all(), $id);
       if($entry){
           return response()->json([
               'message' => 'Entry deleted successfully',
           ]);
       }else{
           return response()->json([
               'message' => 'Entry not found',
           ], 404);
       }

    }
}
