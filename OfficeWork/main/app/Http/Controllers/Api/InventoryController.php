<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Inventory\StoreInventoryRequest;
use App\Http\Requests\Api\Inventory\UpdateInventoryRequest;
use App\Http\Resources\Api\InventoryResource;
use App\Http\Resources\Api\SpecialOrderResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\InventoryService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Imports\InventoryImport;
use App\Models\Admin\Inventory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InventoryController extends Controller
{


    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $inventories = InventoryService::getInventories($request);
        $preferences = [];
        if($request->input('table')){
            $preferences =  UserTablePreferenceService::get($request->input('table'));
        }
        return InventoryResource::collection($inventories);
    }

    public function getSerialNumber(Request $request): JsonResponse
    {
        $data = $this->validate($request, [
            'quantity' => ['sometimes', 'nullable', 'integer'],
            'type' => ['sometimes', 'nullable', 'string', 'in:product,asset'],
            'template' => ['sometimes', 'nullable', 'string', 'max:16'],
            'branch_inventory_id' => ['sometimes', 'nullable', 'uuid'],
        ]);

        $serialNumbers = InventoryService::getOrGenerateSerialNumbers($data);
        
        return response()->json(['data' => $serialNumbers]);
    }

    /**
     * @return JsonResponse
     */
    public function inventoryFilters(): JsonResponse
    {
        $filters = InventoryService::filters();
        return response()->json($filters);
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     * @throws ValidationException
     */
    public function needToOrders(Request $request): AnonymousResourceCollection
    {
        $this->validate($request , $data = [
            'count' => ['integer'],
            'page' => ['integer']
        ]);
        $preferences =  UserTablePreferenceService::get('need_to_orders');
        $inventories = InventoryService::getNeedToOrders($request);
        return InventoryResource::collection($inventories)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function lowStockReport(Request $request): AnonymousResourceCollection
    {
        $this->validate($request, [
            'vendors' => ['array'],
            'vendors.*' => ['uuid'],
            'report_types' => ['array'],
            'report_types.*' => ['string', 'in:reorder points,special orders,transfer requests'],
            'branches' => ['array'],
            'branches.*' => ['uuid']
        ]);

        $inventories = InventoryService::lowStockOrders($request);
        return InventoryResource::collection($inventories);
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     * @throws ValidationException
     */
    public function specialOrders(Request $request): AnonymousResourceCollection
    {
        $this->validate($request , $data = [
            'count' => ['integer'],
            'page' => ['integer']
        ]);

        $specialOrders = InventoryService::getSpecialOrders($request);
        $preferences =  UserTablePreferenceService::get('special_orders');
        return SpecialOrderResource::collection($specialOrders)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     * @throws ValidationException
     */
    public function search(Request $request): AnonymousResourceCollection
    {
        $this->validate($request , $data = [
            'count' => ['integer'],
            'page' => ['integer']
        ]);

        $inventories = InventoryService::search($request, $data);
        $preferences =  UserTablePreferenceService::get('inventory');
        if($request->has('count')){
            return InventoryResource::collection($inventories)->additional([
                'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
            ]);
        }
        return InventoryResource::collection($inventories)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @return BinaryFileResponse
     */
    public function downloadSampleSheet(): BinaryFileResponse
    {
        $filename = 'sample_inventory.xlsx';
        $path = base_path('storage/app/public/' . $filename);
        if (!file_exists($path)) {
            Log::error("File not found at path: $path");
            abort(404, 'File not found!');
        }

        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];

        return response()->download($path, $filename, $headers);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|mimes:xlx,xlsx,xls|max:2048'
        ]);

            $import = new InventoryImport();

            Excel::import($import, $request->file('file'));

            $response = ['message' => 'Data has been imported successfully'];

            if (!empty($import->getFailures())) {
                $response['message'] = 'Import completed with some errors';
                $response['errors'] = $import->getFailures();
                return response()->json($response, 422);
            }

            if (!empty($import->getErrors())) {
                $response['message'] = 'Import completed with some errors';
                $response['system_errors'] = $import->getErrors();
                return response()->json($response, 422);
            }

            return response()->json($response);

    }

    /**
     * @param StoreInventoryRequest $request
     * @return InventoryResource
     * @throws \Exception
     */
    public function store(StoreInventoryRequest $request): InventoryResource
    {
        $data = array_merge($request->validated(), [
            'business_branch_id' => $request->input('branch')
        ]);
        $inventory = InventoryService::store($data);
        return InventoryResource::make($inventory);
    }

    /**
     * @param Inventory $inventory
     * @return InventoryResource
     */
    public function show(Inventory $inventory): InventoryResource
    {
        return InventoryResource::make($inventory);
    }

    /**
     * @param UpdateInventoryRequest $request
     * @param Inventory $inventory
     * @return InventoryResource
     */
    public function update(UpdateInventoryRequest $request, Inventory $inventory): InventoryResource
    {
        $data = array_merge($request->validated(), [
            'business_branch_id' => $request->input('branch')
        ]);

        $inventory = InventoryService::update($data, $inventory);
        return InventoryResource::make($inventory);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        //
    }
}
