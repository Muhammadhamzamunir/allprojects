@php use Illuminate\Support\Carbon; @endphp
@php use Carbon\CarbonInterface; @endphp
@extends('b2b.main')
@section('page-action', 'Customer Portal')
@section('page-title', 'Tracker')
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="px-4 pt-2 d-flex justify-content-start align-items-center">
                        <div class="search-container w-50 mx-0 me-2">
                            <input type="search" id="search_name_filter" class="search-input form-control form-control-sm" placeholder="Scan or Search by TicketID, Customer, Item/Service Details" aria-label="Search" autocomplete="false">
                            <button class="search-btn" aria-label="Search">
                                <i class="fas fa-barcode text-secondary"></i>
                            </button>
                            <div class="slash"></div>
                        </div>
                        <button class="btn btn-sm btn-primary m-0 me-2" aria-label="Search" onclick="search(event, '{{ route('b2b.tickets.search') }}')">
                            Search
                        </button>
                    </div>
                    <div class="px-4 py-0">
                        <div class="c-border-dashed">
                            <div class="p-1">
                                <form name="advanced-filter-form">
                                    <div class="w-100 d-flex align-items-center flex-wrap filter-panel position-relative">
                                        <!-- Dropdowns and Buttons -->
                                        <div class="px-2 text-start w-20">
                                            <label for="datetimes">Date Created</label>
                                            <input class="form-control form-control-sm cursor-pointer" type="text" name="datetimes" />
                                        </div>
                                        {{--                                        <div class="px-2 text-start">--}}
                                        {{--                                            <label for="category">Status</label>--}}
                                        {{--                                            <select class="form-control form-control-sm border-right-corner" name="type">--}}
                                        {{--                                                <option selected value="">All</option>--}}
                                        {{--                                                <option value="open">Open</option>--}}
                                        {{--                                                <option value="closed">Closed</option>--}}
                                        {{--                                            </select>--}}
                                        {{--                                        </div>--}}
                                        <div class="px-2 text-start">
                                            <label for="status">Type</label>
                                            <select class="form-control form-control-sm border-right-corner" name="phase">
                                                <option selected value="">All Types</option>
                                                <option value="{{ \App\Enums\TicketPhaseStatusEnum::WORK_REQUEST->value }}">Request</option>
                                                <option value="{{ \App\Enums\TicketPhaseStatusEnum::CHECKIN->value }}">Checkin</option>
                                                <option value="{{ \App\Enums\TicketPhaseStatusEnum::CUSTOMER_QUOTE->value }}">Quote</option>
                                                <option value="{{ \App\Enums\TicketPhaseStatusEnum::WORK_ORDER->value }}">WorkOrder</option>
                                                <option value="{{ \App\Enums\TicketPhaseStatusEnum::INVOICE->value }}">Invoice</option>
                                            </select>
                                        </div>
                                        {{--                                        <div class="px-2 text-start">--}}
                                        {{--                                            <label for="status">Employee</label>--}}
                                        {{--                                            <select class="form-control form-control-sm border-right-corner" name="employee">--}}
                                        {{--                                                <option selected value="">All Employees</option>--}}
                                        {{--                                                @foreach($users as $user)--}}
                                        {{--                                                    <option value="{{$user->id}}">{{ ucfirst($user->full_name) }}</option>--}}
                                        {{--                                                @endforeach--}}
                                        {{--                                            </select>--}}
                                        {{--                                        </div>--}}
                                        {{--                                        <div class="px-2 text-start">--}}
                                        {{--                                            <label for="category">Priority</label>--}}
                                        {{--                                            <select class="form-control form-control-sm border-right-corner" name="priority">--}}
                                        {{--                                                <option value="" selected>All</option>--}}
                                        {{--                                                <option value="low">Low</option>--}}
                                        {{--                                                <option value="medium">Medium</option>--}}
                                        {{--                                                <option value="high">High</option>--}}
                                        {{--                                            </select>--}}
                                        {{--                                        </div>--}}
                                        <div class="position-absolute top-0 right-0">
                                            <button type="button" onclick="resetForm()" class="close" aria-label="Close">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0" id="tickets-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item/Service Details</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Type</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">In Service</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Billing</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Delivery</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $('input[name="datetimes"]').daterangepicker({
                timePicker: true,
                timePickerSeconds: true,
                autoUpdateInput: true,
                startDate: moment().startOf('day'),
                endDate: moment().endOf('day'),
                locale: {
                    format: 'ddd MMM DD, YYYY',
                    cancelLabel: 'Clear'
                },ranges: {
                    'All': [ moment('{{ app('branch')->created_at->toDateTimeString() }}', 'YYYY-MM-DD hh:mm A'), moment()],
                    'Today': [moment().startOf('day'), moment().endOf('day')],
                    'Yesterday': [moment().subtract(1, 'days').startOf('day'), moment().subtract(1, 'days').endOf('day')],
                    'Last 7 Days': [moment().subtract(6, 'days').startOf('day'), moment().endOf('day')],
                    'Last 30 Days': [moment().subtract(29, 'days').startOf('day'), moment().endOf('day')],
                    'This Month': [moment().startOf('month').startOf('day'), moment().endOf('month').endOf('day')],
                    'Last Month': [moment().subtract(1, 'month').startOf('day').startOf('month'), moment().subtract(1, 'month').endOf('month').endOf('day')]
                }
            });
            search(event, '{{ route('b2b.tickets.search') }}')
        });

        let table = $('#tickets-table').DataTable({
            "order": [],
            searching: false,
            "lengthChange": false,
            "createdRow": function (row, data, dataIndex) {
                $(row).addClass('cursor-pointer').attr('onclick', `showDetails('${data[9]}')`);
            },
            "columnDefs": [
                { "targets": 0, "className": "" },
                { "targets": 1, "className": "text-start text-sm" },
                { "targets": 2, "className": "text-start text-sm" },
                { "targets": 3, "className": "text-start text-sm" },
                { "targets": 4, "className": "text-start text-sm" },
                { "targets": 5, "className": "text-start text-xs font-weight-bold" },
                { "targets": 6, "className": "text-start text-xs font-weight-bold" },
                { "targets": 7, "className": "text-start text-xs font-weight-bold" },
                { "targets": 8, "className": "text-start text-xs font-weight-bold" }
            ]
        });


        function resetForm() {
            document.getElementsByName('advanced-filter-form')[0].reset();
            var $dateInput = $('input[name="datetimes"]');
            if ($dateInput.data('daterangepicker')) {
                $dateInput.data('daterangepicker').setStartDate(moment().subtract(1, 'days').startOf('day'));
                $dateInput.data('daterangepicker').setEndDate(moment().endOf('day'));
            } else {
                console.log('Daterangepicker not initialized on the expected input.');
            }
            search(event, '{{ route('b2b.tickets.search') }}');
        }

        function search(e, url){
            e.preventDefault();
            let start = $('input[name="datetimes"]').data('daterangepicker').startDate;
            let end = $('input[name="datetimes"]').data('daterangepicker').endDate;
            let formattedStart = start.format('YYYY-MM-DD hh:mm A');
            let formattedEnd = end.format('YYYY-MM-DD hh:mm A');

            var form = document.forms.namedItem("advanced-filter-form");
            var formData = new FormData(form);
            formData.append('keywords', $('#search_name_filter').val());
            formData.append('start', formattedStart);
            formData.append('end', formattedEnd);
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
                    response.data.forEach(function(ticket) {
                        let customer = ticket.end_user;
                        let fault_item = ticket.fault_item;
                        let checkin = ticket.checkin;
                        let checkout = ticket.checkout;
                        let payment = ticket.payment;
                        let waiting_for_parts = true;
                        let fault_item_text = fault_item ? `<div class="d-grid">
                                <div>
                                    <span class="text-xs font-weight-bold text-dark">${ fault_item.description } </span>
                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> ${ ucwords(ticket.order_type) }</span>
                                </div>
                                <span class="text-xs text-break">${ fault_item.detailed_problem }</span>
                            </div>` : `N/A`;
                        let rowData = [
                            `<span class="text-xs font-weight-bold">${ticket.uid}</span><br>` +
                            `<small class="text-xs text-${ text_color(ticket.status) }"><i>${ucfirst(ticket.status)}</i></small>`,
                            `<p class="text-xs font-weight-bold mb-0" style="text-align: left"><span
                                    class="font-weight-bold text-dark">${ customer.full_name } <span
                                        class="text-${ customer.type=='individual' ? 'info' : 'danger' }"><small><i>${ customer.business_name ||  '' }</i></small></span></span>
                                <br> <span
                                    class="font-weight-normal">${customer.email}</span>
                                <br>
                                <span
                                    class="font-weight-normal">${customer.phone}</span>
                            </p>`, // Assuming no customer object, would need real data
                            fault_item_text, // Assuming no fault item, would need real data
                            `<span class="badge badge-sm bg-gradient-secondary">${ticket.sub_status.replace(/_/g, ' ')}</span>`,
                            `<p class="m-0 text-sm"><span class="badge badge-sm bg-gradient-${text_color(ticket.phase_status)}">${ticket.phase_status}</span> </p>`,
                            checkin ? `<span class="text-xxs font-weight-bolder">${ checkin.in_service}</span>` : `----`, // Check-in date difference placeholder
                            payment ?
                                `<div class="d-flex flex-column">
                                <small class="text-xxs font-weight-bold">Total: ${ formatCurrency(ticket.total) }</small>
                                <small class="text-xxs font-weight-bold">Balance: ${ formatCurrency(ticket.balance) }</small>
                            </div>` :
                                ticket.sub_status == 'work_order' ?
                                    `<div class="d-flex flex-column">
                                        <small class="text-xxs font-weight-bold">Total: ${ formatCurrency(ticket.total) }</small>
                                        <small class="text-xxs font-weight-bold">Balance: ${ formatCurrency(ticket.balance) }</small>
                                    </div>` :
                                    `----`
                            , // Payment info placeholder
                            checkout ? `<span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> ${ ticket.delivery_status }</span>` : `----`, // Delivery status placeholder
                            `<span class="text-xxs font-weight-bold">${ticket.updated_at}</span>`,
                            ticket.phase_url
                        ];

                        // Add new row to the DataTable
                        table.row.add(rowData);
                    });

                    // Redraw the DataTable to show the new data
                    table.draw();

                    paginate(response);
                    $("#submit-btn").html("Update");
                },

                error: function (xhr) {
                    showError();
                }
            });
        }

        function paginate(response){
            // Update table info
            const startEntry = response.to != null ? response.to - (response.to - 1) : 0;
            const totalEntries = response.total || 0;
            $('#tickets-table_info').text(`Showing ${response.from} to ${response.to || 0} of ${response.total} entries`);

            // Function to update pagination button states
            function updatePaginationButton(selector, isEnabled, pageUrl) {
                $(selector)
                    .toggleClass('disabled', !isEnabled)
                    .toggleClass('current', isEnabled)
                    .off('click') // Remove previous click event handlers
                    .on('click', function (event) {
                        console.log(pageUrl);
                        if (isEnabled && pageUrl) {
                            search(event, pageUrl);
                        }
                    });
            }

            // Update previous and next buttons
            updatePaginationButton('#tickets-table_previous', response.prev_page_url !== null, response.prev_page_url);
            updatePaginationButton('#tickets-table_next', response.next_page_url !== null, response.next_page_url);

            $('#tickets-table_paginate span').empty().append(`
                    <a class="paginate_button current point-event-none">${response.current_page || 1}</a>`);
        }

        function showDetails(id){
            window.location = id+'?redirect=tickets';
        }
    </script>
@endsection
