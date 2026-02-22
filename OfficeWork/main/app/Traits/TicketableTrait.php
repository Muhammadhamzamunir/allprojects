<?php
namespace App\Traits;
use App\Models\Admin\Ticket;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  TicketableTrait {

    /**
     * @return MorphToMany
     */
    public function ticket(): MorphToMany
    {
        return $this->morphToMany(Ticket::class, 'ticketable', 'ticketable');
    }

    public function scopeByTicketStatus($query, $status)
    {
        return $query->whereHas('ticket', function ($query) use ($status){
           $query->where('status', $status);
        });
    }
}
