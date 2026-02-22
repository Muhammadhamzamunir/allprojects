<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CommissionRule\StoreCommissionRuleRequest;
use App\Http\Requests\Api\CommissionRule\UpdateCommissionRuleRequest;
use App\Http\Resources\Api\CommissionRuleResource;
use App\Http\Resources\Api\UserResource;
use App\Http\Services\Api\CommissionRuleService;
use App\Models\Admin\User;
use App\Models\Api\CommissionRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommissionRuleController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $commissionRules = CommissionRuleService::get();
        return CommissionRuleResource::collection($commissionRules);
    }

    /**
     * @param StoreCommissionRuleRequest $request
     * @return CommissionRuleResource
     */
    public function store(StoreCommissionRuleRequest $request): CommissionRuleResource
    {
        $commissionRule = CommissionRuleService::create($request->validated());
        return CommissionRuleResource::make($commissionRule);
    }

    /**
     * @param CommissionRule $commissionRule
     * @return CommissionRuleResource
     */
    public function show(CommissionRule $commissionRule): CommissionRuleResource
    {
        return CommissionRuleResource::make($commissionRule);
    }

    /**
     * @param UpdateCommissionRuleRequest $request
     * @param CommissionRule $commissionRule
     * @return CommissionRuleResource
     */
    public function update(UpdateCommissionRuleRequest $request, CommissionRule $commissionRule): CommissionRuleResource
    {
        $commissionRule = CommissionRuleService::update($request->validated(), $commissionRule);
        return CommissionRuleResource::make($commissionRule);
    }

    /**
     * @param CommissionRule $commissionRule
     * @return JsonResponse
     */
    public function destroy(CommissionRule $commissionRule): JsonResponse
    {
        CommissionRuleService::delete($commissionRule);
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }

    /**
     * @param Request $request
     * @param User $employee
     * @return UserResource
     */
    public function applyEmployeeCommissionRules(Request $request, User $employee): UserResource
    {
        $request->validate([
            'commission_rules' => 'nullable|array'
        ]);

        CommissionRuleService::applyEmployeeCommissionRules($request, $employee);
        return UserResource::make($employee);
    }
}
