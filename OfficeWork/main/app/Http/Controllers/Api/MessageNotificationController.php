<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageNotificationRequest;
use App\Http\Requests\UpdateMessageNotificationRequest;
use App\Http\Resources\Api\MessageNotificationResource;
use App\Http\Services\Api\MessageNotificationService;
use App\Models\Api\MessageNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MessageNotificationController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $messageNotifications =  MessageNotificationService::build()->get();
        return MessageNotificationResource::collection($messageNotifications);
    }

    /**
     * @param StoreMessageNotificationRequest $request
     * @return MessageNotificationResource
     */
    public function store(StoreMessageNotificationRequest $request): MessageNotificationResource
    {
        $messageNotification = MessageNotificationService::create($request->validated());
        return MessageNotificationResource::make($messageNotification);
    }

    /**
     * @param MessageNotification $messageNotification
     * @return MessageNotificationResource
     */
    public function show(MessageNotification $messageNotification): MessageNotificationResource
    {
        return MessageNotificationResource::make($messageNotification);
    }


    /**
     * @param UpdateMessageNotificationRequest $request
     * @param MessageNotification $messageNotification
     * @return MessageNotificationResource
     */
    public function update(UpdateMessageNotificationRequest $request, MessageNotification $messageNotification): MessageNotificationResource
    {
        $messageNotification = MessageNotificationService::update($request->validated(), $messageNotification);
        return MessageNotificationResource::make($messageNotification);
    }

    /**
     * @param MessageNotification $messageNotification
     * @return JsonResponse
     */
    public function destroy(MessageNotification $messageNotification): JsonResponse
    {
        MessageNotificationService::delete($messageNotification);
        return response()->json(['message' => 'Message Notification deleted successfully.']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'entity' => 'required|string',
            'entity_id' => 'required|string',
        ]);

        try{
            MessageNotificationService::send($data);
        }catch (\Exception $e){
            return response()->json(['message' => $e->getMessage()], 400);
        }

        return response()->json(['message' => 'Message Notification sent successfully.']);
    }
}
