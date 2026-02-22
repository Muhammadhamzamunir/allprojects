<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\DiagnosticService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\Diagnostic;
use App\Models\Admin\Attachment;
use App\Models\Admin\Quote;
use App\Models\Admin\Ticket;
use App\Models\Admin\WorkRequest;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quotes = QuoteService::build()->getAllQuotes();
        return view('dashboard.pages.quote._all')->with(['quotes' => $quotes]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.pages.quote.add');
    }


    /**
     * @param Quote $quote
     * @return Application|Factory|View
     */
    public function edit(Quote $quote): View|Factory|Application
    {
        return view('dashboard.pages.quote.add')->with(['quote' => $quote]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Quote  $quote
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quote $quote)
    {
        $quote->delete();
        return redirect()->route('quote.index');
    }
}
