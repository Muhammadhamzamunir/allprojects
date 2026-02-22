<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Booking\StoreBookingRequest;
use App\Http\Requests\Api\Booking\UpdateBookingRequest;
use App\Http\Resources\Api\BookingResource;
use App\Http\Services\Api\BookingService;
use App\Models\Api\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
      $bookings = BookingService::query()->getAll($request);
      return BookingResource::collection($bookings);
    }

    /**
     * @param StoreBookingRequest $request
     * @return BookingResource
     */
    public function store(StoreBookingRequest $request): BookingResource
    {
        $booking = BookingService::query()->store($request->validated());
        return BookingResource::make($booking);
    }

    /**
     * @param Booking $booking
     * @return BookingResource
     */
    public function show(Booking $booking): BookingResource
    {
        return BookingResource::make($booking);
    }


    /**
     * @param UpdateBookingRequest $request
     * @param Booking $booking
     * @return BookingResource
     */
    public function update(UpdateBookingRequest $request, Booking $booking): BookingResource
    {
        $booking = BookingService::query()->update($request->validated(), $booking);
        return BookingResource::make($booking);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
