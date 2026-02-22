<div class="card">
    <div class="card-header border-bottom {{ !$styling ? 'd-none' : '' }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <div class="d-flex justify-content-start align-items-center mb-1">
                <span class="opacity-7 font-weight-bolder text-sm" id="checkin_only_text">Items / Services</span>
                <span class="text-end text-danger text-xs ms-2 d-none" id="work-item-error"><small><b>* Select Work Item </b></small></span>
            </div>
            <div class="d-flex align-items-center justify-content-end">
                <x-search-list-input :placeholder="'Scan or Search Inventory'" :modal="'searchInventoryModal'"></x-search-list-input>
                <a type="button" style="min-width: 100px; max-width: 100px;" class="btn btn-sm bg-gradient-faded-primary text-white w-100 px-0 mb-0 ms-3 text-xxs" data-bs-toggle="modal" data-bs-target="#searchServiceModal"><i class="fa fa-plus text-xs"></i> Service</a>
            </div>
        </div>
    </div>
    @php
        $discounts = \App\Http\Services\Database\DiscountService::query()->getInventoryDiscount();
        $fixed_discounts = $discounts->where('discount_type', 'fixed');
        $time_based_discounts = $discounts->where('discount_type', 'time based');
        $tax_classes = \App\Http\Services\Database\TaxService::query()->getTaxClasses();
    @endphp
    <div class="card-body">
        <div id="product-inventory">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive-lg p-0">
                        <table class="table align-items-center justify-content-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Qty</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unit Price</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subtotal</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"></th>
                            </tr>
                            </thead>
                            <tbody id="inventory-table-body">
                            @if($quote)
                                <input name="quote_id" type="hidden" value="{{$quote->id}}">
                                <input type="hidden" value="" name="item_cost">
                                @foreach($quote->quoteItems as $index => $item)
                                    @php
                                    $inventoryItem = $item?->inventory_item;
                                    $special_order = $item?->special_order;
                                    $purchase_order = null;
                                    $branch_inventory = null;
                                    if(!is_null($special_order)){
                                        $purchase_order = $special_order->purchase_order;
                                    }

                                    if($item?->needed_quantity){
                                      $purchase_order_items = $inventoryItem->purchase_order_item;
                                      if(!$purchase_order_items->isEmpty()){
                                          $purchase_order = $purchase_order_items->first()?->purchase_order;
                                      }
                                    }
                                    $discount = is_null($inventoryItem) ? null : $inventoryItem->inventory?->discount;
                                    $tax = is_null($inventoryItem) ? null : $inventoryItem->inventory->tax;
                                        if(isset($inventoryItem)){
                                            $branch_inventory = $inventoryItem->branch_inventory->where('business_branch_id', $quote->business_branch_id)->first();
                                            $status = '';
                                        }else{
                                            $status = $item->category == 'Service' ? '' : 'Misc';
                                        }
                                        $after_sale_actions =  $item->after_sale_actions;
                                      $taxes = preg_split('/(?=Tax:)/', $item->tax, -1, PREG_SPLIT_NO_EMPTY);
                                      @endphp
                                    <tr class="data-row accordion-toggle">
                                        <input type="hidden" value="{{ $inventoryItem?->id }}" name="item_id" autocomplete="off">
                                        <input type="hidden" value="{{ $item?->id }}" name="quote_item_id" autocomplete="off">
                                        <input type="hidden" class="inventory_qty" value="{{ $branch_inventory?->in_stock_quantity ?? 0 }}" name="inventory_qty"  autocomplete="off">
                                        <input type="hidden" class="needed_qty" value="{{ $item?->needed_quantity ?? 0 }}" name="needed_qty"  autocomplete="off">
                                        <input type="hidden" class="reserved_qty" value="{{ $item?->reserved_quantity ?? 0 }}" name="reserved_qty"  autocomplete="off">
                                        <input type="hidden" class="discount_amount" value="{{ $item->discount_amount }}" name="discount_amount"  autocomplete="off">
                                        <input type="hidden" class="tax_amount" value="{{ $item->tax_amount }}" name="tax_amount">
                                        <input type="hidden" class="price" value="{{ $branch_inventory->price ?? $item->price }}" name="price">
                                        <input type="hidden" class="special_order" value="{{ $special_order }}" name="special_order">
                                        <input type="hidden" class="purchase_order" value="{{ $purchase_order }}" name="purchase_order">
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder w-40" style="max-width: 15px !important;">
                                            <span class="font-weight-bolder item_name text-dark text-break cursor-pointer" @if(!$item->paid || request()->routeIs('sale.*')) data-toggle="collapse" data-target="#row-{{$index}}" data-bs-toggle="tooltip" data-bs-placement="top" title="Click to Add/Edit Details" @endif>@if(isset($inventoryItem)) {{ucwords($inventoryItem->inventory?->name)}} @foreach($inventoryItem?->item_attributes as $attr) {{ ucwords($attr->attr_val) }}@endforeach @else{{ ucwords($item->name) }}@endif </span>
                                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold {{ $status === 'Misc' ? '' : 'd-none' }} status">{{ ucwords($status) }}</span>
                                            <span class="font-weight-bold text-xs inventory-quantity-warning-text">
                                                @if($item->category == "Item" && $item->needed_quantity > 0)<br>
                                                    <small class="text-danger">{{ max($item->needed_quantity, 0) }} Out of Stock:
                                                        @if(!is_null($purchase_order))
                                                            <span class="text-{{ text_color($purchase_order->status) }}">{{ ucwords($purchase_order->status) }}</span>
                                                            <span class="text-secondary text-decoration-underline cursor-pointer" onclick="window.location='{{ route('purchase-order.edit', $purchase_order) }}';">
                                                                {{ '#'.$purchase_order->uid}}
                                                            </span>
                                                        @else
                                                            <span class="text-secondary">Not Ordered</span>
                                                        @endif
                                                    </small>
                                                @endif</span>
                                            <span class="font-weight-bold text-xs special-order-text">@if(!is_null($special_order))<br><small class="text-danger">Special Order: <span class="text-{{ text_color($special_order->status) }}">{{ ucwords($special_order->status) }}</span> @if(!is_null($purchase_order)) <span class="text-secondary text-decoration-underline cursor-pointer" onclick="window.location='{{ route('purchase-order.edit', $purchase_order) }}';">{{ '#'.$purchase_order->uid}}</span> @endif</small>@endif</span>
                                            <span class="font-weight-bold text-xxs discount-text">@if(!is_null($item->discount_name) && $item->discount_name !== "")<div>{{$item->discount}}</div>@endif</span>
                                            <span class="font-weight-bold text-xxs tax-text">
                                                @if($item->tax !== "")
                                                  @foreach($taxes as $tax)
                                                        <div>{{$tax}}</div>
                                                  @endforeach
                                                @endif</span>
                                                <span class="font-weight-normal text-xxs extras-text">
                                                @if(!$after_sale_actions->isEmpty())
                                                    @foreach($after_sale_actions as $action)
                                                        <span class="text-danger">{{ ucfirst($action->type).' x '.$action->quantity.' - '.ucfirst($action->reason) }}</span>
                                                    @endforeach
                                                @endif
                                            </span>
                                            <span class="font-weight-bold text-xs note-text">@if($item->note !== "")<small class="table-note-text text-secondary d-grid {{ $item->note == "" ? 'd-none' : '' }}"><b>Note:</b><div>{{ $item->note }}</div></small>@endif</span>
                                            <input type="hidden" value="{{ $item->discount_name !== "" ? $item->discount_type : business_setting('currency') }}" name="discount_type" autocomplete="off">
                                            <input type="hidden" value="{{ $item->discount_amount }}" name="discount_amount" autocomplete="off">
                                            <input type="hidden" value="{{ $item->tax_name !== "" ? $item->tax_type : business_setting('currency') }}" name="tax_type" autocomplete="off">
                                            <input type="hidden" value="{{ $item->tax_amount }}" name="tax_amount" autocomplete="off">
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ $item->category }}
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder" style="width: 10% !important;">
                                            <input type="number" name="qty-input" min="1" class="form-control form-control-sm qty-input" value="{{ $item->quantity }}" {{ $item->paid ? 'disabled' : ''}} autocomplete="off">
                                            <input type="hidden" name="hidden-paid-qty" class="form-control form-control-sm" value="{{ $item->quantity }}" autocomplete="off">
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ formatCurrency($item->price) }}
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                                <span>
                                                    {{ formatCurrency($item->subtotal) }}
                                                </span>
                                        </td>
                                        <td class="{{ $item->paid ? 'paid' : 'unpaid'}}">
                                            @if($item->paid && !request()->routeIs('sale.*'))
                                                <button type="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Locked"  class="btn btn-link text-gradient-dark px-1 mb-0">
                                                    <i class="fa fa-lock text-xs" aria-hidden="true"></i>
                                                </button>
                                            @else
                                                <button type="btn" data-toggle="collapse" data-target="#row-{{$index}}" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"  class="btn btn-link text-gradient-dark px-1 mb-0">
                                                    <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                </button>
                                                <button type="btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove"  class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                                                    <i class="far fa-trash-alt me-2"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr class="notes-row collapse" id="row-{{$index}}">
                                        <td colspan=13>
                                            <div class="d-flex justify-content-between mb-2">
                                                <div class="d-flex justify-content-between w-95">
                                                    <div class="d-flex justify-content-start">
                                                        <div class="d-flex flex-column">
                                                            <label class="col-form-label-sm">Discount </label>
                                                            <select class="form-control form-control-sm border-right-corner" name="discount_name" id="inventory_discount">
                                                                <option value="" selected>None</option>
                                                                @foreach($fixed_discounts as $discount)
                                                                    <option value="{{ $discount }}" {{ $item->discount_name == $discount->name ? 'selected' : '' }}>{{ $discount->name }} - {{ $discount->type == business_setting('currency') ? $discount->type.''.$discount->amount :  $discount->amount.''.$discount->type }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="d-flex flex-column ms-2">
                                                            <div class="d-flex justify-content-between">
                                                                <label class="col-form-label-sm">Tax Class</label>
                                                                <div class="form-check ms-1">
                                                                    <input class="form-check-input rounded-1 m-0" name="taxable" type="checkbox" id="taxable" {{ $item->tax !== "" ? 'checked' : '' }}>
                                                                    <label class="col-form-label-sm">Taxable</label>
                                                                </div>
                                                            </div>
                                                            <select class="form-control form-control-sm border-right-corner" name="tax_class" id="inventory_tax" {{ $item->tax !== "" ? '' : 'disabled' }}>
                                                                <option value="" selected>Default</option>
                                                                @foreach($tax_classes as $tax_class)
                                                                    <option value="{{ $tax_class }}" {{ $tax_class->id == (int)$item->tax_class ? 'selected' : '' }}> {{ $tax_class->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        @if($inventoryItem?->inventory->serialized)
                                                            <div class="d-flex flex-column ms-2">
                                                                <label class="col-form-label-sm">Serial Number </label>
                                                                <select multiple="multiple" class="form-control form-control-sm border-right-corner serial_numbers" name="serial_numbers[]" autocomplete="false">
                                                                    @foreach($inventoryItem->serial_numbers->merge($item->serial_numbers_with_trashed) as $serial_number)
                                                                        <option value="{{ $serial_number->serial_number }}" @if(in_array($serial_number->serial_number, $item->serial_numbers_with_trashed->pluck('serial_number')->toArray())) selected @endif> {{ $serial_number->serial_number }} </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <a class="me-2"  data-bs-toggle="tooltip" data-bs-placement="top" title="Minimize" data-toggle="collapse" data-target="#row-{{$index}}">
                                                    <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                            <div id="notes-area">
                                                <textarea class="form-control form-control-sm mb-2 w-100 note-text-input" rows="2" name="note" placeholder="Write Note Here">{{ $item->note }}</textarea>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="form-check {{ $status === 'Misc' ? 'd-none' : '' }}">
                                                            <input class="form-check-input rounded-1 special_order_input" type="checkbox" {{ is_null($special_order) ? '' : 'checked' }} {{ isset($special_order) && in_array($special_order->status, ['ordered', 'received']) ? 'disabled' : '' }}>
                                                            <label class="col-form-label-sm">Special Order</label>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-sm bg-gradient-faded-primary text-white add-note-btn" style="height: fit-content">Add Note</button>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-start extra-checks-row">
                                                @if( request()->routeIs('sale.*'))
                                                    @if(!$after_sale_actions->isEmpty())
                                                        @foreach($after_sale_actions as $action)
                                                            <div class="d-flex justify-content-between align-items-center me-2">
                                                                <div class="form-check me-2">
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm mb-2"></label>
                                                                        <input class="form-check-input rounded-0 apply-extra-check" type="checkbox" checked>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center extra-check-dependent">
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm">Action</label>
                                                                        <select class="form-control form-control-sm me-2" name="extra-action" onchange="applyExtras(this)">
                                                                            <option value="refund" {{ $action->type == "refund" ? 'selected' : '' }}>Refund</option>
                                                                            <option value="exchange" {{ $action->type == "exchange" ? 'selected' : '' }}>Exchange</option>
                                                                            <option value="warranty" {{ $action->type == "warranty" ? 'selected' : '' }}>Warranty</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm">Quantity</label>
                                                                        <input type="number" min="1" value="{{ $action->quantity }}" class="form-control form-control-sm me-2" name="extra-quantity" placeholder="Quantity" onchange="applyExtras(this)">
                                                                    </div>
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm">Serial Number</label>
                                                                        <select multiple="multiple" class="form-control form-control-sm border-right-corner applied_serial_numbers" name="applied_serial_numbers[]">
                                                                            @foreach($item->serial_numbers_with_trashed as $serial_number)
                                                                                <option value="{{ $serial_number->serial_number }}"> {{ $serial_number->serial_number }} </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm">Reason</label>
                                                                        <select class="form-control form-control-sm me-2" name="extra-reason" onchange="applyExtras(this)">
                                                                            <option value="" {{ $action->reason == null ? 'selected' : '' }}>None</option>
                                                                            <option value="defective" {{ $action->reason == "defective" ? 'selected' : '' }}>Defective</option>
                                                                            <option value="damaged" {{ $action->reason == "damaged" ? 'selected' : '' }}>Damaged</option>
                                                                            <option value="not needed" {{ $action->reason == "not needed" ? 'selected' : '' }}>Not Needed</option>
                                                                            <option value="other" {{ $action->reason == "other" ? 'selected' : '' }}>Other</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="d-flex flex-column me-2">
                                                                        <label class="col-form-label-sm">Other Reason </label>
                                                                        <input type="text" class="form-control form-control-sm me-2" value="{{ $action->other_reason }}" placeholder="Other Reason" name="other-reason">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="d-flex justify-content-between align-items-center w-100 row-hover px-2 py-1 mb-1 border-secondary disabled-row me-2">
                                                            <div class="form-check me-2">
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm mb-2"></label>
                                                                    <input class="form-check-input rounded-0 apply-extra-check" type="checkbox">
                                                                </div>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center extra-check-dependent">
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm">Action</label>
                                                                    <select class="form-control form-control-sm me-2" name="extra-action" onchange="applyExtras(this)">
                                                                        <option value="refund">Refund</option>
                                                                        <option value="exchange">Exchange</option>
                                                                        <option value="warranty">Warranty</option>
                                                                    </select>
                                                                </div>
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm">Quantity</label>
                                                                    <input type="number" min="1" value="1" class="form-control form-control-sm me-2" name="extra-quantity" placeholder="Quantity" onchange="applyExtras(this)">
                                                                </div>
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm">Serial Number</label>
                                                                    <select multiple="multiple" class="form-control form-control-sm border-right-corner applied_serial_numbers" name="applied_serial_numbers[]">
                                                                        @foreach($item->serial_numbers_with_trashed as $serial_number)
                                                                            <option value="{{ $serial_number->serial_number }}"> {{ $serial_number->serial_number }} </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm">Reason</label>
                                                                    <select class="form-control form-control-sm me-2" name="extra-reason" onchange="applyExtras(this)">
                                                                        <option value="" selected>None</option>
                                                                        <option value="defective">Defective</option>
                                                                        <option value="damaged">Damaged</option>
                                                                        <option value="not needed">Not Needed</option>
                                                                        <option value="other">Other</option>
                                                                    </select>
                                                                </div>
                                                                <div class="d-flex flex-column me-2">
                                                                    <label class="col-form-label-sm">Other Reason </label>
                                                                    <input type="text" class="form-control form-control-sm me-2" placeholder="Other Reason" name="other-reason">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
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
{{--                            <tfoot>--}}
{{--                            <tr>--}}
{{--                                <th colspan="8">--}}
{{--                                    <div class="d-flex justify-content-between">--}}
{{--                                        <div class="d-flex justify-content-start align-items-end">--}}
{{--                                            <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 mb-0 rounded-1">--}}
{{--                                                <span class="text-xxs ms-1">Special Order All</span>--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                        <div class="d-flex justify-content-end align-items-center d-none" id="global_action_settings">--}}
{{--                                            <div class="d-flex flex-column">--}}
{{--                                                <label class="col-form-label-sm">Global Discount </label>--}}
{{--                                                <select multiple="multiple" class="form-control form-control-sm border-right-corner" name="global_discount[]" id="global_discount">--}}
{{--                                                    @foreach($time_based_discounts as $discount)--}}
{{--                                                        <option value="{{ $discount }}" {{ isset($quote) && $quote->global_discount == '["'.$discount->name.'|'.$discount->type.'|'.$discount->amount.'"]' ? 'selected' : '' }}>{{ $discount->name }} - {{ $discount->type == '$' ? $discount->type.''.$discount->amount :  $discount->amount.''.$discount->type }}</option>--}}
{{--                                                    @endforeach--}}
{{--                                                </select>--}}
{{--                                            </div>--}}
{{--                                            <div class="d-flex flex-column ms-2">--}}
{{--                                                <label class="col-form-label-sm">Set Tax </label>--}}
{{--                                                <select multiple="multiple" class="form-control form-control-sm border-right-corner" name="global_tax[]" id="global_tax">--}}
{{--                                                    @foreach($tax_classes as $tax_class)--}}
{{--                                                        <option value="{{ $tax_class->id }}"> {{ $tax_class->name }}</option>--}}
{{--                                                    @endforeach--}}
{{--                                                </select>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                            </tr>--}}
{{--                            </tfoot>--}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="hidden_receipt_subtotal" value="{{ $quote ? $quote?->subtotal : '0.00' }}">
<input type="hidden" id="hidden_receipt_discount" value="{{ $quote ? $quote->total_discount : '0.00' }}">
<input type="hidden" id="hidden_receipt_tax" value="{{ $quote ? $quote->total_tax : '0.00' }}">
<input type="hidden" id="total_tax" value="{{ $quote ? $quote->total_discount : '0.00' }}">
<input type="hidden" name="total" id="hidden_total-value" value="{{ $quote ? $quote->total : '0.00' }}">
<script>
    $(document).ready(function() {
        $('#search-btn').on('click', function() {
            $('#search-input').focus();
        });
        // Detecting the prefix (Ctrl+B)
        $(document).keydown(function(e) {
            // Ctrl+B to focus on the barcode input
            if (e.ctrlKey && e.which == 66) {
                $('#search-input').focus();
                return false; // prevent default action
            }
        });
        var barcode = '';
        var timer;
        var interval = 200; // Interval to reset the barcode string
        $('input').first().focus();
        $(document).on('keydown', function(e) {
            clearTimeout(timer); // Always clear the previous timer
            // Check if 'Enter' key is pressed
            if (e.which === 13) { // 13 is the keycode for Enter
                if (barcode) {
                    // Prevent default to avoid any form submission
                    e.preventDefault();

                    // Perform the AJAX request
                    $.ajax({
                        url: '{{ route('inventory.scan') }}',
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        beforeSend: function(){
                            setTimeout( $('#loaderModal').modal('show'), 2000);
                        },
                        data: { barcode: barcode },
                        success: function(response) {
                            $('#loaderModal').modal('hide');
                            showSuccess();
                            // Handle success
                            appendData(response.data);
                            calculateTotal();
                            checkNeedToOrderItem();
                            resolveInventoryDependent();
                            // You might want to do something with the response here
                        },
                        error: function(error) {
                            showError();
                            // Handle error
                            console.log('Error:', error);
                        }
                    });

                    // Reset barcode to empty string
                    barcode = '';
                    $('#search-input').val('');
                }
            } else {
                // Capture only keydown for printable keys
                if (e.which >= 32 && e.which <= 126) {
                    barcode += String.fromCharCode(e.which);
                }
            }

            // Reset barcode if no key is pressed within the interval
            timer = setTimeout(function() {
                barcode = '';
            }, interval);
        });

        let global_discount_values = [];
        let global_tax_values = [];
{{--        {{ dd(json_encode($quote->global_discount)) }}--}}
        @if($quote)
            {{--global_discount_values = JSON.parse('{{ json_encode($quote->global_discount) }}');--}}
            {{--global_tax_values = JSON.parse('{{ json_encode($quote->global_discount) }}');--}}
        @endif
        $("#global_discount").multiselect('select', global_discount_values);
        $("#global_tax").multiselect('select', global_tax_values);
        $(".serial_numbers").multiselect('select');
        $(".applied_serial_numbers").multiselect('select');
        $("#global_action_settings").removeClass('d-none');

        // Toggle the disabled state based on the checkbox's checked status
        $('.apply-extra-check').change(function() {
            var $row = $(this).closest('.notes-row');
            if(this.checked) {
                $row.find('.extra-check-dependent input, .extra-check-dependent select, .extra-check-dependent button').prop('disabled', false);
                $row.find('.extra-checks-row div').removeClass('disabled-row');
                applyExtras(this);
            } else {
                $row.find('.extra-check-dependent  input, .extra-check-dependent select, .extra-check-dependent button').prop('disabled', true);
                $row.find('.extra-checks-row div').addClass('disabled-row');
                removeExtra(this);
                calculateTotal();
            }
        });
    });

    function removeExtra(el){
        var row = $(el).closest('.notes-row');
        let prevRow = row.prev("tr");
        prevRow.find("td:eq(1) .extras-text").empty();
    }
    function applyExtras(el){
        var row = $(el).closest('.notes-row');
        // Retrieve the value of the action select menu
        var action = row.find('.extra-check-dependent select[name="extra-action"]').val();
        // Retrieve the value of the quantity input
        var quantity = row.find('.extra-check-dependent input[name="extra-quantity"]').val();
        var reason = row.find('.extra-check-dependent select[name="extra-reason"]').val();
        let extra_text = `${ucfirst(action)} x ${quantity} - ${reason}`;
        let prevRow = row.prev("tr");

        prevRow.find("td:eq(1) .extras-text").empty().append($(`<br><span class="text-danger">${extra_text}</span>`));
        $('#billing_type').val(action);
        calculateTotal();
    }
    function assignTeam(label, section){
        $(section).removeClass('d-none');
        $(label).addClass('d-none');
    }
    function quoteData(){
        var items = [];
        var data = {};
        let totalData = $("#inventory-table-body tr").length;
        if (totalData === 0){
            return null;
        }
        $("#inventory-table-body tr").each(function(){
            if($(this).hasClass('data-row')){
                let currentRow = $(this).closest('tr');
                let next_row =  currentRow.next("tr");
                let apply_extra_check =  next_row.find('.apply-extra-check').is(':checked');
                let extra = [];
                if(apply_extra_check){
                    extra.push({
                        'action': next_row.find('.extra-check-dependent select[name="extra-action"]').val(),
                        'quantity': next_row.find('.extra-check-dependent input[name="extra-quantity"]').val(),
                        'applied_serial_numbers': next_row.find('.extra-check-dependent select[name="applied_serial_numbers[]"]').val(),
                        'reason': next_row.find('.extra-check-dependent select[name="extra-reason"]').val(),
                        'other_reason': next_row.find('.extra-check-dependent input[name="other-reason"]').val(),
                    });
                }
                let price = removeCurrencySymbol($(this).find("td:eq(4)").text());
                let qty = currentRow.find("input[name='qty-input']").val();
                let subtotal = removeCurrencySymbol($(this).find("td:eq(5)").text());
                let item_cost = currentRow.find("input[name='item_cost']").val() ?? 0;
                let discount_amount = currentRow.find(".discount_amount").val() ?? 0;
                let discount =  currentRow.find(".discount-text").text().trim();
                let tax_amount = currentRow.find(".tax_amount").val() ?? 0;
                let tax = currentRow.find(".tax-text").text().trim();
                let needed_qty = currentRow.find("input[name='needed_qty']").val();
                let reserved_qty = needed_qty > 0 ?  parseInt(qty) -  parseInt(needed_qty) : qty;
                items.push({
                    'item_id': currentRow.find("input[name='item_id']").val(),
                    'quote_item_id': currentRow.find("input[name='quote_item_id']").val(),
                    'item': $(this).find(".item_name").text().trim().toLowerCase(),
                    'category': $(this).find("td:eq(2)").text().trim(),
                    'qty': parseInt(qty),
                    'reserved_qty': parseInt(reserved_qty),
                    'needed_qty': parseInt(needed_qty),
                    'status': currentRow.find(".status").text().trim(),
                    'price': parseFloat(price).toFixed(2),
                    'special_order': next_row.find(".special_order_input").is(':checked'),
                    'serial_numbers': next_row.find("select[name='serial_numbers[]']").val(),
                    'item_cost': parseFloat(item_cost).toFixed(2),
                    'discount_name': next_row.find("select[name='discount_name']").val(),
                    'discount_amount': parseFloat(discount_amount).toFixed(2),
                    'discount': discount,
                    'tax_class': next_row.find("select[name='tax_class']").val() ?? "",
                    'tax_amount': parseFloat(tax_amount).toFixed(2),
                    'tax': tax,
                    'subtotal': parseFloat(subtotal).toFixed(2),
                    'paid': $(this).find("td:eq(7)").hasClass('paid'),
                    'note': currentRow.find(".note-text").text().trim().replace("Note:",""),
                    'extra': extra,
                });
            }
        });

        data["items"] = items;
        data["total_discount"] = parseFloat($('#hidden_receipt_discount').val()).toFixed(2);
        data["global_discount"] = parseFloat($('#global_discount').val()).toFixed(2);
        data["global_discount_amount"] = parseFloat($('#global_discount').val()).toFixed(2);
        data["total_tax"] = parseFloat($('#hidden_receipt_tax').val()).toFixed(2);
        data["global_tax"] = parseFloat($('#global_tax').val()).toFixed(2);
        data["global_tax_amount"] = parseFloat($('#global_tax').val()).toFixed(2);
        data["subtotal"] = parseFloat($('#hidden_receipt_subtotal').val()).toFixed(2);
        data["total"] = parseFloat($('#hidden_total-value').val().trim()).toFixed(2);
        return data;
    }

    function checkNeedToOrderItem(){
        let need_to_order = false;

        $("#inventory-table-body tr").each(function(){
            if($(this).hasClass('data-row')){
                let status = $(this).find("td:eq(3)").text().trim();
                if('Out Of Stock' === status || 'Special Order' === status || 'Need to Order' === status){
                    need_to_order = true;
                    $('#start-workorder-btn').addClass('disabled');
                    return true;
                }
            }
            if(need_to_order === false){
                $('#start-workorder-btn').removeClass('disabled');
            }
        });
        return false;
    }

        $('.inventory_input').on('change', function (){
            if($('.inventory_input').is(':checked')){
                $('#product-inventory').removeClass('d-none');
            }else{
                $('#product-inventory').addClass('d-none');
            }
        });


    $("#inventory-table-body").on("change", ".special_order_input", function(e) {
        e.preventDefault();
        calculateTotal();
    });
        $("#inventory-table-body").on("click", ".add-note-btn", function(e) {
            e.preventDefault();
            let note_text, $prev_value;
            let currentRow = $(this).closest("tr");
            let prevRow = currentRow.prev("tr");
            note_text = currentRow.find(".note-text-input").val();
            if(note_text.length === 0) return;
            $prev_value = prevRow.find(".note-text");
            if($prev_value.text() !== ""){
                $prev_value.empty();
            }
            currentRow.collapse('hide');
            prevRow.find("td:eq(1) .note-text").append($(`<small class="table-note-text text-secondary d-grid"><b>Note:</b><div  style="white-space: wrap; word-break: break-all;">`+note_text+`</div></small>`));
        });

        $("#inventory-table-body").on("change", "#inventory_discount", function(e) {
            e.preventDefault();
            calculateTotal();
        });

         $("#inventory-table-body").on("change", "#inventory_tax", function(e) {
            e.preventDefault();
             calculateTotal();
        });

         $("#global_discount").on("change", function(e) {
            e.preventDefault();
             calculateTotal();
        });

         $("#global_tax").on("change", function(e) {
            e.preventDefault();
             calculateTotal();
        });


        $("#inventory-table-body").on('change',  '#taxable', function(){
            let _el_inventory_tax = $(this).closest("tr").find('#inventory_tax');
            if ($(this).is(':checked')) {
                _el_inventory_tax.prop('disabled', false);
            }else {
                _el_inventory_tax.prop('disabled', true);
            }
            calculateTotal();
        });

    $("#inventory-table-body").on("click", ".row-remove-btn", function() {
        $(this).closest("tr").next("tr").remove();
        $(this).closest("tr").remove();
        updateRowNumber();
        checkNeedToOrderItem();
        calculateTotal();
    });

    $("#inventory-table-body").on('change',  '.qty-input', function(){
        calculateTotal();
    });

    function calculateTotalAmount(){
        let total_amount = $('#hidden_total-value').val();
        let payment_amount_info = removeCurrencySymbol($('#payment-amount-info').text());
        payment_amount_info = payment_amount_info === "" ? 0 : payment_amount_info;
        let payment_balance_info = parseFloat(total_amount) - parseFloat(payment_amount_info);
        $('#payment-balance-info').text(formatCurrency(payment_balance_info));
        $('.balance-value').text(formatCurrency(payment_balance_info));
        // checkQuoteRequiredByPreApproval();
    }

    function calculateTotal(){
        let total = 0.0, subtotal = 0.0, total_discount = 0.0, total_tax = 0.0, price_subtotal = 0.0, calculated_subtotal, discount_type = '%', discount_amount;
        let discounts = [];
        let taxes = [];

        $("#inventory-table-body tr").each(function(){
            if($(this).hasClass('data-row')){
                discount_amount = 0.0;
                let quantity = $(this).find("input[name='qty-input']").val();

                let currentRow = $(this).closest('tr');
                let next_row =  currentRow.next("tr");

                let discount = next_row.find("#inventory_discount").val();
                discount = discount === "" ? null : JSON.parse(discount);
                if(discount) {
                    discount_type = discount.type;
                    discount_amount = discount.amount
                }

                let _el_inventory_tax = next_row.find("#inventory_tax");

                let tax_allowed = !(_el_inventory_tax.is(':disabled'));
                let tax_class = _el_inventory_tax.val();
                tax_class = tax_class === "" ? null : JSON.parse(tax_class);
                let base_price = removeCurrencySymbol( $(this).find("input[name='price']").val());
                let price = removeCurrencySymbol($(this).find("td:eq(4)").text());

                let apply_extra_check =  next_row.find('.apply-extra-check').is(':checked');
                if(apply_extra_check){
                    let extra_quantity = next_row.find('.extra-check-dependent input[name="extra-quantity"]').val();
                    quantity -= extra_quantity;
                }

                // Calculate Subtotal
                calculated_subtotal = calculateSubtotal(tax_class, tax_allowed, discount_type, discount_amount, base_price, quantity);
                subtotal = parseFloat(subtotal) + parseFloat(calculated_subtotal.subtotal);
                discount_amount =  parseFloat(calculated_subtotal.discount);
                total_discount +=discount_amount
                total_tax += parseFloat(calculated_subtotal.tax);
                if($(this).find("td:eq(6)").hasClass('paid') && "{{request()->routeIs('sale.*')}}" == 0){
                    return;
                }

                if(discount_amount > 0){
                    price = base_price;
                }
                price_subtotal += (quantity * parseFloat(price));
                // Calculate Price Subtotal
                // $(this).find("td:eq(4)").text(formatCurrency(calculated_subtotal.price));
                $(this).find("td:eq(5)").text(formatCurrency(calculated_subtotal.subtotal));


                /* Calculate Discount if it is Applicable */
                let $discount_text = $(this).find(".discount-text");
                if(discount) {
                    $discount_text.removeClass('d-none').empty();
                    let $discount_rate = discount.type==="$" ? discount.type+discount.amount : discount.amount+discount.type;
                    $discount_text.append(`<br>Discount: ${discount.name}@${$discount_rate} - <span class="discount_amount">${formatCurrency(discount_amount)}</span>`);
                    $(this).find(".discount_amount").val(discount_amount);
                    let discount_object = {};
                    discount_object[`${discount.name}@${$discount_rate}`] = discount_amount;
                    discounts.push(discount_object);
                }else{
                    $discount_text.addClass('d-none').empty();
                }

                /* Calculate Tax if it is allowed */
                if(tax_allowed){
                    let $taxes_text = $(this).find(".tax-text").removeClass('d-none').empty();
                    let taxes_input = ``;
                    Object.entries(calculated_subtotal.taxes).forEach(([tax_name, rate], index, array) => {
                        taxes_input = `<br>Tax: ${tax_name} - <span class="tax_amount">${formatCurrency(rate)}</span>`
                        $taxes_text.append(`${taxes_input}`);
                    });
                    $(this).find(".tax_amount").val(total_tax);
                    taxes.push(calculated_subtotal.taxes);
                }else{
                    $(this).find(".tax-text").addClass('d-none').empty();
                }

                /* check if item is Miscellaneous Item and SKIP Rest */
                let status = $(this).find("td:eq(1) .status").text().trim();
                let category = $(this).find("td:eq(2)").text().trim();
                if(status === 'Misc' || category === 'Service') return;

                /* Check if item is Marked as SPECIAL_ORDER and SKIP Rest */
                if(next_row.find(".special_order_input").is(':checked')){
                    let special_order_status = `<span class="text-secondary">Not Ordered</span>`;

                    let special_order = $(this).find("input[name='special_order']").val();
                    special_order = special_order === "" ? null : JSON.parse(special_order);
                    if(special_order){
                        let url = special_order.purchase_order ? '{{ route("purchase-order.index") }}/'+special_order.purchase_order.id+'/edit' : '';
                       let PO_ID = special_order.purchase_order ? `<span class="text-secondary text-decoration-underline cursor-pointer" onclick="window.open('${url}', '_blank')">#${special_order.purchase_order.uid}</span>` : '';
                        special_order_status = `<span class="text-${ text_color(special_order.status)}">${ special_order.status }</span> ${PO_ID}`;
                    }
                    $(this).find(".special-order-text").empty().append($(`<br><span class="badge badge-outline border-danger text-danger badge-xxs text-xxs text-normal" style="padding: 4px !important; margin-top: 5px;">
                                        Special Order : ${special_order_status}
                                    </span>`));
                    $(this).find("input[name='needed_qty']").val(0);
                    $(this).find(".inventory-quantity-warning-text").empty();
                    return;
                }else{
                    $(this).find(".special-order-text").empty();
                }


                /* Calculate NEEDED_QUANTITY and RESERVED_QUANTITY for this Item based on the IN_STOCK_QUANTITY */
                let inventory_qty = $(this).find(".inventory_qty").val();
                let reserved_qty = 0;
                @if(request()->routeIs('work-order.*'))
                    reserved_qty = parseInt($(this).find("input[name='reserved_qty']").val());
                    // console.log(inventory_qty >= 0);
                    if(parseInt(inventory_qty) >= 0){
                        inventory_qty = parseInt(inventory_qty) + parseInt(reserved_qty);
                    }else{
                        inventory_qty =  parseInt(reserved_qty);
                    }
                @endif
                // console.log(quantity, inventory_qty, reserved_qty);
                if(parseInt(quantity) > parseInt(inventory_qty)){
                    let order_qty = quantity - Math.max(parseInt(inventory_qty), 0);
                    $(this).find("input[name='needed_qty']").val(order_qty);
                    $(this).find("td:eq(1) .inventory-quantity-warning-text").empty().append($(`<br><span class="badge badge-outline border-danger text-danger badge-xxs text-xxs text-normal" style="padding: 4px !important; margin-top: 5px;">
                                        ${ order_qty } Out of Stock : <span class="text-secondary">Not Ordered</span></span>`));
                    // $(this).find("td:eq(1) .inventory-quantity-warning-text").empty().append($(`<!--<br><span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"><span class="text-danger">${ order_qty } Out of Stock:</span> Not Ordered </span>-->`));
                }else{
                    $(this).find("input[name='needed_qty']").val(0);
                    $(this).find("td:eq(1) .inventory-quantity-warning-text").empty();
                }
            }
        });

        {{--if('inclusive' === '{{ business_setting('tax_in_price') }}'){--}}
        {{--    price_subtotal = subtotal;--}}
        {{--}--}}


        $('.receipt_discount').text(formatCurrency(total_discount));
        $('#hidden_receipt_discount').val(total_discount.toFixed(2));
        $('.receipt_tax').text(formatCurrency(total_tax));
        $('#hidden_receipt_tax').val(total_tax.toFixed(2));
        $('.receipt_subtotal').text(formatCurrency(price_subtotal));
        $('#hidden_receipt_subtotal').val(price_subtotal);
        $('.total-value').text(formatCurrency(subtotal));
        $('#hidden_total-value').val(subtotal);

        applyAllDiscountTaxesTypes(calculateTotalOfObject(discounts), calculateTotalOfObject(taxes))
        calculateTotalAmount();
    }

    function calculateSubtotal(tax_class, tax_allowed, discount_type, discount_amount, price, quantity){
        let subtotal_with_discount_tax, subtotal_with_discount, total_discount, subtotal_without_discount_tax, taxes = [], total_tax = 0.0;
        subtotal_without_discount_tax = parseFloat(price)*parseInt(quantity);
            switch (discount_type){
                case '$':
                    total_discount = (parseFloat(discount_amount)*parseInt(quantity));
                    subtotal_with_discount = subtotal_without_discount_tax - total_discount;
                    break;
                case '%':
                    total_discount = (subtotal_without_discount_tax * (parseFloat(discount_amount)/100));
                    subtotal_with_discount = subtotal_without_discount_tax - total_discount;
                    break;
            }

            if(tax_allowed) {
                taxes = calculateTaxes(tax_class, subtotal_with_discount)
                if (taxes) {
                    Object.entries(taxes).forEach(([tax_name, rate]) => {
                        total_tax += rate
                    });
                }
                if('inclusive' === '{{ business_setting('tax_in_price') }}'){
                    price = subtotal_with_discount + total_tax;
                }
                subtotal_with_discount_tax = subtotal_with_discount + total_tax;
            }else{
                subtotal_with_discount_tax = subtotal_with_discount;
            }

        return {
            subtotal : parseFloat(subtotal_with_discount_tax).toFixed(2),
            discount : parseFloat(total_discount).toFixed(2),
            tax : parseFloat(total_tax).toFixed(2),
            taxes : taxes,
            price : price,
        };
    }

    function calculateGlobalTotal(subtotal, prev_discount, prev_tax, global_discounts, global_taxes){
        let total_with_discount = subtotal, total_global_discount = prev_discount, total_global_tax = prev_tax, discount_amount=0.0, tax_amount=0.0;
        if (global_discounts !== null){
            $.each(global_discounts, function (key, discount){
                let discount_array = discount.split('|');

                switch (discount_array[1]){
                    case '$':
                        total_with_discount = subtotal - discount_array[2];
                        total_global_discount = parseFloat(total_global_discount) + parseFloat(discount_array[2]);

                        break;
                    case '%':
                        total_discount = (subtotal * (parseFloat(discount_array[2])/100));
                        total_global_discount = parseFloat(total_global_discount) + parseFloat(total_discount);
                        total_with_discount = total_with_discount - total_discount;
                        break;
                }
            });
        }

        if (global_taxes !== null){
            $.each(global_taxes, function (key, tax){
                let tax_array = tax.split('|');
                switch (tax_array[1]){
                    case '$':
                        total_with_discount = total_with_discount + tax_array[2];
                        total_global_tax = parseFloat(total_global_tax) + parseFloat(tax_array[2]);
                        break;
                    case '%':
                        total_tax = (total_with_discount * (parseFloat(tax_array[2])/100));
                        total_global_tax = parseFloat(total_global_tax) + parseFloat(total_tax);
                        total_with_discount = parseFloat(total_with_discount) + parseFloat(total_tax);
                        prev_tax = parseFloat(prev_tax) + parseFloat(total_tax);
                        break;
                }
            });
        }

        return {
            total : parseFloat(total_with_discount).toFixed(2),
            total_global_discount : parseFloat(total_global_discount).toFixed(2),
            total_global_tax : parseFloat(total_global_tax).toFixed(2),
        };
    }

    function calculateTotalOfObject(array){
        var sums = {};
        array.forEach(function(item) {
            // Iterate over each key in the object
            for (var key in item) {
                // Check if the key already exists in the sums object
                if (sums.hasOwnProperty(key)) {
                    // Add the value to the existing value
                    sums[key] += item[key];
                } else {
                    // Set the initial value
                    sums[key] = item[key];
                }
            }
        });
        return sums;
    }

    function applyAllDiscountTaxesTypes(discount_types, tax_types){
        let _el_discount = $('#discount_types');
        _el_discount.removeClass('d-none').empty();
        if(discount_types && Object.keys(discount_types).length > 0){

            Object.entries(discount_types).forEach(([name, data]) => {
                _el_discount.append(`
                                        <div class="d-flex justify-content-between text-sm">
                                            <span>${name}</span>
                                            <span>${formatCurrency(data)}</span>
                                        </div>
                                    `);
            });
        }else{
            _el_discount.append(`
                        <div class="d-flex justify-content-between text-sm">
                            <span>Discount</span>
                            <span>${ formatCurrency(0) }</span>
                        </div>
                        `);
        }

        if('inclusive' === '{{ business_setting('tax_in_price') }}'){
            let _el = $('#inclusive_tax_types');
            _el.removeClass('d-none').empty();
            if(tax_types && Object.keys(tax_types).length > 0){
                const taxEntries = Object.entries(tax_types).map(([tax_name, data]) => {
                    return `<span>${tax_name} - ${formatCurrency(data)}</span>   `;
                }).join('');

                _el.append(`
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-xs font-weight-light">Including Tax
                            <span class="text-xs receipt_tax">${taxEntries}</span>
                        </span>
                    </div>
                `);
            }

        }else{
            let _el = $('#exclusive_tax_types');
            _el.removeClass('d-none').empty();
            if(tax_types && Object.keys(tax_types).length > 0){
                Object.entries(tax_types).forEach(([tax_name, data]) => {
                    _el.append(`
                            <div class="d-flex justify-content-between text-sm">
                                <span>Tax ${tax_name}</span>
                                <span>${formatCurrency(data)}</span>
                            </div>
                            `);
                });
            }else{
                _el.append(`
                        <div class="d-flex justify-content-between text-sm">
                            <span>Tax</span>
                            <span>${ formatCurrency(0) }</span>
                        </div>
                        `);
            }
        }

    }
    function updateRowNumber(){
         let rowNumber = 1;
        $("#inventory-table-body tr").each(function(){
            if($(this).hasClass('data-row')){
                $(this).find("td:eq(0)").text(rowNumber);
                rowNumber = rowNumber + 1;
            }
        });
    }

    function rowNumber(){
        let notesRowCount = $("#inventory-table-body tr.notes-row").length;
        if(notesRowCount <= 0) {
            return 1;
        } else {
            // Find the last notes-row and extract its ID, then add 1
            let lastNoteRowId = parseInt($("#inventory-table-body tr.notes-row").last().attr('id').replace(/[^0-9]/g, ''));
            return lastNoteRowId + 1;
        }
    }

    function appendData(data){
        let serialized_input = ``;
        let taxes_input = ``;
        var tax_class = data.tax_class;
        if(data.serialized == 1){
            var serial_numbers = data.serial_numbers;
            var options = serial_numbers.map(function(number) {
                return `<option value="${number}">${number}</option>`;
            }).join('');
            serialized_input = `
                <div class="d-flex flex-column ms-2">
                    <label class="col-form-label-sm">Serial Number </label>
                    <select multiple="multiple" class="form-control form-control-sm border-right-corner serial_numbers" name="serial_numbers[]">
                        ${options}
                    </select>
                </div>
            `;
        }

         $('#table-empty-notice-input').addClass('d-none');
         $('#total-section').removeClass('d-none');
         $("#inventory-table-body").append(`
                    <tr class="data-row">
                            <input type="hidden" value="${data.id || ''}" name="item_id">
                            <input type="hidden" class="inventory_qty" value="${ Math.max(parseInt(data.qty), 0) || 0}" name="inventory_qty">
                            <input type="hidden" class="needed_qty" value="0" name="needed_qty">
                            <input type="hidden" class="reserved_qty" value="0" name="reserved_qty">
                            <input type="hidden" class="discount_amount" value="${data.discount_amount || 0}" name="discount_amount">
                            <input type="hidden" class="tax_amount" value="0" name="tax_amount">
                            <input type="hidden" class="price" value="${data.price || 0}" name="price">
                            <input type="hidden" value="${data.item_cost || 0}" name="item_cost">
                            <input type="hidden" class="special_order" name="special_order">
                            <input type="hidden" class="purchase_order" name="purchase_order">
                        <td class="text-secondary text-xs text-center font-weight-bolder">
                           ${rowNumber()}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder w-40">
                            <span class="font-weight-bolder item_name text-dark text-break cursor-pointer" data-toggle="collapse" data-target="#row-${rowNumber()}"  data-bs-toggle="tooltip" data-bs-placement="top" title="Click to Add/Edit Details">${ucfirst(data.name)} </span>
                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold ${ data.status === 'misc' ? '' : 'd-none'} status">${ucfirst(data.status)}</span>
                            <span class="font-weight-bold text-xs inventory-quantity-warning-text"></span>
                            <span class="font-weight-bold text-xs special-order-text">${data.special_order !== undefined && data.special_order ? '<br><small class="text-danger">Special Order: <span>Not Ordered</span></small>' : ''}</span>
                            <div>
                                <span class="font-weight-bold text-xxs discount-text ${data.discount_name === undefined ? 'd-none' : ''}">Discount: ${data.discount_name} - $<span>${data.discount_name}</span></span>
                            </div>
                            <div>
                              <span class="font-weight-bold text-xxs tax-text ${ data.taxable === '0' || data.tax_name === 'undefined' ? 'd-none' : ''}">${taxes_input}</span>
                            </div>
                            <div>
                               <span class="font-weight-bold text-xs note-text w-100"></span>
                            </div>
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            Item
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            <input type="number" name="qty-input" min="1" class="form-control form-control-sm qty-input" value="1" style="min-width: 10px; max-width: 80px">
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                           ${formatCurrency(data.sale_price)}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            <span>
                               ${formatCurrency(data.subtotal)}
                            </span>
                        </td>
                        <td>
                            <button type="btn" data-toggle="collapse" data-target="#row-${rowNumber()}" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"  class="btn btn-link text-gradient-dark px-1 mb-0">
                                <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                            </button>
                            <button type="btn" data-toggle="tooltip" data-placement="top" title="Remove"  class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                                <i class="far fa-trash-alt me-2"></i>
                            </button>
                       </td>
                    </tr>
                    <tr class="notes-row collapse" id="row-${rowNumber()}">
                        <td colspan=13>
                            <div class="d-flex justify-content-between mb-2">
                                <div class="d-flex justify-content-between w-95">
                                <div class="d-flex justify-content-start">
                                    <div class="d-flex flex-column">
                                        <label class="col-form-label-sm">Discount </label>
                                         <select class="form-control form-control-sm border-right-corner" name="discount_name" id="inventory_discount" ${ data.discounts_allowed == 1 ? '' : 'disabled'}>
                                             <option value="" selected>None</option>
                                            @foreach($fixed_discounts as $discount)
                                                <option value="{{ $discount }}" ${ data.discount_name === '{{$discount->name}}' ? 'selected' : '' }>{{ $discount->name }} - {{ $discount->type == '$' ? $discount->type.''.$discount->amount :  $discount->amount.''.$discount->type }}</option>
                                            @endforeach
                                         </select>
                                     </div>
                                     <div class="d-flex flex-column ms-2">
                                        <div class="d-flex justify-content-between">
                                            <label class="col-form-label-sm">Tax Class & Rate</label>
                                            <div class="form-check ms-1">
                                                <input class="form-check-input rounded-1 m-0" name="taxable" type="checkbox" id="taxable" ${ data.taxable == 1 ? 'checked' : ''}>
                                                <label class="col-form-label-sm">Taxable</label>
                                            </div>
                                        </div>
                                         <select class="form-control form-control-sm border-right-corner" name="tax_class" id="inventory_tax" ${ data.taxable == 1 ? '' : 'disabled'}>
                                             <option value="" selected>Default</option>
                                             @foreach($tax_classes as $tax_class)
                                                <option value="{{ $tax_class }}" ${ tax_class?.id == '{{ $tax_class->id }}' ? 'selected' : '' }> {{ $tax_class->name }}</option>
                                            @endforeach
                                         </select>
                                     </div>
                                     ${serialized_input}
                                    </div>
                                    </div>
                                    <a class="me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Minimize" data-toggle="collapse" data-target="#row-${rowNumber()}">
                                        <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div id="notes-area">
                                    <textarea class="form-control form-control-sm mb-2 w-100 note-text-input" rows="2" name="note" placeholder="Write Note Here"></textarea>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="form-check ${ data.status === 'misc' ? 'd-none' : ''}">
                                                <input class="form-check-input rounded-1 special_order_input" type="checkbox" ${data.special_order !== undefined && data.special_order ? 'checked' : ''}>
                                                <label class="col-form-label-sm">Special Order</label>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm bg-gradient-faded-primary text-white add-note-btn" style="height: fit-content">Add Note</button>
                                    </div>
                                </div>
                        </td>
                    </tr>

`);
        $(".serial_numbers").multiselect('select');

    }
</script>
