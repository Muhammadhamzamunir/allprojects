<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Status\StoreRegistryRequest;
use App\Http\Requests\Api\Status\StoreStatusRequest;
use App\Http\Requests\Api\Status\UpdateRegistryRequest;
use App\Http\Requests\Api\Status\UpdateStatusRequest;
use App\Http\Resources\Api\StatusResource;
use App\Http\Services\Api\StatusService;
use App\Models\Api\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatusController extends Controller
{

    /**
     * @param Request $request
     * @return StatusResource
     */
    public function index(Request $request): StatusResource
    {
        $status = StatusService::find($request->groupable_type, $request->name);
        return StatusResource::make($status);
    }


    /**
     * @param StoreStatusRequest $request
     * @return StatusResource
     */
    public function store(StoreStatusRequest $request): StatusResource
    {
        $status = StatusService::create($request->validated());
        return StatusResource::make($status);
    }


    /**
     * @param Status $status
     * @return StatusResource
     */
    public function show(Status $status): StatusResource
    {
        return StatusResource::make($status);
    }


    /**
     * @param UpdateStatusRequest $request
     * @param Status $status
     * @return StatusResource
     */
    public function update(UpdateStatusRequest $request, Status $status): StatusResource
    {
        StatusService::update($request->validated(), $status);
        return StatusResource::make($status);
    }


    /**
     * @param Status $status
     * @return JsonResponse
     */
    public function destroy(Status $status): JsonResponse
    {
        $status->delete();
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
