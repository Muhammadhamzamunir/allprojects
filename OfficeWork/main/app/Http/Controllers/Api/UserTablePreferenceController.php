<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserTablePreference\StoreUserTablePreferenceRequest;
use App\Http\Requests\Api\UserTablePreference\UpdateUserTablePreferenceRequest;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\UserTablePreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserTablePreferenceController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'table_name' => 'required|string',
        ]);

        $preferences = UserTablePreferenceService::get($validated['table_name']);
        return response()->json( [
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreUserTablePreferenceRequest $request
     * @return UserTablePreferenceResource
     */
    public function store(StoreUserTablePreferenceRequest $request): UserTablePreferenceResource
    {
        $preference = UserTablePreferenceService::query()->create($request->all());
        return UserTablePreferenceResource::make($preference);
    }

    /**
     * Display the specified resource.
     */
    public function show(UserTablePreference $userTablePreference)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserTablePreferenceRequest $request, UserTablePreference $userTablePreference)
    {
        $userTablePreference->update($request->all());
        return UserTablePreferenceResource::make($userTablePreference);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserTablePreference $userTablePreference)
    {
        //
    }

    /**
     * @param Request $request
     * @return UserTablePreferenceResource
     */
    public function storeMetadata(Request $request): UserTablePreferenceResource
    {
        $validated = $request->validate([
            'table_name' => 'required|string',
            'metadata' => 'required',
        ]);
        $userTablePreference = UserTablePreferenceService::storeMetadata($validated);
        return UserTablePreferenceResource::make($userTablePreference);
    }
}
