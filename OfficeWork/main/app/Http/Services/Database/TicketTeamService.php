<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Quote;
use App\Models\Admin\Ticket;
use App\Models\Admin\TicketTeam;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TicketTeamService
{
    /**
     * @return Quote
     */
    public static function query(): TicketTeam
    {
        return new TicketTeam();
    }

    /**
     * @return TicketTeamService
     */
    public static function build(): TicketTeamService
    {
        return new self();
    }

    public function getTicketTeams($ticket, $type){
        return TicketTeam::query()->where([
            ['action', '=', $type],
            ['ticket_id', '=', $ticket->id],
        ])->get();
    }

    public function syncTicketTeam($team, $ticket, $for=null){
        $existing_teams =  TicketTeamService::build()->getTicketTeams($ticket, 'technician');
        $existing_teams->map(function ($team) use($ticket){
            $ticket->teams()->detach($team->user_id, ['action'=> 'technician']);
        });

        $ticket->teams()->attach($team, ['action'=> 'technician']);
    }


}
