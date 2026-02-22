<?php

namespace App\Http\Controllers;

use App\Http\Services\Database\AfterSalesActionService;
use App\Models\Admin\AfterSalesActions;
use Illuminate\Http\Request;

class AfterSalesActionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sale_actions = AfterSalesActionService::build()->get();
        return view('dashboard.pages.sale.after-sales._all')->with(['sale_actions' => $sale_actions]);    }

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
     * @param  \App\Models\Admin\AfterSalesActions  $afterSalesActions
     * @return \Illuminate\Http\Response
     */
    public function show(AfterSalesActions $afterSalesActions)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\AfterSalesActions  $afterSalesActions
     * @return \Illuminate\Http\Response
     */
    public function edit(AfterSalesActions $afterSalesActions)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\AfterSalesActions  $afterSalesActions
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AfterSalesActions $afterSalesActions)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\AfterSalesActions  $afterSalesActions
     * @return \Illuminate\Http\Response
     */
    public function destroy(AfterSalesActions $afterSalesActions)
    {
        //
    }
}
