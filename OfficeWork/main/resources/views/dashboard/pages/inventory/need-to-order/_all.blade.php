@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Need to Order</b></li>
@endsection
@section('page-content')
    @php
        $vendors = \App\Http\Services\Database\VendorService::build()->get();
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between px-2">
                        <div class="col-6 d-flex align-items-center">
                            <i class="fas fa-boxes me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Need to Order</h4>
                        </div>
                        <div class="col-6 d-flex align-items-center justify-content-end">
                            @if(app('branch')->main)
                                <form action="{{ route('purchase-order.store')}}" method="post" id="purchase-order-form">
                                    @csrf
                                    <input type="hidden" name="data" id="table_data">
                                    <button type="button" class="btn btn-sm bg-gradient-primary text-white text-end mb-1 rounded-1" id="place-purchase-order-btn" disabled>
                                        <span class="ms-1">Place Purchase Order</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0" id="need-to-order-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    <input class="cursor-pointer" type="checkbox" id="select-all">
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Inventory ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Inventory Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">In Stock</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Needed</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Special Order</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">To Order</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Vendor</th>
                            </tr>
                            </thead>
                            <tbody id="need-to-order-table-body">
                            @foreach($inventory_items as $item)
                                {{-- @continue($item->uid != 'ITE00011') --}}
                                @php
                                        $special_orders = $item->special_order->filter(function ($special_order){
                                            return in_array($special_order->status, ['not ordered']);
                                        });
                                      $special_order_qty = $special_orders->sum('qty') ?? 0;
                                      $inventory = $item->inventory;
                                      $branch_inventory = $item?->branch_inventory->where('business_branch_id', app('branch')?->id)->first();
                                      if (!isset($branch_inventory)) continue;
                                      [$order_status, $order_type, $in_stock_qty, $in_order_qty, $needed_qty, $order_qty] = \App\Facades\Helper::getOrderStatusAndType($branch_inventory, $item);
                                      $order_qty += $special_order_qty;

                                      if ($branch_inventory->status == "special order") {
                                          $toOrderQty = $item->quote_item->map(function ($quoteItem){
                                              return (int)$quoteItem->quantity;
                                          })->count();
                                      }
                                      $attached_tickets = $item->quote_item->filter(function ($quoteItem){
                                          $ticket =  $quoteItem->quote->ticket->first();
                                          if (!isset($ticket)) return false;
                                          return $ticket->status == "open";
                                      })->map(function ($item) {
                                          return $item->quote->ticket->first()?->uid;
                                      })->unique();
                                @endphp
                                <tr>
                                    <td class="text-start">
                                        <input type="checkbox" class="row-checkbox cursor-pointer" name="selected_items[]" value="{{ $item->id }}" {{ is_null($inventory->vendor) ? 'disabled' : '' }}>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xs font-weight-bold">{{ $item->uid }}</span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bolder">
                                                {{ ucwords($inventory->name) }}
                                                @foreach( $item->item_attributes as $attr)
                                                    {{ ucwords($attr->attr_val) }}
                                                @endforeach
                                            </span>
                                    <td class="text-start text-xs">
                                        <span class="badge badge-sm bg-gradient-{{ text_color($branch_inventory?->status) }}">{{ ucwords($branch_inventory->status) }}</span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bold">
                                                {{ $in_stock_qty }}
                                            </span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bold">
                                                {{ $needed_qty }}
                                            </span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bold">
                                                {{ $special_order_qty }}
                                            </span>
                                    </td>
                                    <td class="text-start">
                                            <span class="text-xs font-weight-bold">
                                                {{ $order_qty }}
                                            </span>
                                    </td>
                                    <td class="text-start">
                                        <select class="form-control form-control-sm vendor" name="vendor"  autocomplete="off">
                                            <option value="">None</option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{$vendor->id}}" {{  $vendor->name == $inventory->vendor?->name ? 'selected' : '' }}>{{ ucwords($vendor->name) }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <input type="hidden" name="tickets" value="">
                                    <input type="hidden" name="qty_to_order" value="{{ $order_qty }}">
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="inventory_id" value="{{ $inventory->id }}">
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="importInventoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-end">
                        <button type="button" id="closeAddItemModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="table-responsive p-0  px-2">
                        <table class="table align-items-center justify-content-center mb-0" id="items-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Inventory ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Qty to Order</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <br>
                    <div class="nav nav-tabs justify-content-start border-secondary mb-4">
                        <a class="nav-item nav-link text-bold font-weight-bolder text-sm active" data-toggle="tab" href="#transfer-request">Transfer Request</a>
                        <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" href="#online-order">Online Order</a>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="transfer-request">
                            <div class="text-center">
                                <h6 class="text-secondary font-weight-bolder"><i class="fas fa-exclamation-circle me-2"></i>No Branch to Request</h6>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="online-order">
                            <div class="m-4">
                                <form name="product-catalog" id="product-catalog-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
                                    <input type="hidden" name="order_type" value="online_order">
                                    <input type="hidden" name="inventory_id" id="inventory_id">
                                    <p class="text-sm text-capitalize font-weight-bolder">Order Details</p>
                                    <div class="row mb-2">
                                        <div class="col-xl-8 col-lg-8 col-md-8">
                                            <label class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm order_invnetory_name" name="name" required
                                                   placeholder="e.g i14 PRO">
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Vendor / Store Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="store_name" placeholder="Name" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Weblink <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="weblink" placeholder="Weblink" required>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Tracking # <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="tracking_number" placeholder="i.e #64565465" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Receipt # <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="receipt_number" placeholder="i.e #634545345">
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-xl-8 col-lg-8 col-md-12">
                                            <label class="col-form-label-sm">Notes</label>
                                            <textarea class="w-100 text-sm" id="notes-input" name="notes" style="height: 75px"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Purchase Price (per unit) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" class="form-control form-control-sm"
                                                   name="purchase_price"
                                                   value="{{ isset($inventory) ? $inventory->purchase_price : '' }}"
                                                   placeholder="Purchase Price">
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-4">
                                            <label class="col-form-label-sm">Sale Price (per unit)</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" name="sale_price" placeholder="Sale Price" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="text-end">
                                            <button type="button" id="product-inventory-form-cancel-btn" class="btn btn-sm bg-gradient-faded-dark text-white mb-2">Cancel</button>
                                            <button type="button" id="product-inventory-form-submit-btn" class="btn btn-sm bg-gradient-dark mb-2">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        $categories = \App\Http\Services\Database\InventoryCategoryService::query()->get();
    @endphp
    <script>
        let table = $('#need-to-order-table').DataTable({
            "order": [],
        });

        $('#need-to-order-table_filter').addClass('d-flex');

        $('#need-to-order-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_vendor">
                        <option selected value="">Filter by Vendor</option>
                        <option value="----">None</option>
                        @foreach($vendors as $vendor)
                                <option value="{{$vendor->id}}">{{ ucwords($vendor->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="In Stock">In Stock</option>
                        <option value="Need to Order">Need to Order</option>
                        <option value="Out of Stock">Out of Stock</option>
                    </select>
                </div>

                <div class="ms-2">
                    <select class="form-control form-control-sm border-right-corner" id="filter_by_category">
                            <option disabled selected value="">Filter by Category</option>
                        @foreach($categories AS $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
            `);

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            // Get the current value of the external filter
            var filterValue = $('#filter_by_vendor').val().trim();

            // Get the value of the select element in the 4th column (index 3) of the current row
            var selectValue = $(table.row(dataIndex).node()).find('td:eq(3) select').val();

            if(filterValue === '') return true;
            // Perform the filtering logic: return true to include the row, false to exclude it
            if (selectValue === filterValue) return true; // Include row
            return false; // Exclude row
        });

        // Listen to change event on the external filter select element
        $('#filter_by_vendor').on('change', function() {
            // Redraw the table to apply the custom search function
            table.draw();
        });

        $('#filter_by_status').on('change', function (){
            table.columns(4).search($('#filter_by_status').val().trim()).draw();
        });

        $('#filter_by_category').on('change', function (){
            table.columns(2).search($('#filter_by_category').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_vendor').val('');
            $('#filter_by_category').val('');
            table.search('').columns().search('').draw();
        });

        $('.vendor').on('change', function (){
            var vendor = $(this).val();
            $(this).closest('tr').find('.row-checkbox').attr('disabled', (vendor === ""));
        });

        $('#select-all').on('click', function() {
            var checked = this.checked;
            $('#need-to-order-table-body .row-checkbox').prop('checked', checked);
            $('#place-purchase-order-btn').prop('disabled', !checked);
        });


        $('#need-to-order-table-body').on('change', '.row-checkbox', function() {
            // Check if any checkbox is checked
            var anyChecked = $('#need-to-order-table-body .row-checkbox:checked').length > 0;

            // Enable or disable the "Select All" button based on whether any checkbox is checked
            $('#place-purchase-order-btn').prop('disabled', !anyChecked);
        });


        $("#need-to-order-table-body").on("click", "#orderInventoryAction", function() {

            $('#items-table tbody').empty();
            let currentRow = $(this).closest("tr");

            let data_array = [];
            data_array.push({
                id : currentRow.find('td:eq(0)').text().trim(),
                item_id : currentRow.find('input[name="item_id"]').val(),
                inventory_id : currentRow.find('input[name="inventory_id"]').val(),
                name : currentRow.find('td:eq(1)').text().replace(/\s+/g, ' ').trim(),
                qty : currentRow.find('input[name="qty_to_order"]').val(),
            });

            data_array.forEach((element, index) => {
                $('#items-table tbody').append(`
                    <tr>
                        <input type="hidden" name="item_id" value="${ element.item_id}">
                        <td>
                            <span class="text-xs font-weight-bold">${ element.id }</span>
                        </td>
                        <td class="text-start">
                            <span class="text-xs font-weight-bolder">${ element.name }</span>
                        </td>
                        <td class="text-start" style="width: 10% !important;">
                            <input type="number" min="1" name="qty-input" class="form-control form-control-sm qty-input" value="${ element.qty }">
                        </td>
                    </tr>
                `);

                $('.order_invnetory_name').val(element.name);
                $('#inventory_id').val(element.inventory_id);
            });

            var formData = new FormData();
            formData.append('items', JSON.stringify(data_array));
            $.ajax({
                type: 'POST',
                url: '{{ route('transfer.branches') }}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function (xhr) {
                    if(xhr.data){
                        $('#transfer-request').empty();
                        xhr.data.forEach((element, index) => {
                            branch_name = element.branch_name;
                            $('#transfer-request').append(`
                                <div class="row p-2 mb-2 w-100 c-hover">
                                <div class="col-12">
                                    <a onclick="storeTransferRequest('${ element.uid }')"  class="d-flex align-items-center">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        <h6 class="m-0">${ branch_name.charAt(0).toUpperCase() + branch_name.slice(1)}</h6>
                                    </a>
                                </div>
                            </div>
                            `);
                        });
                    }
                },
                error: function (){
                    showError();
                }
            });

            $('#importInventoryModal').modal('show');

        });

        function getBranches(data){
            let branches;
            var formData = new FormData();
            formData.append('items', JSON.stringify(data));
            $.ajax({
                type: 'POST',
                url: '{{ route('transfer.branches') }}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function (xhr) {
                    branches =  xhr.data;
                },
                error: function (){
                    showError();
                }
            });

            return branches;
        }


        $("#product-inventory-form-cancel-btn").on("click", function() {
            $("#addItem .close").click();
        });

        $('#serialized_sku').on('change', function (){
            if($('#serialized_sku').is(':checked')){
                $('#serialized_sku_input').addClass('d-none');
            }else{
                $('#serialized_sku_input').removeClass('d-none');
            }
        });

        $("#product-inventory-form-submit-btn").on("click", function() {
            var form = document.forms.namedItem("product-catalog");
            var formData = new FormData(form);
            let data = Object.fromEntries(formData);

            if($("#product-catalog-form").valid()){
                formData.append('inventory_type', 'inventory_item');
                formData.append('status', 'special order');
                formData.append('qty', $('input[name="qty-input"]').val());
                $.ajax({
                    type: 'POST',
                    url: '{{ route('inventory.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function (xhr) {
                        showSuccess();
                        data.id = xhr.data.id;
                        data.status = xhr.data.status;
                        data.sale_price = '$'+data.sale_price;
                        form.reset();
                        window.location.reload();
                    },
                    error: function (){
                      showError();
                    }
                });
            }
        });

        $("#create-transfer-request-btn").on("click", function() {
            $('#table_data').val(tableData());
            $("#transfer-form").submit();
        });

        $("#place-purchase-order-btn").on("click", function() {
            $('#table_data').val(tableData());
            $("#purchase-order-form").submit();
        });

        function tableData(){
            var ordersData = [];

            $('#need-to-order-table tbody tr').each(function() {
                var row = $(this);

                // Check if the checkbox in the current row is checked
                var isChecked = row.find("input[type='checkbox'].row-checkbox").is(':checked');

                // If the checkbox is not checked, skip this row
                if (!isChecked) {
                    return true; // equivalent to 'continue' in a traditional loop
                }

                // Assuming each row has inputs with classes or IDs for inventory_id, item_id, and qty_to_order
                var inventoryId = row.find("input[name='inventory_id']").val(); // Adjust selector as needed
                var itemId = row.find("input[name='item_id']").val(); // Adjust selector as needed
                var qtyToOrder = row.find("input[name='qty_to_order']").val(); // Adjust selector as needed
                var special_order_qty = row.find("input[name='special_order_qty']").val(); // Adjust selector as needed
                var special_order_id = row.find('input[name="special_order_id"]').val() || null;
                var vendor = row.find("select[name='vendor']").val(); // Adjust selector as needed

                // Construct the JSON object for the current row
                var order = {
                    inventory_id: inventoryId,
                    item_id: itemId,
                    qty_to_order: qtyToOrder,
                    special_order_qty: special_order_qty,
                    special_order_id: special_order_id,
                    vendor: vendor,
                };

                // Add the order object to the ordersData array
                ordersData.push(order);
            });

            return JSON.stringify(ordersData);
        }
    </script>
@endsection

