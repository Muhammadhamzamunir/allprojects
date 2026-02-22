<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Quote\StoreQuoteRequest;
use App\Http\Requests\Api\Quote\UpdateQuoteRequest;
use App\Http\Resources\Api\QuoteResource;
use App\Http\Services\Api\FaultItemService;
use App\Http\Services\Api\QuoteService;
use App\Models\Admin\Quote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class QuoteController extends Controller
{

    public function index()
    {
        //
    }



    public function store(StoreQuoteRequest $request)
    {
        $data = $request->validated();
        $faultItem = FaultItemService::build()->find(data_get($data, 'fault_item_id'));
        $quote = QuoteService::query()->store($data, $faultItem);
        $faultItem->quote()->save($quote);
        return QuoteResource::make($quote);
    }


    public function show(Quote $quote)
    {
        return QuoteResource::make($quote);
    }


    public function update(UpdateQuoteRequest $request, Quote $quote)
    {

    }

    public function destroy(Quote $quote)
    {

    }
}
