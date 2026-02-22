<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\SpecialOrderService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class SpecialOrderController extends Controller
{
    public function index(): View|Factory|Application
    {
        $specialOrders =  SpecialOrderService::build()->get();
        return view('dashboard.pages.inventory.special-order._all')->with(['specialOrders' => $specialOrders]);
    }
}
