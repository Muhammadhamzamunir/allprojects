<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\ItemProblemService;
use App\Models\Admin\ItemProblem;
use Illuminate\Http\Request;

class ItemProblemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->has('search_keyword')){
            return response()->json(['data' => ItemProblemService::build()->get($request->search_keyword)]);
        }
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
        collect($request->all())->each(function ($item){
            ItemProblemService::build()->store($item);
        });
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\ItemProblem  $itemProblem
     * @return \Illuminate\Http\Response
     */
    public function show(ItemProblem $itemProblem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\ItemProblem  $itemProblem
     * @return \Illuminate\Http\Response
     */
    public function edit(ItemProblem $itemProblem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\ItemProblem  $itemProblem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ItemProblem $itemProblem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\ItemProblem  $itemProblem
     * @return \Illuminate\Http\Response
     */
    public function destroy(ItemProblem $itemProblem)
    {
        //
    }
}
