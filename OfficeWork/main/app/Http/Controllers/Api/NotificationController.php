<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Http\Resources\Api\NotificationResource;
use App\Http\Services\Api\NotificationService;
use App\Models\Api\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $notifications = NotificationService::get($request);
        return NotificationResource::collection($notifications);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function markAsRead(Request $request): JsonResponse
    {
        $request->validate([
            'notifications' => 'required|array|min:1',
        ]);

        NotificationService::markAsRead($request);
        return response()->json([ 'message' => 'Marked as Read'], 200);
    }
}
