<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\WorkOrderTimer\StoreWorkOrderTimerRequest;
use App\Http\Requests\Api\WorkOrderTimer\UpdateWorkOrderTimerRequest;
use App\Http\Resources\Api\WorkOrderTimerResource;
use App\Http\Services\Api\WorkorderTimerService;
use App\Models\Api\WorkOrderTimer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkorderTimerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    /**
     * @param StoreWorkOrderTimerRequest $request
     * @return WorkOrderTimerResource|JsonResponse
     */
    public function store(StoreWorkOrderTimerRequest $request): JsonResponse|WorkOrderTimerResource
    {
        try{
            $timesheet = WorkorderTimerService::store($request);
            return WorkOrderTimerResource::make($timesheet);
        }catch (\Exception $exception){
            return response()->json([
                'error' => 'Failed to store the work order timer.',
                'message' => $exception->getMessage(),
                'code' => $exception->getCode()
            ], $exception->getCode());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkOrderTimer $workorderTimer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkOrderTimer $workorderTimer)
    {
        //
    }


    /**
     * @param UpdateWorkOrderTimerRequest $request
     * @param WorkOrderTimer $workOrderTimer
     * @return WorkOrderTimerResource|JsonResponse
     */
    public function update(UpdateWorkOrderTimerRequest $request, WorkOrderTimer $workorder_timer): JsonResponse|WorkOrderTimerResource
    {
        try{
            $timesheet = WorkorderTimerService::update($request, $workorder_timer);
            return WorkOrderTimerResource::make($timesheet);
        }catch (\Exception $exception){
            return response()->json([
                'error' => 'Failed to store the work order timer.',
                'message' => $exception->getMessage(),
                'code' => $exception->getCode()
            ], $exception->getCode());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkOrderTimer $workorderTimer)
    {
        //
    }
}
