<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\QuoteItem\DeleteQuoteItemRequest;
use App\Http\Requests\Api\QuoteItem\StoreMiscelleneousItemRequest;
use App\Http\Requests\Api\QuoteItem\StoreQuoteItemRequest;
use App\Http\Requests\Api\QuoteItem\StoreSubItemRequest;
use App\Http\Requests\Api\QuoteItem\UpdateQuoteItemRequest;
use App\Http\Resources\Api\QuoteItemResource;
use App\Http\Resources\Api\QuoteResource;
use App\Http\Services\Api\QuoteItemService;
use App\Models\Admin\QuoteItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuoteItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * @param StoreQuoteItemRequest $request
     * @return QuoteResource
     * @throws \Throwable
     */
    public function store(StoreQuoteItemRequest $request)
    {
        $quote = QuoteItemService::query()->create($request->validated());
        return QuoteResource::make($quote);
    }

    /**
     * @param StoreSubItemRequest $request
     * @return QuoteResource
     * @throws \Throwable
     */
    public function storeSubItems(StoreSubItemRequest $request)
    {
        $quote = QuoteItemService::query()->createSubItems($request->validated());
        return QuoteResource::make($quote);
    }

    /**
     * @param StoreMiscelleneousItemRequest $request
     * @return QuoteResource
     * @throws \Throwable
     */
    public function storeMiscellaneousItem(StoreMiscelleneousItemRequest $request)
    {
        $quote = QuoteItemService::query()->createMiscellaneousItem($request->validated());
        return QuoteResource::make($quote);
    }

    /**
     * @param QuoteItem $quote_item
     * @return QuoteItemResource
     */
    public function show(QuoteItem $quote_item)
    {
        return QuoteItemResource::make($quote_item);
    }

    /**
     * @param UpdateQuoteItemRequest $request
     * @param QuoteItem $quote_item
     * @return QuoteResource
     * @throws \Throwable
     */
    public function update(UpdateQuoteItemRequest $request, QuoteItem $quote_item)
    {
        $quote = QuoteItemService::query()->update($request->validated(), $quote_item);
        return QuoteResource::make($quote);
    }

    /**
     * @param DeleteQuoteItemRequest $request
     * @param QuoteItem $quote_item
     * @return QuoteResource
     * @throws \Throwable
     */
    public function destroy(DeleteQuoteItemRequest $request, QuoteItem $quote_item)
    {
        $quote = $quote_item->quote;
        QuoteItemService::query()->delete($request->validated(), $quote_item);
        return QuoteResource::make($quote);
    }
}
