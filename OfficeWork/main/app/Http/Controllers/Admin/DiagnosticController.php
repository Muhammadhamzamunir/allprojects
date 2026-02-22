<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\DiagnosticService;
use App\Http\Services\Database\CheckinService;
use App\Http\Services\Database\CustomerQuoteService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\TicketTeamService;
use App\Http\Services\Database\WorkOrderService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\Diagnostic;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mockery\Matcher\Not;
use ZipStream\Test\DataDescriptorTest;

class DiagnosticController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $assessments = DiagnosticService::build()->getAllAssessments();
        return view('dashboard.pages.diagnostics._all')->with(['assessments' => $assessments]);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $result  = DiagnosticService::build()->store($request);
        return response()->json($result);
    }

    /**
     * @param Request $request
     * @param Diagnostic $diagnostic
     * @return Application|Factory|View
     */
    public function edit(Request $request, Diagnostic $diagnostic): Factory|View|Application
    {
        return view('dashboard.pages.diagnostics.edit-convert-to-diagnostics')->with(['diagnostic' => $diagnostic, 'redirect' => $request->redirect]);
    }


    /**
     * @param Request $request
     * @param Diagnostic $diagnostic
     * @return JsonResponse
     */
    public function update(Request $request, Diagnostic $diagnostic): JsonResponse
    {
        $diagnostic->status = $request->status;
        $diagnostic->timer = $request->timer;
        $diagnostic->timer_status = $request->timer_status;
        $diagnostic->technician()->associate($request->technician_id);
        $diagnostic->update();
        return response()->json(['data' => $request->$diagnostic]);
    }


    /**
     * @param Diagnostic $diagnostic
     * @return RedirectResponse
     */
    public function destroy(Diagnostic $diagnostic): RedirectResponse
    {
        $diagnostic->delete();
        return redirect()->route('diagnostics.index');
    }
}
