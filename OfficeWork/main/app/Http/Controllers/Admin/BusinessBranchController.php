<?php

namespace App\Http\Controllers\Admin;

use App\Events\RegisterBranch;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\TransactionRegisterService;
use App\Models\Admin\BusinessBranch;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BusinessBranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = BusinessBranchService::build()->getCurrentBusinessBranches();
        return view('dashboard.pages.branches._all')->with(['branches' => $branches]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.pages.branches.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::transaction(function () use ($request){
            if ($request->has('main')){
                $branches =  BusinessBranchService::build()->getCurrentBusinessBranches();
                foreach ($branches as $branch){
                    $branch->main = false;
                    $branch->update();
                }
            }
            $business_branch = BusinessBranchService::build()->createBusinessBranch($request->merge([
                'main' => $request->has('main')
            ]));

            $register = TransactionRegisterService::build()->create([
                'name' =>  'Register 1',
                'business_branch_id' => $business_branch->id,
            ]);

            $register->users()->sync(Auth::id());
            event(new RegisterBranch(['branch' => $business_branch ]));
        });

        return redirect()->route('settings.locations.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\BusinessBranch  $businessBranch
     * @return \Illuminate\Http\Response
     */
    public function show(BusinessBranch $businessBranch)
    {
        //
    }


    /**
     * @param BusinessBranch $branch
     * @return Factory|View|Application
     */
    public function edit(BusinessBranch $location):\Illuminate\Contracts\View\View
    {
        return view('dashboard.pages.branches.create')->with(['branch' => $location]);
    }



    public function update(Request $request, BusinessBranch $location)
    {
        if ($request->has('main')){
            $branches =  BusinessBranchService::build()->getCurrentBusinessBranches();
            foreach ($branches as $branch){
                $branch->main = false;
                $branch->update();
            }
        }
        BusinessBranchService::build()->createBusinessBranch($request->merge([
        'main' => $request->has('main')
    ]), $location);
        return redirect()->route('settings.locations.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\BusinessBranch  $businessBranch
     * @return \Illuminate\Http\Response
     */
    public function destroy(BusinessBranch $location)
    {
        $location->delete();
        return redirect()->route('settings.locations.index');
    }
}
