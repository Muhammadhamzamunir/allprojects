@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('sale.index') }}';"><b>After Sales</b></li>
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
                            <h4 class="text-dark font-weight-bolder">After Sales</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0" id="sale-history-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Sale</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Action</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Quantity</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Reason</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($sale_actions as $sale_action)
                                    @php
                                        $sale = $sale_action->sale;
                                    @endphp
                                    <tr class="cursor-pointer">
                                        <td class="text-start">
                                            <div class="d-flex flex-column">
                                                <span class="text-xs font-weight-bold">{{ strtoupper($sale->uid) }}</span>
                                                <small class="text-xs">{{ $sale->created_at->format(' D d M, Y H:i A') }}</small>
                                            </div>
                                        </td>
                                        <td class="text-start">
                                            <div class="d-flex flex-column">
                                                <span class="text-xs font-weight-bold">{{ strtoupper($sale_action->type) }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-xs font-weight-bold">{{ $sale_action->quantity }}</span>
                                        </td>
                                        <td class="text-start">
                                            <div class="d-flex flex-column">
                                                <span class="text-xs font-weight-bold">{{ ucfirst($sale_action->reason) }}</span>
                                                @if(!is_null($sale_action->other_reason))
                                                    <small class="text-xxs">{{ $sale_action->other_reason }}</small>
                                                @endif
                                            </div>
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

