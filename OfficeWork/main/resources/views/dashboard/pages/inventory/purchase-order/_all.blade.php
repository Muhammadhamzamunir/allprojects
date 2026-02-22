@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Purchase Order</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between px-2">
                        <div class="col-6 d-flex align-items-center">
                            <i class="fas fa-boxes me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Purchase Order</h4>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('purchase-order.create') }}" class="btn btn-sm btn-primary"><i class="fa fa-plus text-xs"></i> New Purchase Order</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0" id="need-to-order-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Vendor</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">No. of Items</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Ordered</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Expected</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Received</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Ordered Qty</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Received Qty</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Total</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody id="need-to-order-table-body">
                            @foreach($purchaseOrders as $key => $purchaseOrder)
                                <tr class="cursor-pointer" onclick="window.location='{{ route('purchase-order.edit', $purchaseOrder) }}';">
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ $purchaseOrder->uid }}</span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bolder">
                                                {{ ucwords($purchaseOrder->vendor->name) }}
                                            </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ $purchaseOrder->purchase_order_item->count() }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-sm font-weight-bolder">
                                            <span class="badge badge-sm bg-gradient-{{ text_color($purchaseOrder->status) }}">{{ ucwords($purchaseOrder->status) }}</span>
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs">{{ $purchaseOrder->ordered_date?->format('d M Y')  ?? '---' }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs">{{ $purchaseOrder->due_date?->format('d M Y') ?? '---'  }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs">{{ $purchaseOrder->receive_date?->format('d M Y') ?? '---'  }}</span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">
                                            {{ $purchaseOrder->purchase_order_item->sum('order_qty') }}
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">
                                            {{ $purchaseOrder->purchase_order_item->sum('received_qty') }}
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">
                                            ${{ number_format( (float)$purchaseOrder->total, 2) }}
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs">{{ \Illuminate\Support\Carbon::parse($purchaseOrder->updated_at)->diffForHumans()  }}</span>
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
        let table = $('#need-to-order-table').DataTable({
            "order": [],
        });
    </script>
@endsection

