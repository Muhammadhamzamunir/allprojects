<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\InventoryCategoryService;
use App\Http\Services\Database\RepairService;
use App\Http\Services\Database\ServiceService;
use App\Models\Admin\Service;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        $services = RepairService::query()->get();
        return view('dashboard.pages.inventory.services._all')->with(['services' => $services]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.inventory.services.add');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:services,name',
            'charges' => 'required'
        ]);
        DB::transaction(function() use ($request, &$service) {
            RepairService::build()->create($request);
        });
        return redirect()->route('services.index');
    }

    public function edit(Service $service): View|Factory|Application
    {
        return view('dashboard.pages.inventory.services.add')->with(['service' => $service]);
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:services,name,'.$service->id,
            'charges' => 'required'
        ]);
        DB::transaction(function() use ($request, &$service) {
            RepairService::build()->update($request, $service);
        });
        return redirect()->route('services.index');
    }

    /**
     * @param Service $service
     * @return RedirectResponse
     */
    public function destroy(Service $service): RedirectResponse
    {
        $service->forceDelete();
        return redirect()->route('services.index');
    }
}
