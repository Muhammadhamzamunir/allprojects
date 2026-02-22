<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderStatusEnum;
use App\Http\Services\Database\PurchaseOrderService;
use App\Models\Admin\PurchaseOrder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    private PurchaseOrderService $purchaseOrderService;

    public function __construct(PurchaseOrderService $service)
    {
        $this->purchaseOrderService = $service;
    }

    /**
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        $purchaseOrders =  PurchaseOrderService::build()->get();
        return view('dashboard.pages.inventory.purchase-order._all')->with(['purchaseOrders' => $purchaseOrders]);
    }


    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.inventory.purchase-order.edit');
    }

    public function store(Request $request)
    {
        PurchaseOrderService::build()->store($request);
        return redirect()->route('purchase-order.index');
    }

    /**
     * @param PurchaseOrder $purchaseOrder
     * @return Application|Factory|View
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        return view('dashboard.pages.inventory.purchase-order.edit')->with([
            'purchaseOrder' => $purchaseOrder,
            'purchaseOrderItems' => $purchaseOrder->purchase_order_item,
            'vendor' => $purchaseOrder->vendor,
        ]);
    }

    /**
     * @param Request $request
     * @param PurchaseOrder $purchaseOrder
     * @return RedirectResponse
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if($request->status === PurchaseOrderStatusEnum::ARCHIVED->value){
            $purchaseOrder->delete();
            return redirect()->route('purchase-order.index');
        }
        PurchaseOrderService::build()->update($request, $purchaseOrder);
        return redirect()->back()->with(['success' => 'Updated Successfully']);
    }


    /**
     * @param PurchaseOrder $purchaseOrder
     * @return void
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        //
    }
}
