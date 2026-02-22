<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Feedback\StoreFeedbackRequest;
use App\Http\Resources\Api\FeedbackResource;
use App\Http\Services\Api\FeedbackService;
use App\Models\Admin\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeedbackController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $response = FeedbackService::get($request);

        return FeedbackResource::collection($response['data'])->additional([
            'stats' => [
                'types' => $response['types'],
                'statuses' => $response['statuses'],
            ]
        ]);
    }

    /**
     * @param StoreFeedbackRequest $request
     * @return FeedbackResource
     */
    public function store(StoreFeedbackRequest $request): FeedbackResource
    {

         $feedback =  FeedbackService::create($request->all());
         return FeedbackResource::make($feedback);
    }

    /**
     * @param Request $request
     * @return null
     */
    public function vote(Request $request, Feedback $feedback)
    {
       $feedback = FeedbackService::vote($request->all(), $feedback);
       return FeedbackResource::make($feedback);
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
     * @param Feedback $feedback
     * @return FeedbackResource
     */
    public function update(Request $request, Feedback $feedback): FeedbackResource
    {
        $feedback = FeedbackService::update($request->all(), $feedback);
        return FeedbackResource::make($feedback);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
