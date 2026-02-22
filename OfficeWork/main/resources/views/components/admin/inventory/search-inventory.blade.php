<div class="modal fade" id="searchInventoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" style="max-width: 80%" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-end">
                            <button onclick="resetSearch()" type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="px-4 d-flex justify-content-start align-items-center">
                            @if(!request()->routeIs('purchase-order.*'))
                                <a type="button" style="min-width: 100px; max-width: 100px;" class="btn btn-sm bg-primary text-white px-0 mb-0 text-xxs me-2" data-bs-toggle="modal" data-bs-target="#addItem"><i class="fa fa-plus text-xs"></i> Item</a>
                            @endif
                            <div class="search-container w-50 mx-0 me-2">
                                <input type="search" id="search_name_filter" class="search-input form-control form-control-sm" placeholder="Scan or Search Inventory" aria-label="Search">
                                <button class="search-btn" aria-label="Search">
                                    <i class="fas fa-search text-secondary"></i>
                                </button>
                                <div class="slash"></div>
                            </div>
                            <button class="btn btn-sm btn-primary m-0 me-2" aria-label="Search" onclick="search()">
                                 Search
                            </button>

                            <span class="ms-2 text-sm cursor-pointer" data-toggle="collapse" data-target="#collapseAdvancedFilter" aria-controls="collapseAdvancedFilter">
                                <i class="fas fa-chevron-circle-right cursor-pointer advance-filter-action"></i>
                                Advanced
                            </span>
                        </div>
                        <div class="px-2 py-0">
                            <div id="collapseAdvancedFilter" class="collapse c-border-dashed" aria-labelledby="collapseAdvancedFilter">
                                <div class="p-1">
                                    <x-advance-search-inventory></x-advance-search-inventory>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                @php
                                    $inventories = \App\Http\Services\Database\InventoryService::build()->getInventories();
                                @endphp
                                <div class="table-responsive p-0">
                                    <table id="search-inventory-table" class="table align-items-center justify-content-center mb-0">
                                        <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                <input class="cursor-pointer" type="checkbox" id="select-all">
                                            </th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start ps-2">Status</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Qty</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder ps-2">Price</th>
                                        </tr>
                                        </thead>
                                        <tbody id="search-inventory-table-body">
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td colspan="7">
                                                <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-1" id="footer-select-all" disabled>
                                                    <span class="text-xxs ms-1">Add Selected</span>
                                                </button>
                                            </td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('[data-toggle="collapse"]').on('click', function() {
            var $icon = $('.advance-filter-action');
            if ($icon.hasClass('fa-chevron-circle-right')) {
                $icon.removeClass('fa-chevron-circle-right').addClass('fa-chevron-circle-up');
            } else {
                $icon.removeClass('fa-chevron-circle-up').addClass('fa-chevron-circle-right');
            }
        });
    });

    let table2 = $('#search-inventory-table').DataTable({
        "order": [],
        searching: false,
        "lengthChange": false,
    });

    $('#search-inventory-table tbody').on('change', '.row-checkbox', function() {
        // Check if any checkbox is checked
        var anyChecked = $('#search-inventory-table tbody .row-checkbox:checked').length > 0;

        // Enable or disable the "Select All" button based on whether any checkbox is checked
        $('#footer-select-all').prop('disabled', !anyChecked);
        $('#select-all').prop('disabled', !anyChecked);
    });

    // "Select All" button click event
    $('#footer-select-all').on('click', function() {
        var checkboxes = $('#search-inventory-table tbody .row-checkbox');
        // Check each checkbox and call addMatrixAttribute for each row
        checkboxes.each(function() {
            if($(this).is(':checked')){
                $(this).closest("tr").find("td:eq(1)").click();
                $(this).prop('checked', false); // Check the checkbox
            }
        });
    });

    // Optional: Header "Select All" checkbox functionality
    $('#select-all').on('click', function() {
        var checked = this.checked;
        $('#search-inventory-table tbody .row-checkbox').prop('checked', checked);
        $('#footer-select-all').prop('disabled', !checked); // Enable or disable based on header checkbox
    });

    $('.row-checkbox').change(function() {
        var total = $('.row-checkbox').length;
        var checked = $('.row-checkbox:checked').length;

        // If all checkboxes are checked
        if (total === checked) {
            $('#select-all').prop('checked', true);
            $('#select-all').prop('indeterminate', false); // Optional: for visual indication
        } else if (checked === 0) {
            // $('#select-all').prop('checked', false);
            // $('#select-all').prop('indeterminate', false); // Optional: for visual indication
        } else {
            // $('#select-all').prop('indeterminate', true); // Optional: for visual indication
        }
    });

    function selectInventoryRow(id){

        getSelectedInventoryData(id, function(data) {
            let inventory = data.inventory
            let inventory_item = data.inventory_item
            let branch_inventory = data.branch_inventory;
            let taxes = null;

            var row_data = {
                id: inventory_item.id,
                discounts_allowed: inventory.discounts_allowed,
                taxable: inventory.taxable,
                tax_class: inventory.tax_class,
                tax: taxes,
                uid: inventory_item.uid,
                name: inventory.name,
                category: inventory.category,
                status: branch_inventory.status,
                qty: branch_inventory.in_stock_quantity,
                price: branch_inventory.price,
                sale_price: branch_inventory.inclusive_price,
                serialized: inventory.serialized,
                serial_numbers: data.serial_numbers,
            };

            @if(request()->routeIs('purchase-order.*'))
            appendPurchaseOrderItem(row_data);
            @elseif(request()->routeIs('transfer.*'))
            appendTranfserItem(row_data);
            @else
            appendData(row_data);
            calculateTotal();
            checkNeedToOrderItem();
            resolveInventoryDependent();
            @endif
            $("#searchInventoryModal .close").click();
        });

    }

    function resolveInventoryDependent(){
        $('#payment_type_select option[value="charge"]:disabled').prop('disabled', false);
        $('.inventory-dependent').removeClass('text-dark disabled').addClass('text-white');
    }

    function getSelectedInventoryData(id, callback){
        $.ajax({
            type: 'GET',
            url: '{{ route('inventory.index') }}/'+id,
            contentType: false,
            processData: false,
            data: {
                'item_id' : id,
            },
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            success: function (response) {
                if (typeof callback === 'function') {
                    callback(response);
                }
            },
            error: function(error) {
                // Handle error
                console.log(error);
            }
        });
    }

    function resetForm() {
        document.getElementsByName('advanced-filter-form')[0].reset();
        search();
    }

    function search(url = '{{ route('inventory.search') }}'){
        var form = document.forms.namedItem("advanced-filter-form");
        var formData = new FormData(form);
        formData.append('name', $('#search_name_filter').val());
        $.ajax({
            type: 'POST',
            url: url,
            contentType: false,
            processData: false,
            data: formData,
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            beforeSend: function(){
                // setTimeout( $('#loaderModal').modal('show'), 2000);
            },
            success: function (response) {
                $("#search-inventory-table-body").empty();
                response.data.forEach(function(inventory) {
                    inventory.inventory_item.forEach(function (inventory_item) {
                        let current_branch = @json(app('branch'));
                        let branch_inventory = inventory_item.branch_inventory.find(element => element.business_branch_id === current_branch.id);
                        $("#search-inventory-table-body").append(`
                        <tr style="cursor: pointer" class="inventory-table-row">
                            <td class="text-start">
                                <input type="checkbox" class="row-checkbox cursor-pointer" name="selected_items[]">
                            </td>
                            <td onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="text-sm font-weight-bold mb-0">${ inventory_item.uid }</span>
                            </td>
                            <td onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="text-sm font-weight-bold mb-0">${ inventory.name }</span>
                            </td>
                            <td onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="text-xs font-weight-bold mb-0">${ inventory.category }</span>
                            </td>
                            <td class="text-${text_color(branch_inventory.status)} text-xs font-weight-bolder" onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="badge badge-sm bg-gradient-${text_color(branch_inventory.status)}">${ucfirst(branch_inventory.status)}</span>
                            </td>
                            <td class="text-start" onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="text-xs font-weight-bold">${ branch_inventory.in_stock_quantity }</span>
                            </td>
                            <td class="text-start" onclick="selectInventoryRow('${inventory_item.id}')">
                                <span class="text-xs font-weight-bold">${ formatCurrency(branch_inventory.inclusive_price) }</span>
                            </td>
                        </tr>
                    `);
                    });
                });
                paginate(response);
            },

            error: function (xhr) {
                showError();
                if (xhr.status === 422) {
                    let keys = Object.keys(xhr.responseJSON['errors']);
                    if (jQuery.inArray("category_id", keys) !== -1) {
                        $('#category-error').removeClass('d-none');
                        window.scrollTo(0, 0);
                    } else {
                        $('#category-error').addClass('d-none');
                    }
                    if (jQuery.inArray("customer_id", keys) !== -1) {
                        $('#customer-error').removeClass('d-none');
                        window.scrollTo(0, 0);
                    } else {
                        $('#customer-error').addClass('d-none');
                    }
                }
            }
        });
    }

    function calculateTaxes(taxclass, price){
        var taxes = {};
        let branchTaxes  = @json(app('taxes'));
        branchTaxes.forEach(branchTax => {
            let rate;
            let placeholder;
            if (taxclass) {
                const taxClass = branchTax.tax_class.find(element => element.name === taxclass.name);
                if (taxClass) {
                    // console.log(taxClass.pivot.rate, branchTax.name);
                    rate = parseFloat(taxClass.pivot.rate).toFixed(2);
                    placeholder = `${branchTax.name}@${rate}%`;
                }
            } else {
                rate = parseFloat(branchTax.amount).toFixed(2);
                placeholder = `${branchTax.name}@${rate}%`;
            }

            if (rate !== undefined) { // Ensure rate is defined before calculating
                const calculatedTax = parseFloat((price * (rate / 100)).toFixed(2));
                taxes[placeholder] = calculatedTax;
            }
        });
        return taxes
    }

    function paginate(response){
        // Update table info
        $('#search-inventory-table_info').text(`Showing ${response.from} to ${response.to || 0} of ${response.total} entries`);

        // Function to update pagination button states
        function updatePaginationButton(selector, isEnabled, pageUrl) {
            $(selector)
                .toggleClass('disabled', !isEnabled)
                .toggleClass('current', isEnabled)
                .off('click') // Remove previous click event handlers
                .on('click', function (event) {
                    if (isEnabled && pageUrl) {
                        search(pageUrl);
                    }
                });
        }

        // Update previous and next buttons
        updatePaginationButton('#search-inventory-table_previous', response.prev_page_url !== null, response.prev_page_url);
        updatePaginationButton('#search-inventory-table_next', response.next_page_url !== null, response.next_page_url);

        // Update current page display
        $('#search-inventory-table_paginate span').empty().append(`
        <a class="paginate_button current point-event-none">${response.current_page || 1}</a>`);
    }

    function resetSearch(){
        $('#search_name_filter').val('');
        let form = document.forms.namedItem("advanced-filter-form");
        form.reset();
        $('.advance-filter-action').removeClass('fa-chevron-circle-right').addClass('fa-chevron-circle-up');
        $('#collapseAdvancedFilter').collapse('hide');
    }
</script>
