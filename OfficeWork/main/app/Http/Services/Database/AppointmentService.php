<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Appointment;
use App\Models\Admin\PublicHolidays;
use App\Models\Admin\TicketTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AppointmentService
{
    /**
     * @return Appointment
     */
    public static function query(): Appointment
    {
        return new Appointment();
    }

    /**
     * @return AppointmentService
     */
    public static function build(): AppointmentService
    {
        return new self();
    }

    public function getCurrentBranchAppointments(){
        $appointments = $this->query()->whereHas('work_request', function ($work_request) {
            $work_request->where('status', '<>', 'converted');
            // Check if app('branch') is not null before accessing its id property
            $branch = app('branch');
            if ($branch !== null) {
                $work_request->where('business_branch_id', $branch->id);
            }
        })->get();

        $branchAppointments = [];
        foreach ($appointments as $appointment){

            $work_request = $appointment->work_request;
            $customer = $work_request->ticket->first()?->customer->first();
            $data = [
                'appointment_type' => $appointment->type,
                'customer' => $customer?->full_name,
                'location' => $appointment->location,
                'date' => str_replace(' ', 'T', $appointment->appointed_date),
                'duration' => $appointment->duration,
                'id' => $work_request->id,
            ];
            array_push($branchAppointments, $data);
        }

        $public_holidays = PublicHolidays::where('country', '=', 'New Zealand')->first();

        $calendar = [
            'appointments' => $branchAppointments,
            'public_holidays' => $public_holidays?->data,
        ];
        return $calendar;
    }
    /**
     * @param $user
     * @return array
     */
    public function getUserCalendarEvents($user = null): array
    {
        $query = TicketTeam::query()->where('action', '=', 'appointment');

        $ticket_teams = (isset($user) ?
            $query->where('user_id', '=', $user->id) :
            $query->whereHas('ticket', fn ($query) => $query->where('business_branch_id', session()->get('business_branch')->id)))->get();

        $appointments = [];
        foreach ($ticket_teams as $team){
            $work_request = $team->ticket->work_request->first();
            if($work_request->status == 'converted') {
                continue;
            }
            $customer = $team->ticket->customer->first();
            $data = [
                'appointment_type' => $work_request->appointment_type,
                'customer' => $customer?->full_name,
                'location' => $work_request->location,
                'date' => str_replace(' ', 'T', $work_request->scheduled_date),
                'id' => $work_request->id,
            ];
            array_push($appointments, $data);
        }


        $public_holidays = PublicHolidays::where('country', '=', 'New Zealand')->first();

        $calendar = [
            'appointments' => $appointments,
            'public_holidays' => $public_holidays?->data,
        ];
        return $calendar;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function updateOrCreate(Request $request): mixed
    {
        $request->validate([
            'appointment_type' => 'required',
        ]);
        DB::transaction(function () use ($request, &$appointment){
          $appointment = $this->query()->updateOrCreate(['id' => $request->appointment_id], [
              'type' => $request->appointment_type ,
              'location' => $request->location,
              'duration' => $request->duration,
              'appointed_date' => $request->scheduled_date,
              'add_to_member_calendar' => $request->add_to_member_calendar == "true",
              'user_id' => $request->team
            ]);
        });

        return $appointment->refresh();
    }

}
