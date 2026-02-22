<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Event\StoreEventRequest;
use App\Http\Requests\Api\Event\UpdateEventRequest;
use App\Http\Resources\Api\EventResource;
use App\Http\Services\Api\EventService;
use App\Models\Admin\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class EventController extends Controller
{
    /**
     * @param Request $request
     * @return array
     */
    public function index(Request $request): array
    {
        return EventService::get($request);
    }


    /**
     * @param StoreEventRequest $request
     * @return EventResource
     */
    public function store(StoreEventRequest $request): EventResource
    {
        $event = EventService::create($request->all());
        return EventResource::make($event);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }


    /**
     * @param UpdateEventRequest $request
     * @param Event $event
     * @return EventResource
     */
    public function update(UpdateEventRequest $request, Event $event): EventResource
    {
        $event = EventService::update($event, $request->all());
        return EventResource::make($event);
    }


    /**
     * @param Event $event
     * @return JsonResponse
     */
    public function destroy(Event $event): \Illuminate\Http\JsonResponse
    {
        $event->delete();
        return response()->json(['message' => 'Event deleted successfully']);
    }
}
