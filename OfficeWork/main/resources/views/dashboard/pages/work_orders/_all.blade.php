@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('work-order.index') }}';"><b>WorkOrder</b></li>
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
                                    <div class="col-6 py-3 ps-0 me-4">
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('ready') }}"></i> {{ ucwords(\App\Enums\WorkOrderStatusEnum::READY->value) }} <b>{{  $workOrders->where('status', \App\Enums\WorkOrderStatusEnum::READY->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('in progress') }}"></i> {{ ucwords(\App\Enums\WorkOrderStatusEnum::IN_PROGRESS->value) }} <b>{{  $workOrders->where('status', \App\Enums\WorkOrderStatusEnum::IN_PROGRESS->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('completed') }}"></i> {{ ucwords(\App\Enums\WorkOrderStatusEnum::COMPLETED->value) }} <b>{{  $workOrders->where('status', \App\Enums\WorkOrderStatusEnum::COMPLETED->value)->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2">
{{--                            <a class="btn bg-gradient-primary w-100" href="{{ route('work-order.create') }}"><i class="fa fa-plus text-xs"></i> Add WorkOrder</a>--}}
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive h-100 p-0">
                        <table class="table align-items-center justify-content-center mb-0" id="work-orders-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item/Service Details</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder  text-center">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Priority</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Employee</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Time</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Billing</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($workOrders as $key => $workOrder)
                                @php
                                    $ticket = $workOrder->ticket->first();
                                    $customer = isset($ticket) ? $ticket->customer->first() : $workOrder->customer;
                                    $fault_item = isset($ticket) ? $ticket->fault_item->first() : $workOrder->fault_item;
                                    $quote = isset($ticket) ? $ticket->quote->first() : $workOrder->quote;
                                    $payments = $ticket->payment;
                                    $payments_total = $payments->sum('payment_amount');
                                    $quote =  $ticket->quote->first();
                                    $quote_total = $quote?->quoteItems->sum('subtotal');
                                    $balance = $payments->isEmpty() ? $quote_total : ($quote_total - $payments_total);
                                    $phase = $ticket?->sub_status;
                                    $wait_for_parts = false;
                                    if($phase == "work_order"){
                                        $quote =  $ticket->quote()->first();
                                        $wait_for_parts = isset($quote) && \App\Http\Services\Database\QuoteService::build()->checkIfWaitParts($quote);
                                    }
                                @endphp
                                <tr onclick="showDetails('{{ $workOrder->id }}')" class="cursor-pointer">
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
                                            <small class="text-xs text-{{ $ticket->status == 'open' ? 'info' : 'success' }}"><i>{{ ucfirst($ticket->status) }} </i></small>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <p class="font-weight-bold mb-0 text-xs" style="text-align: left"><span class="font-weight-bold text-dark">{{ $customer->full_name  }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
                                            <br> <span class="font-weight-normal">{{ $customer->email }}</span>
                                            <br>
                                            <span class="font-weight-normal">{{ $customer->phone }}</span></p>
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
                                    <td class="align-middle text-sm">
                                        <div class="d-flex align-items-center">
                                            <p class="text-sm m-0"><span class="badge badge-sm bg-gradient-{{ text_color($workOrder->status) }}">{{ $workOrder->status }}</span></p>
                                            @if($wait_for_parts)
                                                <i class="fas fa-exclamation-triangle text-warning ms-2"></i>
                                            @endif
                                        </div>

                                    </td>
                                    <td>
                                        @if(isset($ticket))
                                            <span class="badge badge-outline border-{{ text_color($ticket->priority) }} text-{{ text_color($ticket->priority) }} text-xxs font-weight-bold"> {{ ucwords($ticket->priority) }}</span>
                                        @else
                                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> {{ ucwords('not set') }}</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xxs font-weight-bolder">
                                             @if(isset($workOrder->technician))
                                                {{ $workOrder->technician->full_name }}
                                            @else
                                                {{ __('Not Appointed') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-start text-sm">
                                        @if(isset($workOrder->technician))
                                            <span class="badge badge-outline border-{{ $workOrder->timer_status == 'working' ? 'info' : 'secondary' }} text-{{ $workOrder->timer_status == 'working' ? 'info' : 'secondary' }} text-xxs font-weight-bold">{{ ucwords($workOrder->timer) }}</span>
                                        @else
                                            <span class="text-xxs font-weight-bolder">{{ __('N/A') }}</span>
                                        @endif
                                    </td>

                                    <td class="text-start text-sm">
                                        <div class="d-flex flex-column">
                                            <small class="text-xxs font-weight-bold">Total: ${{ number_format( (float)$quote_total , 2) }}</small>
                                            <small class="text-xxs font-weight-bold">Balance: ${{ number_format( (float)$balance , 2) }}</small>
                                        </div>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xxs font-weight-bold">{{ \Illuminate\Support\Carbon::parse($ticket?->updated_at)->diffForHumans() }}</span>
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
    @php
        $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
    @endphp
    <script>
        let table = $('#work-orders-table').DataTable({
            "order": [],
        });
        $('#work-orders-table_filter').addClass('d-flex');

        $('#work-orders-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Waiting For Parts">Waiting</option>
                        <option value="Ready">Ready</option>
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>

                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_staff">
                   <option disabled selected value="">Filter by Staff</option>
                    @foreach($users as $user)
                    <option value="{{$user->full_name}}">{{ ucfirst($user->full_name) }}</option>
                                @endforeach
                    </select>
                 </div>
                 <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                 </div>
            `);

        $('#filter_by_status').on('change', function (){
            table.columns(3).search($('#filter_by_status').val().trim()).draw();
        });

        $('#filter_by_staff').on('change', function (){
            table.columns(5).search($('#filter_by_staff').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_staff').val('');
            table.search('').columns().search('').draw();
        });


        function showDetails(id, redirect = true){
            if(!redirect){
                return;
            }
            window.location  = '{{ route('work-order.index') }}'+'/'+id+'/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

