<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Timeline\StoreTimelineRequest;
use App\Http\Resources\Api\LogResource;
use App\Http\Services\Api\TimelineService;
use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\Attachment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class TimelineController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'fault_item_id' => 'sometimes|nullable|exists:fault_items,id',
            'filters' => ['nullable'],
        ]);
       $logs = TimelineService::query()->get($data);
        return LogResource::collection($logs);
    }

    /**
     * @param StoreTimelineRequest $request
     * @return LogResource
     */
    public function store(StoreTimelineRequest $request): LogResource
    {
       $activity = TimelineService::store($request->validated());
       return LogResource::make($activity);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        DB::transaction(function () use ($request, $id) {
            $attachment = Attachment::find((int)$id);
            $metadata = json_decode($attachment->metadata);
            $payloadFile = $request->input('inPayload');
            S3Service::removeFile((object)$payloadFile);
            $files = $request->input('files');
            if(empty($files)){
                $attachment->delete();
                return;
            }

            $metadata->files = $files;
            $attachment->metadata = json_encode($metadata);
            $attachment->save();
        });

       return response()->json(['message' => 'successfully deleted']);
    }
}
