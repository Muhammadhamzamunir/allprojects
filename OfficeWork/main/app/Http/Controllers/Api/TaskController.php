<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Task\StoreTaskRequest;
use App\Http\Resources\Api\TaskResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\SMSService;
use App\Http\Services\Api\TaskService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Admin\Log;
use Illuminate\Console\View\Components\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $tasks = TaskService::get($request);
        $preferences =  UserTablePreferenceService::get('tasks');
        return TaskResource::collection($tasks)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreTaskRequest $request
     * @return TaskResource
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = TaskService::create($request->validated());
        return TaskResource::make($task);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }


    /**
     * @param Request $request
     * @param \App\Models\Admin\Task $task
     * @return TaskResource
     */
    public function update(Request $request, \App\Models\Admin\Task $task): TaskResource
    {
        $task = TaskService::update($request, $task);
        $smsService = app(SMSService::class);
        $smsService->sendSms($request);
        return TaskResource::make($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function markAsComplete(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:tasks,id',
        ]);

        $tasks = TaskService::markAsComplete($request->ids);
        return TaskResource::collection($tasks);
    }
}
