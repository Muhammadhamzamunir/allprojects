<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\InventoryService;
use App\Http\Services\Database\InventoryTransferService;
use App\Models\Admin\InventoryTransfer;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transfers = InventoryTransferService::build()->get();
        return view('dashboard.pages.inventory.transfers._all')->with(['transfers' => $transfers]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.inventory.transfers.add');
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        InventoryTransferService::build()->store($request);
        return redirect()->route('transfer.index');
    }


    /**
     * @param Request $request
     * @param InventoryTransfer $transfer
     * @return View|RedirectResponse
     */
    public function edit(Request $request, InventoryTransfer $transfer): View|RedirectResponse
    {
        if ($request->has('status')){
            $status = $request->status;
            if ($status == 'received'){
                InventoryTransferService::build()->markReceived($transfer);
            }
            if ($status == 'approve'){
                InventoryTransferService::build()->approveTransfer($transfer);
            }
            if ($status == 'reject'){
                InventoryTransferService::build()->cancelTransfer($transfer);
            }
            return redirect()->route('transfer.index');
        }
        return view('dashboard.pages.inventory.transfers.edit')->with([
            'transfer' => $transfer,
            'transfer_items' => $transfer->inventory_transfer_item
        ]);
    }

    public function update(Request $request, InventoryTransfer $transfer)
    {
        InventoryTransferService::build()->update($request, $transfer);
        return redirect()->back()->with([]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function transferBranches(Request $request): JsonResponse
    {
       $branches = InventoryService::build()->getTransferBranches(json_decode($request->items));
       return response()->json(['data' => $branches]);
    }
}
