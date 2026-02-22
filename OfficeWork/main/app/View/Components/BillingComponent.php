<?php

namespace App\View\Components;

use App\Facades\Helper;
use Illuminate\View\Component;

class BillingComponent extends Component
{
    protected $ticket;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $customer = $this->ticket?->customer()->first();
        $quote = $this->ticket?->quote()->first();
        $payments = $this->ticket?->payment()->get();
        $payment = $payments?->last();
        $deposit = $payments?->filter(function($payment){
            return $payment->billing_type === 'deposit';
        })->first();
        $deposit_amount = isset($deposit) ? $deposit->payment_amount : 0.0;
        $checkin = $this->ticket?->checkin()->first();
        $work_order = $this->ticket?->work_order()->first();
        $business_branch = $this->ticket?->business_branch;
        $business = $business_branch?->business;
        $payment_amount = isset($payment) ? $payment->payment_amount : '0.00';
        $balance_amount = isset($payment) ? $payment->balance_amount : (isset($quote) ? $quote->balance : 0.0);

        $date = \Illuminate\Support\Carbon::today()->format('M d Y, g:i A');

        $items = [];
        if(isset($quote)){
            foreach ($quote->quoteItems as $item) {
                $name = ucwords($item->name);
                if (isset($item?->inventory)){
                    $name = ucwords( $item?->inventory?->inventory?->name);
                }
                array_push($items, new \App\wrapper\item( $name. ' - ' . $item->category . ' x ' . $item->quantity, $item->subtotal));
            }
        }
        return view('components.billing-component')->with([
            'ticket' => $this->ticket,
            'customer' => $customer,
            'credit_balance' => $customer?->credit_account?->balance,
            'quote' => $quote,
            'checkin' => $checkin,
            '$business' => $business,
            'work_order' => $work_order,
            'business_branch' => $business_branch,
            'date' => $date,
            'items' => $items,
        ] + Helper::getTicketPaymentsInfo($this->ticket));
    }
}
