<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Posting\StorePostingRequest;
use App\Http\Requests\Api\Posting\UpdatePostingRequest;
use App\Http\Resources\Api\BrandResource;
use App\Http\Resources\Api\PostingResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\PostingService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Posting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostingController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $postings = PostingService::get($request);
        $preferences =  UserTablePreferenceService::get('postings');
        return PostingResource::collection($postings)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param StorePostingRequest $request
     * @return PostingResource
     */
    public function store(StorePostingRequest $request): PostingResource
    {
        $posting = PostingService::create($request);
        return PostingResource::make($posting);
    }

    /**
     * Display the specified resource.
     */
    public function show(Posting $posting)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostingRequest $request, Posting $posting)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Posting $posting)
    {
        //
    }
}
