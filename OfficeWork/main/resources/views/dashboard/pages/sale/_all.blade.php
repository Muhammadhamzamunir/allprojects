@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('sale.index') }}';"><b>Sales</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <style>
        #sale-history-table_wrapper {
            padding-block: 1px;
        }
    </style>
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-2 col-xl-2 d-flex align-items-center">
                            <i class="fas fa-comments-dollar me-2" style="font-size: 30px"></i>
                            <h4 class="text-dark font-weight-bolder">Sales</h4>
                        </div>
                        <div class="col-sm-6 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('sale.create') }}"><i class="fa fa-plus text-xs"></i> New Sale</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0" id="sale-history-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Sale</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Items</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Status</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Billing</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Register</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($sales as $sale)
                                    @php
                                        $customer = $sale->customer;
                                        $invoice = $sale->invoice;
                                        $payment = $sale->payment;
                                        $quote_total = $payment->sum('payment_amount');
                                        $balance = $payment->sum('balance_amount');
                                        $cart = $sale->quote;
                                    @endphp
                                    <tr class="cursor-pointer" onclick="showDetails('{{ $sale->id }}')">
                                        <td class="text-start">
                                            <div class="d-flex flex-column">
                                                <span class="text-xs font-weight-bold">{{ strtoupper($sale->uid) }}</span>
                                                <small class="text-xs">{{ $sale->created_at->format(' D d M, Y H:i A') }}</small>
                                            </div>
                                        </td>
                                        <td class="text-start">
                                            @if(isset($customer))
                                                <p class="text-xs font-weight-bold mb-0" style="text-align: left"><span class="font-weight-bold text-dark">{{ $customer->full_name  }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
                                                    <br> <span class="font-weight-normal">{{ $customer->email }}</span>
                                                    <br>
                                                    <span class="font-weight-normal">{{ $customer->phone }}</span></p>
                                            @else
                                                {{ '---' }}
                                            @endif
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-normal">
                                                @foreach($cart->quoteItems as $item)
                                                    {{ ucwords($item->name).' x'.ucwords($item->quantity) }}{{ !$loop->last ? ',' : '' }}
                                                @endforeach
                                            </span>
                                        </td>
                                        <td class="align-middle text-sm">
                                            <span class="badge badge-sm bg-{{ text_color($sale->status) }}"> {{ ucwords($sale->status) }}</span>
                                        </td>
                                        <td class="text-start">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex flex-column">
                                                    @if(is_null($payment))
                                                        <small class="text-xxs font-weight-bold">---</small>
                                                    @else
                                                        <small class="text-xxs font-weight-bold">Total: ${{ number_format( (float)$quote_total, 2) }}</small>
                                                        <small class="text-xxs font-weight-bold">Balance: ${{ number_format( (float)$balance, 2) }}</small>
                                                        @if(!$sale->after_sale_actions->isEmpty())
                                                            @foreach($sale->after_sale_actions as $action)
                                                                <small class="text-xxs text-danger">{{ ucfirst($action->type) }}: {{ ucwords($action->quantity) }} x {{ ucwords($action->reason) }}</small>
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-start">
                                            @if(is_null($payment))
                                                <small class="text-xxs font-weight-bold">---</small>
                                            @else
                                                <span class="text-xs font-weight-bold">{{ $payment->last()?->transactionRegister->name }}</span>
                                            @endif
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
        let table = $('#sale-history-table').DataTable({
            "order": [],
        });
        $('#sale-history-table_filter').addClass('d-flex').append(`
                 <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                        <option value="Refund">Refund</option>
                    </select>
                </div>
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_register">
                        <option disabled selected value="">Filter by Register</option>
                        <option value="Register 1">Register 1</option>
                    </select>
                </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
        `);

        $('#filter_by_status').on('change', function (){
            table.columns(3).search($('#filter_by_status').val().trim()).draw();
        });

        $('#filter_by_register').on('change', function (){
            table.columns(5).search($('#filter_by_register').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_register').val('');
            table.search('').columns().search('').draw();
        });
        function showDetails(id){
            window.location  = '{{ route('sale.index') }}'+'/'+id+'/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

