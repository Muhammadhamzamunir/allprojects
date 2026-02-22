<?php

namespace App\Http\Controllers\Api;

use App\Enums\InvoiceStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Api\Invoice\UpdateInvoiceRequest;
use App\Http\Resources\Api\ExpenseResource;
use App\Http\Resources\Api\InvoiceResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\InvoiceService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Admin\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{


    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $invoices = InvoiceService::getInvoices($request);
        $preferences =  UserTablePreferenceService::get('invoices');
        return InvoiceResource::collection($invoices)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function orderInvoices(Request $request)
    {
        $data = $request->validate([
            'work_order_id' => 'nullable|exists:work_orders,id',
        ]);
        $invoices = InvoiceService::get($data);
        return InvoiceResource::collection($invoices);
    }

    /**
     * @param StoreInvoiceRequest $request
     * @return InvoiceResource
     */
    public function store(StoreInvoiceRequest $request): InvoiceResource
    {
        $invoice = InvoiceService::create($request->validated());
        return InvoiceResource::make($invoice);
    }

    /**
     * @param Invoice $invoice
     * @return InvoiceResource
     */
    public function show(Invoice $invoice): InvoiceResource
    {
        return InvoiceResource::make($invoice);
    }

    /**
     * @param UpdateInvoiceRequest $request
     * @param Invoice $invoice
     * @return InvoiceResource
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): InvoiceResource
    {
        $invoice = InvoiceService::update($request, $invoice);
        return InvoiceResource::make($invoice);
    }

    /**
     * @param Invoice $invoice
     * @return JsonResponse
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        $invoice->delete();
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
