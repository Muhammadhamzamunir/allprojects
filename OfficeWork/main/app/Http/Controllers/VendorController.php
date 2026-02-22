<?php

namespace App\Http\Controllers;

use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\VendorService;
use App\Models\Admin\Vendor;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{

    public function index()
    {
        $vendors = VendorService::build()->get();
        return view('dashboard.pages.inventory.vendors._all')->with(['vendors' => $vendors]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.inventory.vendors.add');
    }


    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email:rfc,dns|indisposable|unique:vendors,email',
            'phone' => 'required|unique:vendors,phone',
            'secondary_phone' => 'nullable|unique:vendors,secondary_phone',
            'representative_email' => 'nullable|unique:vendors,representative_email',
            'representative_phone' => 'nullable|unique:vendors,representative_phone',
        ]);

        VendorService::build()->store($request);
        if ($request->ajax()){
            $vendors = VendorService::build()->get();
            return response()->json(['data' => $vendors]);
        }
        return redirect()->route('vendor.index');
    }

    /**
     * @param Vendor $vendor
     * @return Application|Factory|View
     */
    public function edit(Vendor $vendor): View|Factory|Application
    {
        return view('dashboard.pages.inventory.vendors.add')->with(['vendor' => $vendor]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email:rfc,dns|indisposable|unique:vendors,email,'.$vendor->id,
            'phone' => 'required|unique:vendors,phone,'.$vendor->id,
            'secondary_phone' => 'unique:vendors,secondary_phone,'.$vendor->id,
            'representative_email' => 'nullable|unique:vendors,representative_email,'.$vendor->id,
            'representative_phone' => 'nullable|unique:vendors,representative_phone,'.$vendor->id,
        ]);

        VendorService::build()->update($request, $vendor);
        return redirect()->route('vendor.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vendor $vendor)
    {
        //
    }
}
