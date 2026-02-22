<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StatusGroup\StoreStatusGroupRequest;
use App\Http\Requests\Api\StatusGroup\UpdateStatusGroupRequest;
use App\Http\Resources\Api\StatusGroupResource;
use App\Http\Services\Api\StatusGroupService;
use App\Models\Admin\StatusGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StatusGroupController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $statusGroups = StatusGroupService::get($request);
        return StatusGroupResource::collection($statusGroups);
    }

    public function nextStatusWorkorders(Request $request)
    {
        return StatusGroupService::nextStatusWorkorders($request);
    }

    /**
     * @param StoreStatusGroupRequest $request
     * @return StatusGroupResource
     */
    public function store(StoreStatusGroupRequest $request): StatusGroupResource
    {
        $data = array_merge($request->validated());
        $statusGroup = StatusGroupService::create($data);

        return StatusGroupResource::make($statusGroup);
    }

    /**
     * @param StatusGroup $status_group
     * @return StatusGroupResource
     */
    public function show(StatusGroup $status_group): StatusGroupResource
    {
        return StatusGroupResource::make($status_group);
    }

    public function update(UpdateStatusGroupRequest $request, StatusGroup $status_group): StatusGroupResource
    {
        $data = array_merge($request->validated());
        StatusGroupService::update($data, $status_group);

        return StatusGroupResource::make($status_group);
    }

    /**
     * @param StatusGroup $status_group
     * @return JsonResponse
     */
    public function destroy(StatusGroup $status_group): JsonResponse
    {
        $status_group->delete();
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
