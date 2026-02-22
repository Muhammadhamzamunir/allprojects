<?php

namespace App\View\Components\Admin;

use App\Facades\Helper;
use App\Http\Services\Database\UserService;
use App\Models\Admin\Ticket;
use Illuminate\View\Component;

class TicketInfoSection extends Component
{
    public $ticket;
    public $phase;
    public $technician;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($ticket, $phase)
    {
        $this->ticket = $ticket;
        $this->phase = $phase;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $phase = $this->phase;

        if (isset($this->ticket)){
            $this->technician = $this->ticket->teams->first();
        }

        $customer_quote = $this->ticket?->customer_quote->first();
//        $quote_color = match ($customer_quote->status)
        return view('components.admin.ticket-info-section')->with([
            'ticket' => $this->ticket,
            'invoice' => $this->ticket?->invoice->last(),
            'quote' => $this->ticket?->quote()->first(),
            'customer_quote' => $customer_quote,
            'status' => $this->ticket?->$phase()->first()?->status,
            'checkin' => $this->ticket?->checkin()->first(),
            'workRequest' => $this->ticket?->work_request()->first(),
            'checkout' => $this->ticket?->checkout()->first(),
            'users' => UserService::build()->getCurrentBusinessBranchUsers(),
            'technician' => $this->technician,
        ] + Helper::getTicketPaymentsInfo($this->ticket));
    }
}
