@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="row justify-content-between px-2">
                        <div class="col-sm-6 col-lg-2 col-xl-2 d-flex align-items-center">
                            <i class="fas fa-boxes me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Inventory</h4>
                        </div>
                        <div class="col-sm-6 col-lg-4 col-xl-4 d-flex align-items-center justify-content-end">
                            <a class="btn btn-sm btn-primary " href="{{ route('inventory.create') }}"><i class="fa fa-plus text-xs"></i> Add Inventory</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="px-4 pt-2 d-flex justify-content-start align-items-center">
                        <div class="search-container w-50 mx-0 me-2">
                            <input type="search" id="search_name_filter" class="search-input form-control form-control-sm" placeholder="Scan or Search Inventory" aria-label="Search">
                            <button class="search-btn" aria-label="Search">
                                <i class="fas fa-barcode text-secondary"></i>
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
                    <div class="px-4 py-0">
                        <div id="collapseAdvancedFilter" class="collapse c-border-dashed" aria-labelledby="collapseAdvancedFilter" >
                            <div class="p-1">
                                <x-advance-search-inventory></x-advance-search-inventory>
                            </div>
                        </div>
                    </div>
                        <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0 p-0" id="inventory-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Category</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Type</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Brand</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">In Stock</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">In Order</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Price</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Vendor</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php
            $categories = \App\Http\Services\Database\InventoryCategoryService::query()->get();
        @endphp
    <script>
        let table = $('#inventory-table').DataTable({
            "order": [],
            searching: false,
            "lengthChange": false,
            "createdRow": function (row, data, dataIndex) {
                $(row).addClass('cursor-pointer').attr('onclick', `showInventory('${data[9]}')`);
            },
            "columnDefs": [
                { "targets": 0, "className": "text-start text-xs font-weight-bolder" },
                { "targets": 1, "className": "text-start text-xs font-weight-bold" },
                { "targets": 2, "className": "text-start text-xs font-weight-bold" },
                { "targets": 3, "className": "text-start text-xs font-weight-bold" },
                { "targets": 4, "className": "text-start text-xs font-weight-bolder" },
                { "targets": 5, "className": "text-start text-xs font-weight-bold" },
                { "targets": 6, "className": "text-start text-xs font-weight-bold" },
                { "targets": 7, "className": "text-start text-xs font-weight-bold" },
                { "targets": 8, "className": "text-start text-xs font-weight-bold" }
            ]
        });

        $(document).ready(function(){
            $('[data-toggle="collapse"]').on('click', function() {
                var $icon = $('.advance-filter-action');
                if ($icon.hasClass('fa-chevron-circle-right')) {
                    $icon.removeClass('fa-chevron-circle-right').addClass('fa-chevron-circle-up');
                } else {
                    $icon.removeClass('fa-chevron-circle-up').addClass('fa-chevron-circle-right');
                }
            });
            search();
        });

        $('#importInventoryAction').on('click', function (){
            $('#importInventoryModal').modal('show');
        });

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
                    // Clear previous data from the DataTable
                    table.clear();

                    // Iterate over each item in the data array
                    response.data.forEach(function(inventory) {
                        inventory.inventory_item.forEach(function (inventory_item) {
                            let branch_inventory = inventory_item.branch_inventory[0];
                            let rowData = [
                                `<span>${ucfirst(inventory.name)}</span>`,
                                `<span>${ucfirst(inventory.category)}</span>`,
                                `<span>${ucfirst(inventory.type)}</span>`,
                                `<span>${ucfirst(inventory.brand?.name) || 'None'}</span>`,
                                `<span class="badge badge-sm bg-gradient-${text_color(branch_inventory.status)}">${ucfirst(branch_inventory.status)}</span>`,
                                `${branch_inventory.in_stock_quantity}`,
                                `${branch_inventory.in_order_quantity}`,
                                `${formatCurrency(branch_inventory.inclusive_price)}`,
                                `${inventory.vendor?.name || 'None'}`,
                                inventory.id
                            ];
                            // Add new row to the DataTable
                            table.row.add(rowData);
                        });
                    });

                    // Redraw the DataTable to show the new data
                    table.draw();

                    paginate(response);
                    $("#submit-btn").html("Update");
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

        function paginate(response){
            // Update table info
            $('#inventory-table_info').text(`Showing ${response.from} to ${response.to || 0} of ${response.total} entries`);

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
            updatePaginationButton('#inventory-table_previous', response.prev_page_url !== null, response.prev_page_url);
            updatePaginationButton('#inventory-table_next', response.next_page_url !== null, response.next_page_url);

            // Update current page display
            $('#inventory-table_paginate span').empty().append(`
                    <a class="paginate_button current point-event-none">${response.current_page || 1}</a>`);
        }

        function showInventory(id){
            window.location = '{{ route('inventory.index') }}'+'/'+id+'/edit?';
        }
    </script>
@endsection

