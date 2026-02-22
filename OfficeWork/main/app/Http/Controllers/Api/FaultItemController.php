<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FaultItem\ExtrasUpdateFaultItemRequest;
use App\Http\Requests\Api\FaultItem\StoreFaultItemRequest;
use App\Http\Requests\Api\FaultItem\TimerStoreFaultItemRequest;
use App\Http\Requests\Api\FaultItem\TimerUpdateFaultItemRequest;
use App\Http\Requests\Api\FaultItem\UpdateFaultItemRequest;
use App\Http\Resources\Api\FaultItemResource;
use App\Http\Resources\Api\LogResource;
use App\Http\Services\Api\FaultItemService;
use App\Http\Services\Api\FaultItemTimerService;
use App\Http\Services\Api\TimelineService;
use App\Models\Admin\FaultItem;
use App\Models\Api\FaultItemTimer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FaultItemController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'query' => ['nullable', 'string'],
            'client_id' => ['sometimes', 'uuid', 'exists:clients,id'],
        ]);

       $faultItems =  FaultItemService::query()->get($data);

       return FaultItemResource::collection($faultItems);
    }

    /**
     * @param StoreFaultItemRequest $request
     * @return FaultItemResource
     */
    public function store(StoreFaultItemRequest $request)
    {
        $faultItem = FaultItemService::query()->create($request->validated());
        return FaultItemResource::make($faultItem);
    }


    /**
     * @param TimerStoreFaultItemRequest $request
     * @param FaultItem $fault_item
     * @return FaultItemResource|JsonResponse
     * @throws \Throwable
     */
    public function manuallyTimerStore(TimerStoreFaultItemRequest $request, FaultItem $fault_item)
    {
        try{
            FaultItemTimerService::query()->store($request->validated(), $fault_item);
            return FaultItemResource::make($fault_item);
        }catch (\Exception $exception){
            return response()->json([
                'error' => 'Failed to store the work order timer.',
                'message' => $exception->getMessage(),
                'code' => $exception->getCode()
            ], $exception->getCode());
        }
    }

    public function manuallyTimerUpdate(Request $request, FaultItemTimer $timer)
    {
        try{
            $data = $request->validate([
                    'id' => 'required|exists:fault_item_timers,id',
                    'start_time' => 'required|date',
                    'end_time' => 'required|date',
                    'user_id' => 'required|exists:users,id',
                ]);

            FaultItemTimerService::query()->updateManually($data, $timer);
            return FaultItemResource::make($timer->faultItem);
        }catch (\Exception $exception){
            return response()->json([
                'error' => 'Failed to store the work order timer.',
                'message' => $exception->getMessage(),
                'code' => $exception->getCode()
            ], $exception->getCode());
        }
    }


    /**
     * @param TimerUpdateFaultItemRequest $request
     * @param FaultItem $fault_item
     * @return FaultItemResource|JsonResponse
     * @throws \Throwable
     */
    public function timerUpdate(TimerUpdateFaultItemRequest $request, FaultItem $fault_item)
    {
        try{
            FaultItemTimerService::query()->update($request->validated(), $fault_item);
            return FaultItemResource::make($fault_item);
        }catch (\Exception $exception){
            return response()->json([
                'error' => 'Failed to store the work order timer.',
                'message' => $exception->getMessage(),
                'code' => $exception->getCode()
            ], $exception->getCode());
        }
    }

    /**
     * @param FaultItem $fault_item
     * @return FaultItemResource
     */
    public function show(FaultItem $fault_item)
    {
        $fault_item = $fault_item->load([
            'asset.fault_items.workOrder',
            'asset.fault_items.status.status_group',
            'client.clientable.business',
            'sameSerialFaultItems.status',
            'sameSerialFaultItems.workOrder',
        ]);
        return FaultItemResource::make($fault_item);
    }

    /**
     * @param UpdateFaultItemRequest $request
     * @param FaultItem $fault_item
     * @return FaultItemResource
     */
    public function update(UpdateFaultItemRequest $request, FaultItem $fault_item)
    {
        $fault_item = FaultItemService::query()->update($request->validated(), $fault_item);
        return FaultItemResource::make($fault_item);
    }

    /**
     * @param ExtrasUpdateFaultItemRequest $request
     * @param FaultItem $fault_item
     * @return FaultItemResource
     */
    public function extrasUpdate(ExtrasUpdateFaultItemRequest $request, FaultItem $fault_item)
    {
        $fault_item = FaultItemService::query()->extrasUpdate($request->validated(), $fault_item);
        return FaultItemResource::make($fault_item);
    }

    /**
     * @param FaultItem $fault_item
     * @return JsonResponse
     * @throws \Throwable
     */
    public function destroy(FaultItem $fault_item)
    {
        $deleted = FaultItemService::query()->delete($fault_item);
        if(!$deleted){
            return response()->json(['message' => 'Something went wrong!'], 500);
        }
        return response()->json(['message' => 'Successfully deleted item!']);
    }
}
