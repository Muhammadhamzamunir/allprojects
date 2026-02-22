<div class="modal fade" id="searchSaleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" style="max-width: 80%" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-end">
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="px-4 d-flex justify-content-start align-items-center">
                            <div class="search-container w-50 mx-0 me-2">
                                <input type="search" id="search_sale_filter_input" class="search-input form-control form-control-sm" placeholder="Search Customer, Invoice or Ticket" aria-label="Search">
                                <button class="search-btn" aria-label="Search">
                                    <i class="fas fa-search text-secondary"></i>
                                </button>
                                <div class="slash"></div>
                            </div>
                            <button class="btn btn-sm btn-primary m-0 me-2" aria-label="Search" onclick="search_invoice(event, '{{ route('invoice.search') }}')">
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
                                <div class="table-responsive p-0">
                                    <table id="search-sale-table" class="table align-items-center justify-content-center mb-0">
                                        <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                <input class="cursor-pointer" type="checkbox" id="select-all">
                                            </th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Invoice #</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Receipt Type</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Status</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Billing</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Register</th>
                                        </tr>
                                        </thead>
                                        <tbody id="search-sale-table-body">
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
        search_invoice(event,  '{{ route('invoice.search') }}');
    });

    let table4 = $('#search-sale-table').DataTable({
        "order": [],
        searching: false,
        "lengthChange": false,
    });

    $('#search-sale-table tbody').on('change', '.row-checkbox', function() {
        // Check if any checkbox is checked
        var anyChecked = $('#search-sale-table tbody .row-checkbox:checked').length > 0;

        // Enable or disable the "Select All" button based on whether any checkbox is checked
        $('#footer-select-all').prop('disabled', !anyChecked);
        $('#select-all').prop('disabled', !anyChecked);
    });

    // "Select All" button click event
    $('#footer-select-all').on('click', function() {
        var checkboxes = $('#search-sale-table tbody .row-checkbox');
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
        $('#search-sale-table tbody .row-checkbox').prop('checked', checked);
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

    function selectSaleRow(el){
        let tax, subtotal = 0.0, discount_name, discount_type, discount_amount, tax_name, tax_type, tax_amount, calculated_subtotal;
        let currentRow = $(el).closest("tr");
        let sale_price = removeCurrencySymbol(currentRow.find("td:eq(6)").text());
        var row_data = {
            id: currentRow.find("input[name='item_id']").val(),
            uid: currentRow.find("td:eq(1)").text().trim(),
            name: currentRow.find("td:eq(2)").text().trim(),
            category: currentRow.find("td:eq(3)").text().trim(),
            status: currentRow.find("td:eq(4)").text().trim(),
            qty: currentRow.find("td:eq(5)").text().trim(),
            sale_price: sale_price,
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
    }

    function resolveInventoryDependent(){
        $('#payment_type_select option[value="charge"]:disabled').prop('disabled', false);
        $('.inventory-dependent').removeClass('text-dark disabled').addClass('text-white');
    }

    function search_invoice(e, url){
        e.preventDefault();
        var formData = new FormData();
        formData.append('keyword', $('#search_sale_filter_input').val());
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
                $("#search-sale-table-body").empty();
                response.data.forEach(function(invoice) {
                    var invoice_type = invoice.type;
                    var customer = null;
                    var payment = null;
                    if(invoice_type === 'sale'){
                         customer = invoice.sale.customer;
                         payment = invoice.sale.payment;
                    }else{
                        var ticket = invoice.ticket[0];
                         customer = ticket.customer[0];
                         payment = ticket.payment[0];
                    }

                    let customer_content = ``;
                    if(customer){
                        customer_content =  `<p class="text-sm font-weight-bold mb-0 text-xs" style="text-align: left"><span class="font-weight-bold text-dark">${ customer.full_name  } <span class="text-danger"><small><i>${ ucfirst(customer.business_name) } </i></small></span></span>
                                <br> <span class="font-weight-normal">${ customer.email }</span>
                                <br>
                                <span class="font-weight-normal">${ customer.phone }</span>
                            </p>`;
                    }else{
                        customer_content = `----`;
                    }
                    $("#search-sale-table-body").append(`
                    <tr style="cursor: pointer" class="inventory-table-row">
                        <td class="text-start">
                            <input type="checkbox" class="row-checkbox cursor-pointer" name="selected_items[]">
                        </td>
                        <td class="text-start">
                            <div class="d-flex flex-column">
                                <span class="text-xs font-weight-bold">${ invoice.uid }</span>
                            </div>
                        </td>
                         <td class="text-start">
                            ${customer_content}
                        </td>
                          <td class="text-start">
                            <div class="d-flex flex-column">
                            <span class="text-xs font-weight-bold">${ ucfirst(invoice.type) }</span>
                            </div>
                        </td>
                        <td class="text-center text-sm">
                            <span class="badge badge-sm bg-gradient-${text_color(invoice.status)}">${invoice.status}</span>
                        </td>
                        <td class="text-start text-sm">
                            <div class="d-flex flex-column">
                                <small class="text-xxs font-weight-bold">Total: ${ formatCurrency(invoice.invoice_amount) }</small>
                                <small class="text-xxs font-weight-bold">Balance: ${ formatCurrency(invoice.balance_amount) }</small>
                            </div>
                        </td>
                        <td class="text-start" onclick="selectSaleRow(this)">
                            <span class="text-xs font-weight-bold">----</span>
                        </td>
                    </tr>
                    `);
                });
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
        const startEntry = response.to ? response.to - 9 : 0;
        const totalEntries = response.total || 0;
        $('#search-sale-table_info').text(`Showing ${startEntry} to ${response.to || 0} of ${totalEntries} entries`);

        // Function to update pagination button states
        function updatePaginationButton(selector, isEnabled, pageUrl) {
            $(selector)
                .toggleClass('disabled', !isEnabled)
                .toggleClass('current', isEnabled)
                .off('click') // Remove previous click event handlers
                .on('click', function (event) {
                    if (isEnabled && pageUrl) {
                        search_invoice(event, pageUrl);
                    }
                });
        }

        // Update previous and next buttons
        updatePaginationButton('#search-sale-table_previous', response.prev_page_url !== null, response.prev_page_url);
        updatePaginationButton('#search-sale-table_next', response.next_page_url !== null, response.next_page_url);

        // Update current page display
        $('#search-sale-table_paginate span').empty().append(`
        <a class="paginate_button current point-event-none">${response.current_page || 1}</a>`);
    }
</script>
