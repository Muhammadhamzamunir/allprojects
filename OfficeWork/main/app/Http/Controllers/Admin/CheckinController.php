<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\CheckinService;
use App\Models\Admin\Checkin;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class CheckinController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $checkins = CheckinService::build()->getAllCheckins();
        return view('dashboard.pages.checkin._all')->with(['checkins' => $checkins]);
    }

    /**
     * @return Factory|View|Application
     */
    public function walkin(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        return view('dashboard.pages.checkin.add-walkin-checkin');
    }


    /**
     * @return Application|Factory|\Illuminate\Contracts\View\View
     */
    public function create(): \Illuminate\Contracts\View\View|Factory|Application
    {
        return view('dashboard.pages.checkin.add-walkin-checkin');
    }

    /**
     * @param Request $request
     * @return JsonResponse|Response
     */
    public function store(Request $request): Response|JsonResponse
    {
       return CheckinService::build()->store($request);
    }

    /**
     * @param Checkin $checkin
     * @return Application|Factory|\Illuminate\Contracts\View\View
     */
    public function show(Checkin $checkin): Factory|\Illuminate\Contracts\View\View|Application
    {
        return view('dashboard.pages.checkin.add-walkin-checkin')->with(['checkin' => $checkin]);
    }

    /**
     * @param Request $request
     * @param Checkin $checkin
     * @return Application|Factory|\Illuminate\Contracts\View\View
     */
    public function edit(Request $request, Checkin $checkin)
    {
        return view('dashboard.pages.checkin.edit-checkin')->with(['checkin' => $checkin, 'redirect' => $request->redirect]);
    }

    public function update(Request $request, Checkin $checkin)
    {
        $checkin->update([
            'status' =>  $request->status,
            'timer' =>  $request->timer,
            'timer_status' =>  $request->timer_status,
            'technician_id' => $request->technician_id,
        ]);

        $ticket = $checkin->ticket->first();
        Helper::Log($ticket, 'Diagnostics Started', 'info', Auth::user()->full_name . ' moved Item for Diagnostics', 'tools');
        return response()->json(['data' => $checkin]);
    }


//    /**
//     * @param Request $request
//     * @param Checkin $checkin
//     * @return Factory|\Illuminate\Contracts\View\View|Application
//     */
//    public function start(Request $request, Checkin $checkin): Factory|\Illuminate\Contracts\View\View|Application
//    {
//        return view('dashboard.pages.checkin.start-checkin')->with(['checkin' => $checkin, 'redirect' => $request->redirect]);
//    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Checkin  $checkin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Checkin $checkin)
    {
        $checkin->status = "archived";
        $checkin->update();
        $checkins = CheckinService::build()->getAllCheckins();
        return redirect()->back()->with(['checkins' => $checkins]);
    }
}
