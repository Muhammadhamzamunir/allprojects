<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Registry\StoreRegistryRequest;
use App\Http\Requests\Api\Registry\UpdateRegistryRequest;
use App\Http\Resources\Api\RegistryResource;
use App\Http\Services\Api\RegistryService;
use App\Models\Api\Registry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
class RegistryController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'parent_id' => 'sometimes|nullable|integer|exists:registries,id',
            'registry_type'  => 'sometimes|string|in:asset,custom',
            'search' => 'sometimes|nullable|string',
            'with' => 'sometimes|nullable',
        ]);
        return RegistryResource::collection(RegistryService::get($data));
    }

    /**
     * @return JsonResponse
     */
    public function get(): JsonResponse
    {
        return new JsonResponse(RegistryService::getAll());
    }

    /**
     * @param StoreRegistryRequest $request
     * @return RegistryResource
     */
    public function store(StoreRegistryRequest $request): RegistryResource
    {
        $data = array_merge($request->validated());
        $registry = RegistryService::store($data);
        return RegistryResource::make($registry);
    }

    /**
     * @param Registry $registry
     * @return RegistryResource
     */
    public function show(Registry $registry): RegistryResource
    {
        return RegistryResource::make($registry);
    }


    /**
     * @param UpdateRegistryRequest $request
     * @param Registry $registory
     * @return RegistryResource
     */
    public function update(UpdateRegistryRequest $request, Registry $registory): RegistryResource
    {
        $reg = RegistryService::update($request, $registory);
        return RegistryResource::make($reg);

    }


    /**
     * @param Registry $registory
     * @return JsonResponse
     */
    public function destroy(Registry $registory): JsonResponse
    {
       RegistryService::deleteRecursively($registory);

        return response()->json(['message' => 'Registry deleted successfully']);
    }
}
