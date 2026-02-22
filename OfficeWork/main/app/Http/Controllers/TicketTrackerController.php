<?php

namespace App\Http\Controllers;

use App\Models\Admin\BusinessBranch;
use App\Models\Admin\Customer;
use App\Models\Admin\Ticket;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TicketTrackerController extends Controller
{
    /**
     * @param Request $request
     * @param Ticket $ticket
     * @return View
     */
    public function __invoke(Request $request, Ticket $ticket): View
    {
        return view('ticket-tracker')->with(['ticket' => $ticket]);
    }
}
