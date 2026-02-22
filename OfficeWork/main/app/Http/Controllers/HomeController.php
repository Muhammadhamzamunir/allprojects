<?php

namespace App\Http\Controllers;

use App\Facades\Helper;
use App\Models\Admin\BusinessBranch;
use App\Models\Admin\Ticket;
use App\Models\Admin\User;
use App\Models\Admin\WorkRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * @return View
     */
    public function index(): View
    {
        return view('home');
    }

    /**
     * @param Request $request
     * @param $branch
     * @return RedirectResponse
     */
    public function switchBranch(Request $request, BusinessBranch $branch): RedirectResponse
    {
        session()->put('business_branch', $branch);
        return redirect()->back();
    }

    public function switchRegister()
    {

    }

    /**
     * @param Request $request
     * @param $model
     * @return array|string|void
     */
    public function getUniqueId(Request $request, $model){
        if ($model != 'Invoice'){
            $latest_model = app("App\Models\Admin\\$model")::withTrashed()->where('business_branch_id', '=', app('branch')->id)->latest()->first();
            $uid = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
        }
        switch ($model){
            case 'Checkin':
                return "CHK".$uid;

            case 'Quote':
                return "QT".$uid;

            case 'CustomerQuote':
                return "QTE".$uid;

            case 'WorkOrder':
                return "WOR".$uid;

            case 'Sale':
                return "INV".$uid;

            case 'Invoice':
                $latest_model = app("App\Models\\$model")::withTrashed()->where('business_branch_id', '=', app('branch')->id)->latest()->first();
                $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
                return "INV".$id;
        }
    }

    public function demo(Request $request){
        dd($request->all());
    }
}
