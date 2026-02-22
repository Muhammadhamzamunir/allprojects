@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('invoice.index') }}';"><b>Invoices</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Preview</b></li>
@endsection
@section('page-content')
    @php
        $ticket = $invoice->ticket->first();
        $quote = isset($ticket) ? $ticket->quote->first() : $invoice->sale->quote;
        $customer = isset($ticket) ? $ticket->customer->first() : $invoice->customer;
        $fault_item = isset($ticket) ? $ticket->fault_item->first() : $invoice->fault_item;
         $attributes = isset($fault_item) ? json_decode($fault_item->attributes) : null;
        $checklists = isset($ticket) ? collect(json_decode($ticket->pre_checklist))->filter(function ($val, $key){
            return in_array($val->status, ["danger", "info"]);
        }) : collect([]);
        $business_branch = isset($ticket) ? $ticket->business_branch : $invoice->business_branch;
        $business = $business_branch->business;
        $payment =  isset($ticket) ? $ticket->payment->last() : $invoice->payment;
        $payments =  $ticket?->payment;
        $checklists = isset($ticket) ? collect(json_decode($ticket->pre_checklist))->filter(function ($val, $key){
                        return in_array($val->status, ["danger", "info"]);
                    }) : '';
    @endphp
    <div class="card w-80 mx-auto py-2 my-2">
        <div class="card shadow-none"  id="invoice-section">
            <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="d-flex justify-content-between m-2">
                    <div class="right-content">
                        <div class="row gx-4">
                            <div class="col-auto my-auto">
                                <div class="h-100">
                                    <h5 class="mb-1">
                                        {{ $business->name }}
                                    </h5>
                                    <p class="mb-0 font-weight-bold text-sm text-dark mt-1">
                                        {{ $business_branch->branch_name}}
                                        | <i class="fas fa-map-marked-alt"></i>  {{ $business->address }}
                                    </p>
                                    <p class="mb-0 font-weight-normal text-sm text-dark mt-1">
                                        <i class="far fa-envelope"></i> {{ $business_branch->branch_email }}
                                        <i class="fas fa-mobile-alt ms-3"></i> {{ $business_branch->branch_phone }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="left-content">
                        <h6 class="text-dark font-weight-bolder text-dark font-weight-bolder">Invoice No# {{ $invoice->uid }}</h6>
                        <p>
                            @if(isset($ticket))
                                <span class="text-dark text-xs font-weight-bolder opacity-6">Ticket No#: {{ $ticket?->uid }}</span><br>
                            @endif
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Due Date: {{ \Illuminate\Support\Carbon::parse($invoice?->due_date)->toDayDateTimeString() }}</span><br>
                        </p>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="row">
                    <div class="col-4">
                        <div class="m-1">
                            <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Customer</span><br>
                            <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1"></i><b id="c-full-name">{{ $customer?->fullname }}</b></span>
                            <p class="mb-0 font-weight-normal text-xs text-dark mt-1">
                                <span class="text-danger">{{ $customer?->business_name == null ? 'Individual' : $customer?->business_name }}</span>
                                | <i class="fas fa-map-marked-alt"></i> {{ $customer->address }}
                            </p>
                            <p class="mb-0 font-weight-normal text-xs text-dark mt-1">
                                <i class="far fa-envelope"></i> {{ $customer->email }}
                                <i class="fas fa-mobile-alt ms-3"></i> {{ $customer->phone }}
                            </p>

                        </div>
                    </div>
                    <div class="col-4">
                        <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Fault Item</span><br>
                        <div class="m-1 {{ !isset($fault_item)  ? 'd-none' : '' }}" id="item_details">
                            <span class="text-dark font-weight-bolder text-sm"><i class="fas fa-wrench me-sm-1"></i><b id="item-text">{{ $fault_item?->description }}</b></span>
                            <div class="mt-1">
                                <div class="d-flex flex-wrap lh-2 w-100 mb-1" id="attributes_section">
                                    @if(!is_null($attributes))
                                        @foreach($attributes as $key => $attribute)
                                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold me-1 mb-1"> {{$key}} - {{ $attribute }}</span>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="d-flex align-items-start">
                                    <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Issue(s)</span>
                                    <span class="text-xs lh-2 ps-3 w-85" id="item-problem">{{ $fault_item?->detailed_problem }}</span>
                                </div>
                                <div class="d-flex align-items-start">
                                    <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Services</span>
                                    <span class="text-xs lh-2 ps-3 w-85" id="item-issues">
                                @if($checklists->isEmpty())
                                            ----
                                        @else
                                            @foreach($checklists as $key => $checklist )
                                                {{ $checklist->name}}{{isset($checklist->service) ?  ' ('.$checklist->service.')' : '' }}@if($key < $checklists->count() - 1){{ ',' }} @endif
                                            @endforeach
                                        @endif
                            </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Quote Status</span><br>
                        <span class="badge badge-sm bg-gradient-{{ text_color($invoice?->status) }}">{{ $invoice->status == \App\Enums\CustomerQuoteStatusEnum::CONVERTED->value ? "Approved" : ucwords($invoice->status) }}</span>
                    </div>
                    <div class="col-2">
                        <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Total Amount</span><br>
                        <span class="text-dark font-weight-bolder">{{ is_null($payments) ? formatCurrency($quote->total) : formatCurrency($balance_amount) }}</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <table class="table align-items-center justify-content-center mb-0">
                            <thead>
                            <tr class="table-active">
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">#</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Name</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Type</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">QTY</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Unit Price</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Subtotal</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(isset($quote?->quoteItems))
                                @foreach($quote->quoteItems as $index => $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 text-dark text-center text-xxs font-weight-normal">
                                                {{ $index + 1 }}
                                            </div>
                                        </td>
                                        <td class=" w-40" style="max-width: 15px !important;">
                                            <p class="text-xs font-weight-bold text-dark mb-0">{{ ucwords($item->name) }} </p>
                                        </td>
                                        <td>
                                            <span class="text-xs font-weight-normal">{{ $item->category }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-xs font-weight-normal">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-xs font-weight-normal">{{ formatCurrency($item->price) }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-xs font-weight-normal">{{ formatCurrency($item->subtotal) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        @php
                            $notes = $ticket?->notes->filter(function ($note){
                                return $note->receipt_note;
                            });
                        @endphp
                        <div>
                            <div class="alert">
                                @if(isset($ticket) && count($notes) > 0)
                                    <p class="mb-0 text-xs">
                                        <span class="fw-semibold">NOTES:</span>
                                    <ul>
                                        @foreach($notes as $note)
                                            <li class="text-xs">
                                                <div>{{ $note->created_at->toDayDateTimeString() }}</div>
                                                <div class="text-dark">{{ $note->metadata }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                    </p>
                                @endif
                                <p class="mb-0 text-xs text-dark"><span class="fw-semibold">ATTENTION:</span> All accounts are to be paid within 7 days from receipt of invoice. To be paid by cheque or credit card or direct payment online. If account is not paid within 7 days the credits details supplied as confirmation of work undertaken will be charged the agreed quoted fee noted above.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 d-flex justify-content-end">
                        <div class="w-70 text-dark text-uppercase text-sm font-weight-normal opacity-6">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal</span>
                                <span class="receipt_subtotal">{{ formatCurrency($quote->subtotal) }}</span>
                            </div>
                            <div class="{{ isset($discount_types) ? '' : 'd-none' }}" id="discount_types">
                                @if(isset($discount_types))
                                    @foreach($discount_types as $key => $type)
                                        <div class="d-flex justify-content-between text-sm">
                                            <span>{{ $key }} {{ $type['rate'] }}</span>
                                            <span>{{ formatCurrency($type['amount']) }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="{{ isset($tax_types) ? '' : 'd-none' }}" id="exclusive_tax_types">
                                @if(isset($tax_types))
                                    @foreach($tax_types as $key => $type)
                                        <div class="d-flex justify-content-between text-sm">
                                            <span>{{ $key }} {{ $type['rate'] }}</span>
                                            <span>{{ formatCurrency($type['amount']) }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="d-flex justify-content-between total-line pt-2">
                                <div class="d-flex flex-column">
                                    <span>TOTAL</span>
                                    <div class="d-none" id="inclusive_tax_types"></div>
                                </div>
                                <span class="total-value">{{ formatCurrency($quote->total) }}</span>
                            </div>
                            <div class="{{ is_null($payments) ? 'd-none' : '' }}" id="payments">
                                @if(!is_null($payments))
                                    @foreach($payments as $payment)
                                        <div class="d-flex justify-content-between text-sm mb-2">
                                            <div class="d-flex flex-column">
                                                <span>Payment ({{ ucwords($payment->billing_type)  }})</span>
                                                <span class="text-xs">{{ $payment->created_at->format('D, d M Y h:mA') }}</span>
                                            </div>
                                            <span>{{ formatCurrency($payment->payment_amount) }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="d-flex justify-content-between total-line pt-2">
                                <span>Balance</span>
                                <span class="balance-value">{{ formatCurrency($balance_amount) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <div class="dropup show ms-2">
                    <button class="btn bg-gradient-faded-dark text-white" href="#" role="button" id="quoteMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="me-1">More Actions</span>
                        <i class="fas fa-caret-down text-xs"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="quoteMenuLink">
                        <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Send Reminder As ..</span>
                        <button onclick="submitForm(event, 'create-quote')" class="dropdown-item">
                            <i class="far fa-envelope text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Email</span>
                        </button>
                        <button onclick="submitForm(event, 'create-quote')" class="dropdown-item">
                            <i class="fas fa-sms text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Text</span>
                        </button>
                        <button onclick="submitForm(event, 'create-quote')" class="dropdown-item">
                            <i class="fab fa-whatsapp text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Whatsapp</span>
                        </button>
                        <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">OR</span>
                        <button class="dropdown-item  checkin-only-dependent click-once">
                            <i class="far fa-file-pdf text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Download PDF</span>
                        </button>
                        <button class="dropdown-item">
                            <i class="fa fa-print text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary" onclick="printInvoice()">Print</span>
                        </button>
                        <button onclick="submitForm(event, 'create-quote')" class="dropdown-item">
                            <i class="fas fa-exclamation-circle text-xs text-dark"></i>
                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Mark as Bad Debt</span>
                        </button>
                    </div>
                </div>
                <button type="button" id="close-ticket-btn" data-toggle="modal" data-target="#checkoutModal" class="btn bg-gradient-faded-secondary ms-2 text-white">Close Invoice</button>
            </div>
        </div>
    </div>
    <x-billing :ticket="$ticket"></x-billing>
    <script>
        function showBilling(e){
            e.preventDefault();
            openNav();
        }
        function printInvoice(){
            let bodyContent = document.getElementById("body").innerHTML;
            let printContent;
            printContent = document.getElementById("invoice-section").innerHTML;
            document.getElementById('body').innerHTML = printContent;
            // window.print();
            document.getElementById('body').innerHTML = bodyContent;
        }
    </script>
@endsection
