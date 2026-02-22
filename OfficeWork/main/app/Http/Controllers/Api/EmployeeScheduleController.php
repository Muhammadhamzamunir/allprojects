<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmployeeSchedule\StoreEmployeeScheduleRequest;
use App\Http\Requests\Api\EmployeeSchedule\UpdateEmployeeScheduleRequest;
use App\Http\Resources\Api\EmployeeScheduleResource;
use App\Http\Services\Api\EmployeeScheduleService;
use App\Models\Admin\User;
use App\Models\Api\EmployeeSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class EmployeeScheduleController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'employees' => 'required',
        ]);

        $requestBranches = request()->branches;
        $query = User::with('roles')
            ->whereHas('business_branch_users', function ($query) use ($requestBranches) {
                if (!empty($requestBranches)) {
                    $query->whereIn('business_branch_id', $requestBranches);
                } else {
                    $branchId = app('branch')->id ?? request()->branch;
                    $query->where('business_branch_id', $branchId);
                }
            });

        $employeesIds = json_decode($request->input('employees'));
        if ($request->filled('employees') && !empty($employeesIds)) {
            $query->whereIn('id', $employeesIds);
        }

        $employees = $query->get();

        $employeeSchedules = EmployeeScheduleService::get($data);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $allDates = collect();
        while ($startDate->inUserTimezone()->lte($endDate->inUserTimezone())) {
            $allDates->push($startDate->format('Y-m-d'));
            $startDate->addDay();
        }

        $groupedSchedules = $employeeSchedules->groupBy('employee_id');

        $responseData = $employees->map(function ($employee) use ($groupedSchedules, $allDates) {
            $employeeSchedules = $groupedSchedules->get($employee->id, collect()); // Get schedules or empty collection

            // Group schedules by date
            $groupedByDate = $employeeSchedules->groupBy(function ($item) {
                return Carbon::parse($item->date)->format('Y-m-d');
            });

            // Merge with all dates to ensure all dates are represented
            $schedulesByDate = $allDates->mapWithKeys(function ($date) use ($groupedByDate) {
                return [$date => $groupedByDate->get($date, collect())];
            });

            // Return the employee and schedules
            return [
                'employee' => $employee, // Include full employee object
                'schedules' => $schedulesByDate->map(function ($schedules, $date) {
                    return [
                        'date' => $date,
                        'schedules' => $schedules->isEmpty() ? null : EmployeeScheduleResource::collection($schedules),
                    ];
                })->values(), // Reset keys for consistent formatting
            ];
        });

        // Return the JSON response
        return response()->json(['data' => $responseData]);
    }


    /**
     * @param StoreEmployeeScheduleRequest $request
     * @return EmployeeScheduleResource
     */
    public function store(StoreEmployeeScheduleRequest $request): EmployeeScheduleResource
    {
        $employeeSchedule = EmployeeScheduleService::create($request);
        return EmployeeScheduleResource::make($employeeSchedule);
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeSchedule $employeeSchedule)
    {

    }


    /**
     * @param UpdateEmployeeScheduleRequest $request
     * @param EmployeeSchedule $employeeSchedule
     * @return EmployeeScheduleResource
     */
    public function update(UpdateEmployeeScheduleRequest $request, EmployeeSchedule $employeeSchedule): EmployeeScheduleResource
    {
        $employeeSchedule = EmployeeScheduleService::update($request, $employeeSchedule);
        return EmployeeScheduleResource::make($employeeSchedule);
    }


    /**
     * @param EmployeeSchedule $employeeSchedule
     * @return Response
     */
    public function destroy(EmployeeSchedule $employeeSchedule): \Illuminate\Http\Response
    {
       $employeeSchedule->delete();
       return response()->noContent();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function copySchedules(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current' => 'required|array',
            'previous' => 'required|array',
            'employees' => 'nullable|array',
        ]);

        return response()->json([
            'message' => 'Copied Successfull',
            'data' => EmployeeScheduleService::copySchedules($data)
        ]);
    }
}
