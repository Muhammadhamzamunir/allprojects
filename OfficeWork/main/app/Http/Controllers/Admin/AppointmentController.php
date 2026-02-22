<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Appointment;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AppointmentController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function __invoke(): Factory|View|Application
    {
//        dd(   $token = Session::get('token'));
        return view('dashboard.pages.appointments.schedule');
    }
}
