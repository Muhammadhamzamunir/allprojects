@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Transfers</b></li>
@endsection
@section('page-title', 'Inventory')
@section('page-content')
    <div class="row min-height-full-body">
        <div class="col-12">
            <div class="card mb-4 h-100">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-4 col-xl-4"><h4 class="font-weight-bolder">Transfers</h4></div>
                        <div class="col-sm-6 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('transfer.create') }}"><i class="fa fa-plus text-xs"></i> New Transfer</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">From / Sending Shop</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">To / Receiving Shop</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Items</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Status</th>

                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Date Created</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transfers as $transfer)
                                <tr class="cursor-pointer" onclick="window.location='{{ route('transfer.edit', $transfer) }}';">
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ $transfer->uid }}</span>
                                    </td>
                                    <td class="text-start text-sm">
                                        <span class="text-xs font-weight-bold">{{ $transfer->from->branch_name }}</span>
                                    </td>
                                    <td class="text-start text-sm">
                                        <span class="text-xs font-weight-bold">{{ $transfer->to->branch_name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="text-xs font-weight-bold">{{ $transfer->inventory_transfer_item->count() }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-sm bg-gradient-{{ text_color($transfer->status) }}">{{ ucwords($transfer->status) }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ $transfer->created_at->format('d-m-Y') }}</span>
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
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

