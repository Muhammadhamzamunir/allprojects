<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketTeam extends Model
{
    use HasFactory;

    protected $table = 'ticket_team';

    public function ticket(){
        return $this->belongsTo(Ticket::class);
    }
}
