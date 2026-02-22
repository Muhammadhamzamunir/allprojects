@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('checkin.index') }}';"><b>Checkin</b></li>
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
                                    <div class="col-12">
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('pending') }}"></i> {{ ucwords(\App\Enums\CheckinStatusEnum::PENDING->value) }} <b>{{  $checkins->where('status','pending')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('completed') }}"></i> {{ ucwords(\App\Enums\CheckinStatusEnum::COMPLETED->value) }} <b>{{  $checkins->where('status','completed')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('requires diagnostics') }}"></i> {{ ucwords(\App\Enums\CheckinStatusEnum::REQUIRE_DIAGNOSTICS->value) }} <b>{{  $checkins->where('status',\App\Enums\CheckinStatusEnum::REQUIRE_DIAGNOSTICS->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('diagnostics in progress') }}"></i> {{ ucwords(\App\Enums\CheckinStatusEnum::DIAGNOSTICS_IN_PROGRESS->value) }} <b>{{  $checkins->where('status',\App\Enums\CheckinStatusEnum::DIAGNOSTICS_IN_PROGRESS->value)->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('checkin.create') }}"><i class="fa fa-plus text-xs"></i> New Checkin</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="checkin-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item/Service Details</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder  text-center">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Priority</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Time</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Billing</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($checkins as $checkin)
                                @php
                                    $ticket = $checkin->ticket->first();
                                    $customer = $ticket->customer->first();
                                    $fault_item = $ticket->fault_item->first();
                                    $diagnostic = $ticket->diagnostics->first();
                                    $priority = $ticket->priority;
                                    $quote = $ticket->quote->first();
                                    $payments = $ticket->payment;
                                    $payments_total = $payments->sum('payment_amount');
                                    $quote =  $ticket->quote->first();
                                    $quote_total = $quote?->quoteItems->sum('subtotal');
                                    $balance = $payments->isEmpty() ? $quote_total : ($quote_total - $payments_total);
                                @endphp
                                <tr onclick="showDetails('{{ $checkin->id }}')" class="cursor-pointer">
                                    <td>
                                        <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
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
                                        <span class="badge badge-sm bg-gradient-{{ text_color($checkin->status) }}">{{ ucfirst($checkin->status) }}</span>
                                    </td>
                                    <td>
                                        @if(isset($ticket))
                                            <span class="badge badge-outline border-{{text_color($priority)}} text-{{text_color($priority)}} text-xxs font-weight-bold"> {{ ucwords($priority) }}</span>
                                        @else
                                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> {{ ucwords('not set') }}</span>
                                        @endif
                                    </td>

                                    <td class="align-middle">
                                        @if(!is_null($diagnostic))
                                            <span class="badge badge-outline border-{{ $diagnostic->timer_status == 'working' ? 'info' : 'secondary' }} text-{{ $diagnostic->timer_status == 'working' ? 'info' : 'secondary' }} text-xxs font-weight-bold">{{ ucwords($diagnostic->timer) }}</span>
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
    <script>
        let table = $('#checkin-table').DataTable({
            "order": [],
        });
        $('#checkin-table_filter').addClass('d-flex');

        $('#checkin-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Completed">Completed</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_type">
                        <option disabled selected value="">Filter by Type</option>
                        <option value="Walkin">Walkin</option>
                        <option value="Mailin">Mailin</option>
                        <option value="Pickup">Pickup</option>
                        <option value="Appointment">Appointment</option>
                    </select>
                </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
        `);

        $('#filter_by_status').on('change', function (){
            table.columns(3).search($('#filter_by_status').val().trim(), false, true, false).draw();
        });

        $('#filter_by_type').on('change', function (){
            table.columns(4).search($('#filter_by_type').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_type').val('');
            table.search('').columns().search('').draw();
        });

        function showDetails(id){
            window.location  = '{{ route('checkin.index') }}/'+id+'/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

