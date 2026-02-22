<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BusinessBranch\StoreBusinessBranchRequest;
use App\Http\Requests\Api\BusinessBranch\UpdateBusinessBranchRequest;
use App\Http\Resources\Api\BusinessBranchResource;
use App\Http\Services\Api\RegistryService;
use App\Http\Services\Database\BusinessBranchService;
use App\Models\Admin\BusinessBranch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessBranchController extends Controller
{

    /**
     * @return mixed
     */
    public function index(): mixed
    {
        return  response()->json(['data' => BusinessBranchService::get()]);
    }

    /**
     * @return JsonResponse
     */
    public function only(): JsonResponse
    {
        return new JsonResponse(BusinessBranchService::get());
    }

    /**
     * @param StoreBusinessBranchRequest $request
     * @return BusinessBranchResource
     */
    public function store(StoreBusinessBranchRequest $request): BusinessBranchResource
    {
        $data = array_merge($request->validated());

        $business_branch = BusinessBranchService::create($data);

        return BusinessBranchResource::make($business_branch);
    }


    /**
     * @param BusinessBranch $business_branch
     * @return BusinessBranchResource
     */
    public function show(BusinessBranch $business_branch): BusinessBranchResource
    {
        return BusinessBranchResource::make($business_branch);
    }


    /**
     * @param UpdateBusinessBranchRequest $request
     * @param BusinessBranch $business_branch
     * @return BusinessBranchResource
     */
    public function update(UpdateBusinessBranchRequest $request, BusinessBranch $business_branch): BusinessBranchResource
    {
        $data = array_merge($request->validated());

        $business_branch = BusinessBranchService::update($data, $business_branch);

        return BusinessBranchResource::make($business_branch);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
