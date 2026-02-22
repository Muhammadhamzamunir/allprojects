<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\ItemOptionService;
use App\Models\Admin\ItemOption;
use Illuminate\Http\Request;

class ItemOptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->has('search_item_type')){
            return response()->json(['data' => ItemOptionService::build()->getBrand($request->search_item_type)]);
        }

        if ($request->has('search_brand')){
            return response()->json(['data' => ItemOptionService::build()->getModel($request->search_brand)]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        ItemOptionService::build()->new($request);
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
            ItemOptionService::build()->store($item);
        });
    }
}
