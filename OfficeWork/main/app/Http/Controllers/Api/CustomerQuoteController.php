<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CustomerQuote\StoreCustomerQuoteRequest;
use App\Http\Resources\Api\CustomerQuote\CustomerQuoteResource;
use App\Http\Resources\Api\EstimateResource;
use App\Http\Resources\Api\WorkOrderResource;
use App\Http\Services\Api\CustomerQuoteService;
use App\Models\Admin\CustomerQuote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerQuoteController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'work_order_id' => 'nullable|exists:work_orders,id',
        ]);

        $customerQuotes = CustomerQuoteService::get($data);
        return EstimateResource::collection($customerQuotes);
    }


    /**
     * @param StoreCustomerQuoteRequest $request
     * @return EstimateResource|JsonResponse
     */
    public function store(StoreCustomerQuoteRequest $request): JsonResponse|EstimateResource
    {
        try {
            $quote = CustomerQuoteService::save($request->validated());
        }catch (\Exception $e){
            \Illuminate\Support\Facades\Log::error($e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
        return EstimateResource::make($quote);
    }

    public function convert(CustomerQuote $customer_quote): JsonResponse|WorkOrderResource
    {
        try {
            $workorder = $customer_quote->workOrder;
            $workorder = CustomerQuoteService::convert($workorder);
        }catch (\Exception $e){
            \Illuminate\Support\Facades\Log::error($e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
        $workorder->load([
            'lead.client.clientable',
            'lead.client.business',
            'references',
            'estimates',
            'orderType',
            'faultItems.faultItemTimers',
            'faultItems.status.status_group',
            'faultItems.quote.quoteItems',
            'faultItems.asset',
            'faultItems.registry'
        ]);

        return WorkOrderResource::make($workorder);
    }

    /**
     * @param CustomerQuote $customer_quote
     * @return EstimateResource
     */
    public function show(CustomerQuote $customer_quote): EstimateResource
    {
        return EstimateResource::make($customer_quote);
    }


    /**
     * @param Request $request
     * @param CustomerQuote $customer_quote
     * @return EstimateResource|JsonResponse
     */
    public function update(Request $request, CustomerQuote $customer_quote): JsonResponse|EstimateResource
    {
        try {
            $quote = CustomerQuoteService::update($request, $customer_quote);
        }catch (\Exception $e){
            return response()->json(['message' => $e->getMessage()]);
        }

        return EstimateResource::make($quote);
    }

    /**
     * @param CustomerQuote $customer_quote
     * @return JsonResponse
     */
    public function destroy(CustomerQuote $customer_quote): JsonResponse
    {
        $customer_quote->delete();
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
