@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('transfer.index') }}';"><b>Transfer</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($transfer) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form action="{{ isset($transfer) ?  route('transfer.update', $transfer) : route('transfer.store') }}" method="post" id="inventory-form" role="form">
        @csrf
        @if(isset($transfer))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Transfer @if(isset($transfer))  #{{ $transfer->uid }} -
                            <span class="badge badge-sm bg-gradient-{{ text_color($transfer->status) }}">{{ ucwords($transfer->status) }}</span>
                            @endif</p>
                        <div class="row">
                            <div class="col-6">
                                @php
                                    $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
                                @endphp
                                <div class="row mb-1">
                                    <div class="col-7">
                                        <div>
                                            <label class="col-form-label-sm"> From / Sending Shop</label>
                                            <select class="form-control form-control-sm" disabled>
                                                @if(isset($transfer))
                                                    <option value="{{ $transfer->from->id }}" selected>{{ $transfer->from->branch_name }}</option>
                                                @else
                                                    <option value="{{ app('branch')->id }}" selected>{{ app('branch')->branch_name }}</option>
                                                @endif
                                            </select>
                                            <input type="hidden" name="from" value="{{  $transfer->from->id }}">
                                        </div>
                                        <div>
                                            <label class="col-form-label-sm"> To / Receiving Shop</label>
                                            <select class="form-control form-control-sm" name="to" {{ isset($transfer) && $transfer->status != 'draft' ? 'disabled' : '' }}>
                                                @foreach($business_branches as $branch)
                                                    <option value="{{ $branch->id }}" {{ (isset($transfer) ? $transfer->to->id : app('branch')->id) ==  $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                                                @endforeach
                                            </select>
                                            @if(isset($transfer) && $transfer->status != 'draft')
                                                <input type="hidden" name="to" value="{{  $transfer->to->id }}">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Reference #</label>
                                    <input type="text" class="form-control form-control-sm" name="reference" placeholder="Reference #" value="{{ $transfer->reference_number ?? '' }}">
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Order Date</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="datetime-local" class="form-control form-control-sm" name="order_date" value="{{ $transfer->ordered_date ?? '' }}"/>
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Deliver By</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="datetime-local" class="form-control form-control-sm" name="deliver_by_date" value="{{ $transfer->due_date ?? '' }}"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Tracking Number</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="text" class="form-control form-control-sm" name="tracking_number" placeholder="Tracking Number" value="{{ $transfer->tracking_number ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Shipping Via</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="text" class="form-control form-control-sm" name="shipping_via" placeholder="Shipping Via" value="{{ $transfer->shipping_via ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Notes</label>
                                    <textarea class="w-100 text-sm" id="notes-input" name="notes" style="height: 75px">{{ $transfer->notes ?? '' }}</textarea>
                                </div>

                            </div>
                        </div>
                        <br>
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Transfer Items</p>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center justify-content-end">
                                <x-search-list-input :placeholder="'Scan or Search Inventory'" :modal="'searchInventoryModal'"></x-search-list-input>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive-lg px-4">
                                    <table class="table align-items-center justify-content-center mb-0">
                                        <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Item</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Available Qty</th>
                                            @if(in_array($transfer->status, ['in transit', 'received']))
                                                @if('in transit' == $transfer->status)
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Transit Qty</th>
                                                @endif
                                                @if(app('branch')->id == $transfer->to->id)
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Received Qty</th>
                                                @endif
                                            @else
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Send Qty</th>
                                            @endif
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                        </tr>
                                        </thead>
                                        <tbody id="transfer-items-table-body">
                                        @if(isset($transfer_items))
                                            @foreach($transfer_items as $key => $item)
                                                @php
                                                    $inventory_item = $item->inventory_item;
                                                    $branch_inventory = $inventory_item?->branch_inventory->where('business_branch_id', app('branch')?->id)->first();
                                                    $available_quantity = $branch_inventory->in_stock_quantity;
                                                @endphp
                                                <tr class="data-row">
                                                    <input type="hidden" value="{{ $inventory_item?->id }}" name="item_id">
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        {{ $key+1 }}
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder w-40">
                                                    <span class="text-xs font-weight-bolder">
                                                        {{ ucwords($inventory_item->inventory->name) }} <span class="ms-1 badge badge-outline border-{{text_color($item->status)}} text-{{text_color($item->status)}} text-xxs font-weight-bold {{ in_array($item->status, ['pending','received']) ? 'd-none' : '' }}"> {{ ucwords($item->status) }}</span>
                                                        @foreach( $inventory_item->item_attributes as $attr)
                                                            {{ $attr->attr_val }}
                                                        @endforeach
                                                    </span>
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder available-qty">
                                                        {{ $available_quantity }}
                                                    </td>
                                                    @if(in_array($transfer->status, ['in transit', 'received']))
                                                        @if(app('branch')->id == $transfer->to->id)
                                                            @if('in transit' == $transfer->status)
                                                                <td class="text-secondary text-xs font-weight-bolder transit-qty">
                                                                    @if($transfer->status == 'in transit')
                                                                        {{ $item->transit_qty ?? 0 }}
                                                                    @endif
                                                                </td>
                                                                <td class="text-secondary text-xs font-weight-bolder transit-qty">
                                                                    <input type="number" min="0" class="form-control form-control-sm received-input" value="0" style="min-width: 10px; max-width: 80px">
                                                                </td>
                                                            @endif
                                                            @if('received' == $transfer->status)
                                                                <td class="text-secondary text-xs font-weight-bolder received-qty">
                                                                    {{ $item->received_qty ?? 0 }}
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td class="text-secondary text-xs font-weight-bolder transit-qty">
                                                                @if($transfer->status == 'in transit')
                                                                    {{ $item->transit_qty ?? 0 }}
                                                                @endif
                                                            </td>
                                                        @endif
                                                    @else
                                                        <td class="text-secondary text-xs font-weight-bolder">
                                                            <input type="number" min="0" class="form-control form-control-sm send-input" value="{{ $item->send_qty ?? 0 }}" style="min-width: 10px; max-width: 80px">
                                                        </td>
                                                    @endif
                                                    <td>
                                                        <button type="button" data-toggle="tooltip" data-placement="top" title="Remove" class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                                                            <i class="far fa-trash-alt me-2" aria-hidden="true"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr id="table-empty-notice-input">
                                                <td colspan="9" class="text-center">
                                                    <div class="text-uppercase text-secondary text-xs font-weight-bolder">No Data Available</div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-12 mt-4 d-flex justify-content-end">
                                <input type="hidden" id="status" name="status" value="">
                                <a href="{{ route('transfer.index') }}" class="btn btn-sm bg-secondary text-white">Close</a>
                                <button type="button" onclick="submitForm(event, '{{ $transfer->status ?? '' }}')" class="btn btn-sm bg-dark text-white ms-2 click-once">Save</button>
                            @if($transfer->status === 'draft')
                                    <button type="button" onclick="submitForm(event, 'in transit')" class="btn btn-sm bg-gradient-faded-primary text-white ms-2 click-once">Send</button>
                                @endif
                                @if($transfer->status === 'in transit' && app('branch')->id == $transfer->to->id)
                                    <button type="button" onclick="submitForm(event, 'received')" class="btn btn-sm bg-gradient-faded-primary text-white ms-2 click-once">Receive</button>
                                @endif
                                <button type="button" class="btn btn-sm bg-primary text-white ms-2 click-once">Print</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <x-search-inventory></x-search-inventory>
    <script>
        $(document).ready(function() {
            $('#purchase-order-table-body').on('click', '.row-remove-btn', function() {
                // Remove the closest table row
                $(this).closest('tr').remove();
            });
        });

        function submitForm(e, status = "none"){
            e.preventDefault();
            if ($("#inventory-form").valid()) {
                $('#status').val(status);
                $("#inventory-form").submit();
            }
        }

        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");

        $("form").submit(function() {
            var $purchase_order_items = $("<input/>", {
                type: 'hidden',
                name: 'transfer_items',
                value: getTransferItems()
            });
            $(this).append($purchase_order_items);
            this.submit();
        });

        function getTransferItems(){
            var ordersData = [];

            $('#transfer-items-table-body tr').each(function() {
                var row = $(this);
                var itemId = row.find("input[name='item_id']").val(); // Adjust selector as needed
                var send_qty = row.find(".send-input").val(); // Adjust selector as needed
                var transit_qty = row.find(".transit-qty").text().trim();
                var received_qty = row.find(".received-input").val();

                // Construct the JSON object for the current row
                var order = {
                    item_id: itemId,
                    send_qty: send_qty,
                    transit_qty: transit_qty,
                    received_qty: received_qty,
                };

                // Add the order object to the ordersData array
                ordersData.push(order);
            });

            return JSON.stringify(ordersData);
        }

        function appendTranfserItem(data){
            let exitLoop = false;
            $("#transfer-items-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    let item_id = $(this).find("input[name='item_id']").val();
                    if(item_id === data.id){
                        exitLoop = true;
                        return false;
                    }
                }
            });

            if (exitLoop) {
                return false;
            }
            $('#table-empty-notice-input').remove();

            let count = 1;
            $("#transfer-items-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    count++;
                }
            });
            $("#transfer-items-table-body").append(`
             <tr class="data-row">
                <input type="hidden" value="${data.id}" name="item_id">
                <td class="text-secondary text-xs font-weight-bolder">
                    ${count}
                </td>
                <td class="text-secondary text-xs font-weight-bolder w-40">
                <span class="text-xs font-weight-bolder">
                    ${data.name}
                </span>
                </td>
                <td class="text-secondary text-xs font-weight-bolder">
                    ${data.qty}
                </td>
                <td class="text-secondary text-xs font-weight-bolder">
                    <input type="number" min="0" class="form-control form-control-sm send-input" value="0" style="min-width: 10px; max-width: 80px">
                </td>
                <td>
                    <button type="button" data-toggle="tooltip" data-placement="top" title="Remove" class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                        <i class="far fa-trash-alt me-2" aria-hidden="true"></i>
                    </button>
                </td>
            </tr>
        `);

        }

    </script>
@endsection
