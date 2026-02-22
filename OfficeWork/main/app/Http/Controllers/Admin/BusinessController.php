<?php

namespace App\Http\Controllers\Admin;

use App\Events\RegisterBusinsess;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessService;
use App\Models\Admin\Business;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BusinessController extends Controller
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
        return view('dashboard.pages.business.manage');
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'business_name' => ['required', 'string'],
            'business_email' => ['required', 'string', 'email', 'max:255'],
            'business_phone' => ['required', 'string'],
            'address' => ['required', 'string'],
            'state' => ['string'],
            'country' => ['string'],
            'city' => ['string'],
            'postcode' => ['string'],
        ]);

        DB::transaction(function () use($request, &$user){
            $business = BusinessService::build()->createBusiness($request);

            $business_branch = BusinessBranchService::build()->createBusinessBranch($request->merge([
                'branch_name' => 'main',
                'branch_email' => $request->business_email,
                'branch_phone' =>  $request->business_phone,
            ]));

            $user = Auth::user();
            $user->business_branch_users()->attach($business_branch->id);

            $request->session()->put('business_branch', Auth::user()->business_branch_users()->first());
        });

        return redirect()->route('dashbaord');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function show(Business $business)
    {
        return view('dashboard.pages.business.manage');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function edit(Business $business)
    {
         return view('dashboard.pages.business.edit')->with(['business' => $business]);
    }


    /**
     * @param Request $request
     * @param Business $business
     * @return RedirectResponse
     */
    public function update(Request $request, Business $business): RedirectResponse
    {
        $request->validate([
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        BusinessService::build()->updateBusiness($request, $business);
        return redirect()->back()->with(['success' => 'Updated Successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function destroy(Business $business)
    {
        //
    }
}
