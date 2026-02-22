@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"
        onclick="javascript:window.location='{{ route('quote.index') }}';"><b>Quote</b></li>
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
                                    <div class="col-8 py-3 ps-0 me-4">
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span class="text-xs font-weight-bold"><i
                                                        class="fas fa-circle text-{{ text_color('draft') }}"></i> Draft <b>{{  $quotes->where('status',\App\Events\Enums\CustomerQuoteStatusEnum::DRAFT->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i
                                                        class="fas fa-circle text-{{ text_color('awaiting approval') }}"></i> Awaiting <b>{{  $quotes->where('status', \App\Enums\CustomerQuoteStatusEnum::AWAITING_APPROVAL->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i
                                                        class="fas fa-circle text-{{ text_color('approved') }}"></i> Approved <b>{{  $quotes->where('status', \App\Enums\CustomerQuoteStatusEnum::APPROVED->value)->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i
                                                        class="fas fa-circle text-{{ text_color('rejected') }}"></i> Rejected <b>{{  $quotes->where('status', \App\Enums\CustomerQuoteStatusEnum::REJECTED->value)->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-lg-3 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('quote.create') }}"><i
                                        class="fa fa-plus text-xs"></i> New Quote</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="quotes-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket ID
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item/Service
                                    Details
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Billing</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($quotes as $quote)
                                @php
                                    $ticket = $quote->ticket->first();
                                    $customer = isset($ticket) ? $ticket->customer->first() : $quote->customer;
                                    $fault_item = isset($ticket) ? $ticket->fault_item->first() : $quote->fault_item;
                                    $item_quote = isset($ticket) ? $ticket->quote->first() : $quote->quote;
                                @endphp
                                <tr onclick="showDetails('{{ $quote->id }}')" class="cursor-pointer">
                                    <td>
                                        <span class="text-xs font-weight-bold">{{ isset($ticket) ? $ticket->uid : $quote->uid }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <p class="text-xs font-weight-bold mb-0" style="text-align: left"><span
                                                    class="font-weight-bold text-dark">{{ $customer->full_name  }} <span
                                                        class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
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
                                                <span class="text-xs">{{ $fault_item?->detailed_problem }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs font-weight-bold"> N/A</span><br>
                                        @endif
                                    </td>
                                    <td class="text-start text-sm">
                                        <span class="badge badge-sm bg-gradient-{{ text_color($quote->status)}}"> {{ ucwords($quote->status) }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bolder"> ${{ !is_null($item_quote) ? number_format( (float)$item_quote->total, 2) : 0.00 }}</span>
                                    </td>
                                    {{--                                        <td class="text-start">--}}
                                    {{--                                            <span class="text-xs font-weight-bold">@displayDate($quote->created_at, 'M d Y g:i A')</span>--}}
                                    {{--                                        </td>--}}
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
        let table = $('#quotes-table').DataTable({
            "order": [],
        });
        $('#quotes-table_filter').addClass('d-flex');

        $('#quotes-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Draft">Draft</option>
                        <option value="Ready To Send">Ready To Send</option>
                        <option value="Waiting">Waiting</option>
                    </select>
                </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
        `);

        $('#filter_by_status').on('change', function () {
            table.columns(3).search($('#filter_by_status').val().trim()).draw();
        });
        $('#clear_filter').on('click', function () {
            $('#filter_by_status').val('');
            $('#filter_by_staff').val('');
            table.search('').columns().search('').draw();
        });

        function showDetails(id) {
            window.location = '{{ route('quote.index') }}' + '/' + id + '/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

