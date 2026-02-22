@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('special-order.index') }}';"><b>Special Order</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between px-2">
                        <div class="col-6 d-flex align-items-center">
                            <i class="fas fa-boxes me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Special Order</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0">
                            <table class="table align-items-center justify-content-center mb-0" id="need-to-order-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">ID</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Customer</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Status</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Order Qty</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Date Created</th>
                                </tr>
                                </thead>
                                <tbody id="need-to-order-table-body">
                                @foreach($specialOrders as $key => $specialOrder)
                                    @php
                                        $purchase_order = $specialOrder->purchase_order;
//                                        dd($purchase_order);
                                        $quote = $specialOrder->quote_item->quote;
                                        $ticket = $quote->ticket->first();
                                        $orderable = is_null($ticket) ? $quote->quotable : $ticket;
                                        $inventory_item = $specialOrder->inventory_item;
                                        $color = text_color($specialOrder->status);
                                    @endphp
                                    <tr class="cursor-pointer">
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bold">{{ $orderable->uid }}</span>
                                        </td>
                                        <td class="text-start">
                                            <p class="text-xs font-weight-bold mb-0" style="text-align: left"><span
                                                    class="font-weight-bold text-dark">{{ ucfirst($orderable->customer->first()->full_name) }} <span
                                                        class="text-danger"><small><i>{{ ucfirst($orderable->customer->first()->business_name) }} </i></small></span></span>
                                                <br> <span
                                                    class="font-weight-normal">{{ $orderable->customer->first()->email }}</span>
                                                <br>
                                                <span
                                                    class="font-weight-normal">{{ $orderable->customer->first()->phone }}</span>
                                            </p>
                                        </td>
                                        <td class="text-start">
                                             <span class="text-xs font-weight-bolder">
                                                    {{ ucwords($inventory_item->inventory->name) }}
                                                 @foreach( $inventory_item->item_attributes as $attr)
                                                     {{ ucwords($attr->attr_val) }}
                                                 @endforeach
                                                </span>
                                        </td>
                                        <td class="text-start text-sm">
                                            <span class="badge badge-outline border-{{$color}} text-{{$color}} font-weight-bold"> {{ ucwords($specialOrder->status) }} @if(!is_null($purchase_order)) <span class="text-secondary text-decoration-underline cursor-pointer" onclick="window.location='{{ route('purchase-order.edit', $purchase_order) }}';">{{ '#'.$purchase_order->uid}}</span> @endif</span>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bold">
                                                {{ $specialOrder->qty }}
                                            </span>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs">{{ \Illuminate\Support\Carbon::parse($specialOrder->updated_at)->diffForHumans()  }}</span>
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

