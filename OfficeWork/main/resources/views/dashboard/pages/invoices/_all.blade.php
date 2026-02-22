@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('invoice.index') }}';"><b>Invoices</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-6">
                            <div class="container border-radius-lg">
                                <div class="row">
                                    <div class="col-12 py-3 ps-0 me-4">
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('draft') }}"></i> {{ ucwords(\App\Enums\InvoiceStatusEnum::DRAFT->value) }} <b> {{ $invoices->where('status', \App\Enums\InvoiceStatusEnum::DRAFT->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('awaiting payment') }}"></i> {{ ucwords(\App\Enums\InvoiceStatusEnum::AWAITING_PAYMENT->value) }} <b> {{ $invoices->where('status', \App\Enums\InvoiceStatusEnum::AWAITING_PAYMENT->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('paid') }}"></i> {{ ucwords(\App\Enums\InvoiceStatusEnum::PAID->value) }} <b> {{ $invoices->where('status', \App\Enums\InvoiceStatusEnum::PAID->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('overdue') }}"></i> {{ ucwords(\App\Enums\InvoiceStatusEnum::OVERDUE->value) }} <b> {{ $invoices->where('status', \App\Enums\InvoiceStatusEnum::OVERDUE->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('bad debt') }}"></i> {{ ucwords(\App\Enums\InvoiceStatusEnum::BAD_DEBT->value) }} <b> {{ $invoices->where('status', \App\Enums\InvoiceStatusEnum::BAD_DEBT->value)->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-lg-3 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('quote.create') }}"><i class="fa fa-plus text-xs"></i> New Quote</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Ticket ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item/Service Details</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Billing</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($invoices as $key => $invoice)
{{--                                    @continue($key > 0)--}}
                                @php
                                    $ticket = $invoice->ticket->first();
                                    if (isset($ticket)){
                                        $customer = $ticket?->customer->first();
                                        $fault_item = $ticket->fault_item->first();
                                        $payments = $ticket->payment;
                                        $payments_total = $payments->sum('payment_amount');
                                        $quote =  $ticket->quote->first();
                                        $quote_total = $quote?->quoteItems->sum('subtotal');
                                        $balance = $payments->isEmpty() ? $quote_total : ($quote_total - $payments_total);
                                        $id = $ticket->uid;
                                    }
                                    $show_url = route('invoice.edit', $invoice->id);
                                @endphp
                                <tr class="cursor-pointer" onclick="showDetails('{{ $show_url }}')">

                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ isset($ticket) ? $ticket->uid : $quote->uid }}</span>
                                    </td>
                                    <td class="text-start">
                                        @if(isset($customer))
                                            <p class="text-sm font-weight-bold mb-0 text-xs" style="text-align: left"><span class="font-weight-bold text-dark">{{ $customer->full_name  }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
                                                <br> <span class="font-weight-normal">{{ $customer->email }}</span>
                                                <br>
                                                <span class="font-weight-normal">{{ $customer->phone }}</span>
                                            </p>
                                        @else
                                            {{ '---' }}
                                        @endif
                                    </td>
                                    <td class="text-start">
                                        @if(isset($fault_item))
                                            <div class="d-grid">
                                                <div>
                                                    <span class="text-xs font-weight-bold text-dark">{{ $fault_item?->description }} </span>
                                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> {{ ucwords($ticket->order_type) }}</span>
                                                </div>
                                                <span class="text-xs text-break">{{ $fault_item?->detailed_problem }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs font-weight-bold"> N/A</span><br>
                                        @endif
                                    </td>
                                    <td class="text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-{{ text_color($invoice->status)}}">{{ ucwords($invoice->status) }}</span>
                                    </td>
                                    <td class="text-start text-sm">
                                        <div class="d-flex flex-column">
                                            <small class="text-xxs font-weight-bold">Total: ${{ number_format( (float)$quote_total , 2) }}</small>
                                            <small class="text-xxs font-weight-bold">Balance: ${{ number_format( (float)$balance, 2) }}</small>
                                            @if(isset($sale) && !$sale->after_sale_actions->isEmpty())
                                                @foreach($sale->after_sale_actions as $action)
                                                    <small class="text-xxs text-danger">{{ ucfirst($action->type) }}: {{ ucwords($action->quantity) }} x {{ ucwords($action->reason) }}</small>
                                                @endforeach
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xxs font-weight-bold">{{ \Illuminate\Support\Carbon::parse($invoice?->updated_at)->diffForHumans() }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });

        function showDetails(url){
            window.location  = url;
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

