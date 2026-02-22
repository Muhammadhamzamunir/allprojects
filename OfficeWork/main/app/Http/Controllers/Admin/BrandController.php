<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\BrandService;
use App\Http\Services\Database\VendorService;
use App\Models\Admin\Brand;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{

    /**
     * @return Application|Factory|View
     */
    public function index(): Factory|View|Application
    {
        $brands = BrandService::query()->get();
        return view('dashboard.pages.inventory.brands._all')->with(['brands' => $brands]);
    }


    /**
     * @return Application|Factory|View
     */
    public function create(): Factory|View|Application
    {
        return view('dashboard.pages.inventory.brands.add');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:brands,name'
        ]);

        BrandService::query()->store($request);
        return redirect()->route('brands.index');
    }

    /**
     * @param Brand $brand
     * @return Factory|View|Application
     */
    public function edit(Brand $brand): Factory|View|Application
    {
        return view('dashboard.pages.inventory.brands.add')->with(['brand' => $brand]);

    }

    /**
     * @param Request $request
     * @param Brand $brand
     * @return RedirectResponse
     */
    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:brands,name,'.$brand->id
        ]);

        BrandService::query()->update($request, $brand);
        return redirect()->route('brands.index');
    }

    /**
     * @param Brand $brand
     * @return RedirectResponse
     */
    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();
        return redirect()->route('brands.index');
    }
}
