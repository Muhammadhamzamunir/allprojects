<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BusinessResource;
use App\Http\Resources\Api\TransactionRegisterHistoryResource;
use App\Http\Resources\Api\TransactionRegisterResource;
use App\Http\Resources\Api\UserResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\TransactionRegisterService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Admin\TransactionRegister;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class TransactionRegisterController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $register = TransactionRegisterService::get();
        return TransactionRegisterResource::collection($register);
    }


    /**
     * @param Request $request
     * @return TransactionRegisterResource
     */
    public function store(Request $request): TransactionRegisterResource
    {
        $register = TransactionRegisterService::create($request);
        return TransactionRegisterResource::make($register);
    }

    /**
     * @param TransactionRegister $register
     * @return JsonResponse
     */
    public function show(TransactionRegister $register): JsonResponse
    {
        $OpenRegisterCounts = TransactionRegisterService::calculateOpenRegisterCounts($register);
        return response()->json(['data' => $OpenRegisterCounts]);
    }


    /**
     * @param Request $request
     * @param TransactionRegister $register
     * @return JsonResponse
     */
    public function switch(Request $request, TransactionRegister $register): JsonResponse
    {
        $request->validate([
           'business_branch_id' => 'required|exists:business_branches,id',
        ]);
        $user = Auth::user();
        $user->update([
            'selected_branch_id' => $request->input('business_branch_id'),
            'selected_register_id' => $register->id,
        ]);

        return response()->json([
            'current_branch' => $user->selectedBranch,
            'register' => $user->selectedRegister,
        ]);
    }
    /**
     * @param Request $request
     * @param TransactionRegister $register
     * @return JsonResponse
     */
    public function action(Request $request, TransactionRegister $register): JsonResponse
    {
        if($request->action === $register->status){
            return response()->json(['message' => `Register is already ${$register->status}`], 500);
        }

        TransactionRegisterService::changeStatus($request, $register);
        return response()->json(['message' => $request->action.' successfully.']);
    }

    /**
     * @param Request $request
     * @param TransactionRegister $register
     * @return AnonymousResourceCollection
     */
    public function history(Request $request, TransactionRegister $register): AnonymousResourceCollection
    {
        $request->validate([
            'start_time' => 'nullable|date_format:Y-m-d H:i:s',
            'end_time' => 'nullable|date_format:Y-m-d H:i:s|after_or_equal:start_time',
            'branches' => 'nullable|array',
            'employees' => 'nullable|array',
        ]);

        $transaction_histories = TransactionRegisterService::history($request, $register);
        $preferences =  UserTablePreferenceService::get('register_history');
        return TransactionRegisterHistoryResource::collection($transaction_histories)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Request $request
     * @param TransactionRegister $register
     * @return TransactionRegisterResource
     */
    public function update(Request $request, TransactionRegister $register): TransactionRegisterResource
    {
        $register = TransactionRegisterService::update($request, $register);
        return TransactionRegisterResource::make($register);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
