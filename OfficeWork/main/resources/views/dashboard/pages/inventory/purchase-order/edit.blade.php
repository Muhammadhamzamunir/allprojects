@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('purchase-order.index') }}';"><b>Purchase Order</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($purchaseOrder) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form action="{{ isset($purchaseOrder) ?  route('purchase-order.update', $purchaseOrder) : route('purchase-order.create') }}" method="post" id="inventory-form" role="form">
        @csrf
        @if(isset($purchaseOrder))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Purchase Order
                            @if(isset($purchaseOrder))  #{{ $purchaseOrder->uid }} -
                                <span class="badge badge-sm bg-gradient-{{ text_color($purchaseOrder->status) }}">{{ ucwords($purchaseOrder->status) }}</span>
                            @endif</p>
                        <div class="row">
                            <div class="col-6">
                                <div class="row mb-1">
                                    <div class="col-7">
                                        <div>
                                            <label class="col-form-label-sm"> Vendor</label>
                                            @php
                                                $vendors = \App\Http\Services\Database\VendorService::build()->get();
                                            @endphp
                                            <select class="form-control form-control-sm" name="vendor_id" autocomplete="off">
                                                <option value="">None</option>
                                                @foreach($vendors AS $vendor)
                                                    <option value="{{ $vendor->id }}" {{  isset($purchaseOrder) && ($purchaseOrder->vendor?->id == $vendor->id) ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="col-form-label-sm"> Vendor Note</label>
                                            <textarea class="w-100 text-sm" name="vendor_note" style="height: 75px">{{ $purchaseOrder->vendor_note ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Reference #</label>
                                    <input type="text" class="form-control form-control-sm" name="reference" placeholder="Reference #" value="{{ $purchaseOrder->reference_number ?? '' }}">
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Order Date</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="datetime-local" class="form-control form-control-sm" name="order_date" value="{{ $purchaseOrder->ordered_date ?? '' }}"/>
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Expected Date</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="datetime-local" class="form-control form-control-sm" name="expected_date" value="{{ $purchaseOrder->due_date ?? '' }}"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Tracking Number</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="text" class="form-control form-control-sm" name="tracking_number" placeholder="Tracking Number" value="{{ $purchaseOrder->tracking_number ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Shipping Via</label>
                                    <div class="input-group date" id='datetimepicker5'>
                                        <input type="text" class="form-control form-control-sm" name="shipping_via" placeholder="Shipping Via" value="{{ $purchaseOrder->shipping_via ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group m-0">
                                    <label class="col-form-label-sm">Ship / Deliver To</label>
                                    <textarea class="w-100 text-sm" id="notes-input" name="ship_to" style="height: 75px">{{ $purchaseOrder->ship_to ?? '' }}</textarea>
                                </div>

                            </div>
                        </div>
                        <br>
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Purchase Order Items</p>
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
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Retail Price</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Available Qty</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">To Order Qty</th>
                                            @if(in_array($purchaseOrder?->status, ['ordered', 'received', 'finished']))
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Received Qty</th>
                                            @endif
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unit Cost</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                                        </tr>
                                        </thead>
                                        <tbody id="purchase-order-table-body">
                                            @foreach($purchaseOrderItems as $key => $item)
                                                @php
                                                    $inventory_item = $item->inventory_item;
                                                    $branch_inventory = $inventory_item?->branch_inventory->where('business_branch_id', app('branch')?->id)->first();
                                                    $special_order =  $item->special_order;
                                                    if(in_array($purchaseOrder?->status, ['ordered', 'received'])){
                                                        $special_orders = $inventory_item->special_order->filter(function ($order){
                                                            return in_array($order->status, ['ordered', 'received']);
                                                        });
                                                    }
                                                @endphp
                                                <tr class="data-row">
                                                    <input type="hidden" value="{{ $inventory_item?->id }}" name="item_id">
                                                    <input type="hidden" value="{{ $special_order?->id }}" name="special_order_id">
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        {{ $key+1 }}
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder w-40">
                                                        <div class="d-flex flex-column">
                                                              <span class="text-xs font-weight-bolder">
                                                            {{ ucwords($inventory_item->inventory->name) }}
                                                                  @foreach( $inventory_item->item_attributes as $attr)
                                                                      {{ $attr->attr_val }}
                                                                  @endforeach
                                                        </span>
                                                            @if($special_order)
                                                                <span class="text-danger text-xxs mt-1">Special Order</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        ${{ number_format($branch_inventory->price, 2) }}
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        {{ $branch_inventory->in_stock_quantity }}
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        <input type="number" min="0" class="form-control form-control-sm order-input" value="{{ $item->order_qty }}" style="min-width: 10px; max-width: 80px" @if(!in_array($purchaseOrder->status, [\App\Enums\PurchaseOrderStatusEnum::DRAFT->value])) disabled @endif>
                                                    </td>
                                                    @if(in_array($purchaseOrder->status, ['ordered', 'received', 'finished']))
                                                        <td class="text-secondary text-xs font-weight-bolder">
                                                            <input type="number" min="0" class="form-control form-control-sm received-input" value="{{ $item->received_qty ?? 0 }}" style="min-width: 10px; max-width: 80px" @if(in_array($purchaseOrder->status, ['received', 'finished'])) disabled  @endif>
                                                        </td>
                                                    @endif
                                                    <td class="text-secondary text-xs font-weight-bolder">
                                                        <input type="number" step="0.01" class="form-control form-control-sm cost-input" value="{{ $item->unit_cost > 0 ?  $item->unit_cost : $inventory_item->cost }}" style="min-width: 10px; max-width: 80px"  @if(!in_array($purchaseOrder->status, [\App\Enums\PurchaseOrderStatusEnum::DRAFT->value])) disabled @endif>
                                                    </td>
                                                    <td class="text-secondary text-xs font-weight-bolder total">
                                                        ${{ number_format( (float)$item->cost, 2) }}
                                                    </td>
                                                    <td>
                                                        @if(!in_array($purchaseOrder->status, [\App\Enums\PurchaseOrderStatusEnum::DRAFT]))
                                                            <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Locked"  class="btn btn-link text-gradient-dark px-1 mb-0">
                                                                <i class="fa fa-lock text-xs" aria-hidden="true"></i>
                                                            </button>
                                                        @else
                                                            <button type="button" data-toggle="tooltip" data-placement="top" title="Remove" class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                                                                <i class="far fa-trash-alt me-2" aria-hidden="true"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-4">
                                <div class="d-flex justify-content-between">
                                    <label class="col-form-label-sm font-weight-bolder">Subtotal: </label>
                                    <span class="text-uppercase font-weight-bolder"
                                          id="subtotal-amount">${{ $purchaseOrder->subtotal ?? 0.00 }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <label class="col-form-label-sm font-weight-bolder">Shipping: </label>
                                    <input type="number" step="0.01" class="form-control form-control-sm" value="{{ $purchaseOrder->shipping ?? 0.0 }}" name="shipping" style="min-width: 10px; max-width: 80px" @if(!in_array($purchaseOrder->status, [\App\Enums\PurchaseOrderStatusEnum::DRAFT->value])) disabled @endif>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <label class="col-form-label-sm font-weight-bolder">Others: </label>
                                    <input type="number" step="0.01" class="form-control form-control-sm cost-input" value="{{ $purchaseOrder->others ?? 0.0 }}" name="others" style="min-width: 10px; max-width: 80px" @if(!in_array($purchaseOrder->status, [\App\Enums\PurchaseOrderStatusEnum::DRAFT->value])) disabled @endif>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <label class="col-form-label-sm"><h6><b>Total</b></h6></label>
                                    <h5><span class="text-uppercase font-weight-bolder ms-4"
                                              id="total-amount">${{ $purchaseOrder->total ?? 0.00 }}</span></h5>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-12 mt-4 d-flex justify-content-end">
                                <input type="hidden" id="status" name="status" value=""  autocomplete="off">
                                <a href="{{ route('purchase-order.index') }}" class="btn btn-sm bg-secondary text-white">Cancel</a>
                                <button type="button" onclick="submitForm(event, '{{ $purchaseOrder->status ?? "" }}')" class="btn btn-sm bg-dark text-white ms-2 click-once">Save</button>
                                @if($purchaseOrder->status == 'draft')
                                    <button type="button" onclick="submitForm(event, 'ordered')" class="btn btn-sm bg-gradient-faded-primary text-white ms-2 click-once">Order</button>
                                    <button type="button" onclick="submitForm(event, 'archived')" class="btn btn-sm bg-secondary text-white ms-2 click-once">Archive</button>
                                @endif
                                @if($purchaseOrder->status == 'ordered')
                                    <button type="button" onclick="submitForm(event, 'received')" class="btn btn-sm bg-gradient-faded-primary text-white ms-2 click-once">Receive and Add to Inventory</button>
                                @endif
                                @if($purchaseOrder->status == 'received')
                                    <button type="button" onclick="submitForm(event, 'finished')" class="btn btn-sm bg-gradient-faded-primary text-white ms-2 click-once">Finished</button>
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
            // Attach click event listener to the 'Receive All Items' button
            $('#receive-all-items').click(function() {
                // Iterate through each row in the table
                $('#purchase-order-table-body tr.data-row').each(function() {
                    // For each row, find the 'received-input' and 'order-input'
                    var receivedInput = $(this).find('.order-input').val(); // Get the value of the received input
                    $(this).find('.received-input').val(receivedInput); // Set the value of the order input to match the received input
                });
            });

            // Trigger calculation on input changes
            $('.order-input, .received-input, .cost-input, input[name="shipping"], input[name="others"]').on('change', calculateTotals);

            $('#purchase-order-table-body').on('click', '.row-remove-btn', function() {
                // Remove the closest table row
                $(this).closest('tr').remove();

                // Recalculate totals after removal
                calculateTotals();
            });
            // Initial calculation on page load
            calculateTotals();
        });

        function submitForm(e, status = "none"){
            e.preventDefault();
            if ($("#inventory-form").valid()) {
                $('#status').val(status);
                $("#inventory-form").submit();
            }
        }

        function calculateTotals() {
            let subtotal = 0;
            // Calculate each row's total and sum them up for the subtotal
            $('#purchase-order-table-body tr.data-row').each(function() {
                let qty = $(this).find('.order-input').val();
                @if($purchaseOrder->status != 'draft')
                    let received_qty = parseInt($(this).find('.received-input').val());
                    qty =  received_qty > 0 ? received_qty : qty;
                @endif

                let cost = $(this).find('.cost-input').val();
                const rowTotal = parseInt(qty) * parseFloat(cost, 2);
                $(this).find('.total').text(`$${rowTotal.toFixed(2)}`)
                subtotal += rowTotal;
            });

            // Update subtotal
            $('#subtotal-amount').text(`$${subtotal.toFixed(2)}`);

            // Read shipping and others
            const shipping = parseFloat($('input[name="shipping"]').val()) || 0;
            const others = parseFloat($('input[name="others"]').val()) || 0;

            // Calculate and update final total
            const total = subtotal + shipping + others;
            $('#total-amount').text(`$${total.toFixed(2)}`);
        }


        function getPurchaseOrderItems(){
            var ordersData = [];

            $('#purchase-order-table-body tr').each(function() {
                var row = $(this);
                var itemId = row.find("input[name='item_id']").val();
                var special_order_id = row.find("input[name='special_order_id']").val() || null;
                var orderQty = row.find(".order-input").val();
                var receivedQty = row.find(".received-input").val();
                var cost = row.find(".cost-input").val();
                var retailPrice = parseFloat(row.find(".retail-price").text());
                var total = removeCurrencySymbol(row.find(".total").val());

                // Construct the JSON object for the current row
                var order = {
                    item_id: itemId,
                    special_order_id: special_order_id,
                    order_qty: orderQty,
                    received_qty: receivedQty,
                    cost: cost,
                    retail_price: retailPrice,
                    total: total,
                };

                // Add the order object to the ordersData array
                ordersData.push(order);
            });

            return JSON.stringify(ordersData);
        }

        function appendPurchaseOrderItem(data){
            let exitLoop = false;
            $("#purchase-order-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    let item_id = $(this).find("input[name='item_id']").val();
                    if(item_id === data.id){
                        exitLoop = true;
                        return false;
                    }
                }
            });

            console.log(data.sale_price);
            if (exitLoop) {
                return false;
            }
            $('#table-empty-notice-input').remove();

            let count = 1;
            $("#purchase-order-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    count++;
                }
            });
            $("#purchase-order-table-body").append(`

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
                  <span class="text-xs font-weight-bolder retail-price">
                        ${data.sale_price}
                    </span>
                </td>
                <td class="text-secondary text-xs font-weight-bolder">
                     ${data.qty}
                </td>
                </td>
                <td class="text-secondary text-xs font-weight-bolder">
                    <input type="number" min="0" class="form-control form-control-sm order-input" value="0" style="min-width: 10px; max-width: 80px" onchange="calculateTotals()">
                </td>
                    @if(in_array($purchaseOrder->status, ['ordered', 'received']))
                    <td class="text-secondary text-xs font-weight-bolder">
                        <input type="number" min="0" class="form-control form-control-sm received-input" value="0" style="min-width: 10px; max-width: 80px">
                    </td>
                    @endif
                <td class="text-secondary text-xs font-weight-bolder">
                    <input type="number" step="0.01" class="form-control form-control-sm cost-input" value="${data.sale_price}" style="min-width: 10px; max-width: 80px">
                </td>
                <td class="text-secondary text-xs font-weight-bolder total">
                    0
                </td>
                <td>
                    <button type="button" data-toggle="tooltip" data-placement="top" title="Remove" class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                        <i class="far fa-trash-alt me-2" aria-hidden="true"></i>
                    </button>
                </td>
            </tr>
        `);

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
                name: 'purchase_order_items',
                value: getPurchaseOrderItems()
            });
            var subtotal_amount = $("<input/>", {
                type: 'hidden',
                name: 'subtotal',
                value: removeCurrencySymbol($('#subtotal-amount').text())
            });
            var total = $("<input/>", {
                type: 'hidden',
                name: 'total',
                value: removeCurrencySymbol($('#total-amount').text())
            });
            $(this).append($purchase_order_items);
            $(this).append(subtotal_amount);
            $(this).append(total);
            this.submit();
        });

    </script>
@endsection
