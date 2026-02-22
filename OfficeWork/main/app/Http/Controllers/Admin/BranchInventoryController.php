<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\BranchInventory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\BranchInventory  $branchInventory
     * @return \Illuminate\Http\Response
     */
    public function show(BranchInventory $branchInventory)
    {
        //
    }


    /**
     * @param Request $request
     * @param BranchInventory $branchInventory
     * @return RedirectResponse
     */
    public function edit(Request $request, BranchInventory $branchInventory)
    {
        DB::transaction(function () use ($request, $branchInventory){
            $online_orders = $branchInventory?->inventory_online_order->last();
            $online_orders->delete();

            if($request->action == "received"){
                $branchInventory->in_stock_quantity +=  ((int)$request->order_qty -  (int)$branchInventory->in_order_quantity);
                $branchInventory->status =   'In Stock';
                $branchInventory->update();
            }

            /* Update => Make WorkOrder waiting for these parts Ready*/
            if (isset($branchInventory->inventory_item)) {
                $branchInventory->inventory_item->quote_item->map(function ($item){
                    $ticket =  $item->quote->ticket->first();
                    $workOrder =  $ticket?->work_order->first();
                    if(isset($workOrder) && 'waiting for parts' == $workOrder->status){
                        $workOrder->status = 'ready';
                        $workOrder->update();
                    }
                });
            }
        });

        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\BranchInventory  $branchInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BranchInventory $branchInventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\BranchInventory  $branchInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(BranchInventory $branchInventory)
    {
        //
    }
}
