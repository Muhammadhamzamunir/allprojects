<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BaseSalary\StoreBaseSalaryRequest;
use App\Http\Requests\Api\BaseSalary\UpdateBaseSalaryRequest;
use App\Http\Resources\Api\BaseSalaryResource;
use App\Http\Services\Api\BaseSalaryService;
use App\Models\Api\BaseSalary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BaseSalaryController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $base_salaries = BaseSalaryService::get($request);
        return BaseSalaryResource::collection($base_salaries);
    }


    /**
     * @param StoreBaseSalaryRequest $request
     * @return BaseSalaryResource
     */
    public function store(StoreBaseSalaryRequest $request): BaseSalaryResource
    {
        $baseSalary = BaseSalaryService::create($request);
        return BaseSalaryResource::make($baseSalary);
    }

    /**
     * @param BaseSalary $baseSalary
     * @return BaseSalaryResource
     */
    public function show(BaseSalary $baseSalary): BaseSalaryResource
    {
        return BaseSalaryResource::make($baseSalary);
    }

    /**
     * @param UpdateBaseSalaryRequest $request
     * @param BaseSalary $baseSalary
     * @return BaseSalaryResource
     */
    public function update(UpdateBaseSalaryRequest $request, BaseSalary $baseSalary): BaseSalaryResource
    {
        $baseSalary = BaseSalaryService::update($request, $baseSalary);
        return BaseSalaryResource::make($baseSalary);
    }

    /**
     * @param BaseSalary $baseSalary
     * @return JsonResponse
     */
    public function destroy(BaseSalary $baseSalary): JsonResponse
    {
        $baseSalary->delete();
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
