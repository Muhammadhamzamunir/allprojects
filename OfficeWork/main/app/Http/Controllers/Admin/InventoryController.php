<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SpecialOrderStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\InventoryItemService;
use App\Http\Services\Database\InventoryService;
use App\Http\Services\Database\SpecialOrderService;
use App\Imports\InventoryImport;
use App\Models\Admin\Inventory;
use App\Models\Admin\InventoryItem;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InventoryController extends Controller
{
    /**
     * @return View
     */
    public function index(Request $request): View
    {
        $inventories = InventoryService::build()->getInventories();
        return view('dashboard.pages.inventory._all')->with(['inventories' => $inventories]);
    }

    /**
     * @param $item
     * @return JsonResponse
     */
    public function show($item): JsonResponse
    {
        $inventory_item = InventoryItemService::query()->where('id', $item)->with(['inventory.tax_class', 'branch_inventory'])->first();
        $inventory = $inventory_item->inventory;
        $branch_inventory =  $inventory_item->branch_inventory->where('business_branch_id', app('branch')?->id)->first();

        $tax_class = $inventory->tax_class;
        $taxes = app('taxes');
        if(!is_null($tax_class)){
            $taxes = $tax_class->tax->filter(function ($tax){
                return ($tax->active && $tax->default);
            });
        }
        return response()->json([
            'inventory_item' => $inventory_item,
            'serial_numbers' => $inventory_item->serial_numbers->pluck('serial_number')->toArray(),
            'inventory' => $inventory,
            'branch_inventory' => $branch_inventory,
            'taxes' => $taxes
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function needToOrder(): Factory|View|Application
    {
        $businessBranch = app('branch');

        $query = InventoryItem::query();

        // Include items that either don't have a purchase order or have a purchase order not in 'draft' or 'sent' status
        $query->where(function ($query) use ($businessBranch) {
            // Conditionally check for purchase orders only if the branch is the main branch
            if ($businessBranch->main) {
                $query->whereDoesntHave('purchase_order_item.purchase_order')
                    ->orWhereHas('purchase_order_item.purchase_order', function ($query) use ($businessBranch) {
                        $query->where('business_branch_id', $businessBranch->id)
                            ->whereNotIn('status', ['draft', 'ordered']);
                    });
            }
        });
        // Start by targeting items based on branch inventory status
        $query->whereHas('branch_inventory', function ($query) use ($businessBranch) {
            $query->where('business_branch_id', $businessBranch->id)
                ->whereIn('status', ['out of stock', 'low stock']);
        })->orWhereHas('special_order', function ($query) use ($businessBranch) {
            $query->where('business_branch_id', $businessBranch->id)
                ->whereIn('status', [SpecialOrderStatusEnum::NOT_ORDERED->value]);
        });



        // Optionally include items based on special orders or inventory transfers as per your original logic
//        $query->orWhereHas('special_order', function ($query) use ($businessBranch){
//            $query->where('business_branch_id', $businessBranch->id)->whereIn('status', ['not ordered']);
//        });

        $inventory_items = $query->latest()->get();
        $special_orders =  SpecialOrderService::query()->currentBranch()->whereDoesntHave('purchase_order')->latest()->get();

        return view('dashboard.pages.inventory.need-to-order._all')->with([
            'inventory_items' => $inventory_items,
            'special_orders' => $special_orders,
        ]);
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return view('dashboard.pages.inventory.add-inventory');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function scan(Request $request): JsonResponse
    {
        try{
            $inventory_item = InventoryItemService::query()->where('upc', $request->barcode)->whereHas('branch_inventory', function ($query) use ($request) {
                return $query->where('business_branch_id', app('branch')?->id);
            })->firstOrFail();

            $inventory = $inventory_item->inventory;
            $name = $inventory?->name;
            if ("matrix_item" == $inventory->inventory_type){
                foreach($inventory_item->item_attributes->sortbyDesc('created_at') as $attr){
                    $name = $name.' '.ucwords($attr->attr_val);
                }
            }

            $branch_inventory = $inventory_item?->branch_inventory->where('business_branch_id', app('branch')?->id)->first();

            return response()->json(['data' => [
                'id' => $inventory_item?->id,
                'name' => $name,
                'type' => $inventory->type,
                'sale_price' => $branch_inventory?->price,
                'subtotal' => $branch_inventory?->price,
                'status' => $branch_inventory?->status,
            ]]);
        }catch (\Exception $e){
            return response()->json(['errors' => 'Not Found', 'message' => $e->getMessage()], $e->getCode());
        }
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $data = InventoryService::build()->search($request);
        return response()->json($data);
    }

    /**
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $this->validateRequest($request);
//        $this->handleMatrixItemType($request);
        if($request->has('order_type')){
            $inventory = InventoryService::build()->onlineOrderInventory($request);
        }else{
            $inventory = InventoryService::build()->createInventory($request);
        }
        return $this->handleResponse($request, $inventory);
    }

    /**
     * @param Inventory $inventory
     * @return View
     */
    public function edit(Inventory $inventory): View
    {
        return view('dashboard.pages.inventory.add-inventory')->with(['inventory' => $inventory]);
    }

    /**
     * @param Request $request
     * @param Inventory $inventory
     * @return JsonResponse|RedirectResponse
     */
    public function update(Request $request, Inventory $inventory): JsonResponse|RedirectResponse
    {
        $request->validate([
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            "type" => "required|string",
            "name" => "required|string",
        ]);

        if ($request->input('inventory_type') == 'matrix_item') {
            $rules = [];
            $request_matrix_data = json_decode($request->matrix_data, true);
            foreach ($request_matrix_data as $key => $value) {
                $rules[$key] = 'required|array|min:1';
                $rules[$key . '.*'] = 'required|array|min:1';
            }
            $validator = Validator::make($request_matrix_data, $rules);

            if ($validator->fails()) {
                // Handle validation failure
                return response()->json(['errors' => $validator->errors()], 422);
            }
        }
        $inventory = InventoryService::build()->updateInventory($request, $inventory);
        return redirect()->route('inventory.index');
    }

    /**
     * @param Inventory $inventory
     * @return RedirectResponse
     */
    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->inventory_item()->delete();
        $inventory->delete();
        return redirect()->route('inventory.index');
    }

    /**
     * @return BinaryFileResponse
     */
    public function downloadSampleSheet(): BinaryFileResponse
    {
        $filename = 'sample_inventory.xlsx';
        $path = storage_path('app/public/'. $filename);

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel'
        ];

        return response()->download($path, $filename, $headers);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'inventory' => 'required|mimes:xlx,xlsx,xls|max:2048'
        ]);

        try {
            Excel::import(new InventoryImport(), $request->file('inventory'));
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            Log::error($e->getCode().': '.$e->getMessage());
            foreach ($failures as $failure) {
                Log::error($failure->row().' | '.$failure->attribute().' | '.$failure->errors().' | '.$failure->values());
            }
            return response()->json(['message' => $e->getMessage(), 'error' => $failures], $e->getCode());
        }
        return response()->json(['message' => 'Data has been imported successfully']);
    }

    /**
     * @param $request
     * @return void
     */
    private function validateRequest($request): void
    {
        $validationRules = [
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            "name" => "required|string|unique:inventories"
        ];
        $request->validate($validationRules);
    }

    /**
     * @param $request
     * @return void
     */
    private function handleMatrixItemType($request): void
    {
        if ($request->input('inventory_type') == 'matrix_item') {
            $rules = $this->buildValidationRules($request->matrix_data);
            $validator = Validator::make($request->matrix_data, $rules);

            if ($validator->fails()) {
                response()->json(['errors' => $validator->errors()], 422);
            }
        }
    }

    /**
     * @param $matrixData
     * @return array
     */
    private function buildValidationRules($matrixData): array
    {
        $rules = [];
        $requestMatrixData = json_decode($matrixData, true);

        foreach ($requestMatrixData as $key => $value) {
            $rules[$key] = 'required|min:1';
            $rules[$key . '.*'] = 'required|min:1';
        }

        return $rules;
    }

    /**
     * @param $request
     * @param $inventory
     * @return JsonResponse|RedirectResponse
     */
    private function handleResponse($request, $inventory): JsonResponse|RedirectResponse
    {
        if ($request->ajax()) {
            $inventory_item = $inventory->inventory_item->first();
            return response()->json(['data' => [
                'id' => $inventory_item->id,
                'status' => $inventory->status,
            ]]);
        }

        return redirect()->route('inventory.index');
    }

}
