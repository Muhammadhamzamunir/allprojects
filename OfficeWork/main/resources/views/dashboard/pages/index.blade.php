@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm" aria-current="page"  onclick="javascript:window.location='{{ route('dashbaord') }}';"><i class="fas fa-tachometer-alt me-1"></i><b>Dashboard</b></li>
@endsection
@section('page-content')
    <div class="container-fluid py-2">
        <div class="row d-flex justify-content-between align-items-center">
            <div class="col-lg-4 col-sm-6 col-md-4 col-xs-10">
                <h6 class="font-weight-bolder mb-0">Welcome, {{ app('user')->full_name }}!</h6>
                <p class="text-sm">Here's what's happening with your store.</p>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <div class="d-flex flex-column w-60">
                        <label for="firstNameInput" class="col-form-label-sm py-0">Date</label>
                        <input class="form-control form-control-sm cursor-pointer" type="text" name="datetimes" autocomplete="off"/>
                    </div>
                    @php
                        $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
                    @endphp
                    <div class="d-flex flex-column ps-3">
                        <label for="firstNameInput" class="col-form-label-sm py-0">Location</label>
                        <select multiple="multiple" class="form-control form-control-sm" name="branch" id="branch" autocomplete="off">
                            @foreach($business_branches as $branch)
                                <option value="{{ $branch->id }}" {{ $branch->id == app('branch')?->id ? 'selected' : '' }}>{{$branch->branch_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-md-6 col-xs-10 ps-4 mb-2">

            </div>
        </div>
        <!-- Total Stats -->
        <div class="row">
            <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-9">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Revenue</p>
                                    <h5 class="font-weight-bolder mb-0" id="total_revenue">
                                        $0.0 <span class="text-success text-sm font-weight-bolder">+0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-3 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mt-1 d-flex align-items-center">
                                    <span class="text-xs"><i class="fas fa-circle text-primary"></i> Tickets <b id="tickets_revenue">$0</b></span>
                                    <span class="text-xs ms-2"><i class="fas fa-circle"></i> Sales <b id="sales_revenue">$0</b></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Customers</p>
                                    <h5 class="font-weight-bolder mb-0" id="total_customers">
                                        0
                                        <span class="text-danger text-sm font-weight-bolder">+0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mt-1 d-flex align-items-center">
                                    <span class="text-xs"><i class="fas fa-circle text-primary"></i> Leads <b id="lead_customers">0</b></span>
                                    <span class="text-xs ms-2"><i class="fas fa-circle"></i> Converted <b id="new_customers">0</b></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Invoices</p>
                                    <h5 class="font-weight-bolder mb-0" id="invoices_total">
                                        $0.0
                                        <span class="text-success text-sm font-weight-bolder">+0%</span>
                                    </h5>

                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mt-1 d-flex align-items-center">
                                    <span class="text-xs"><i class="fas fa-circle text-primary"></i> Draft <b id="invoices_draft">0</b></span>
                                    <span class="text-xs ms-2"><i class="fas fa-circle"></i> Awaiting <b id="invoices_awaiting_payment">0</b></span>
                                    <span class="text-xs ms-2"><i class="fas fa-circle"></i> OverDue <b id="invoices_overdue">0</b></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        {{-- Tickets Tracker --}}
        <div class="row">
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Tickets</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Open</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="tickets_open">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center  w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Closed</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="tickets_closed">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center  w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Cancelled</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="tickets_cancelled">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Requests</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Unscheduled</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_request_unscheduled">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Scheduled</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_request_scheduled">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Overdue</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_request_overdue">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Checkins</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Pending</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="checkin_pending">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Completed</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="checkin_completed">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Require Diagnostics</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="checkin_requires_diagnostics">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Diag. in Progress</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="checkin_diagnostics_in_progress">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Quotes</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Draft</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="customer_quote_draft">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Awaiting Approval</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="customer_quote_awaiting_approval">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Approved</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="customer_quote_approved">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Rejected</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="customer_quote_rejected">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Work Orders</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Waiting for Parts</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_order_waiting_for_parts">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Ready</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_order_ready">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">In Progress</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_order_in_progress">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Completed</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="work_order_completed">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-4 mb-xl-0 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="numbers">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="font-weight-bolder mb-0 opacity-7">Invoices</h6>
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="ni ni-money-coins text-xs opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Draft</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="invoice_draft">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Awaiting Payment</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="invoice_awaiting_payment">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Paid</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="invoice_paid">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Overdue</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="invoice_overdue">0</span>
                                        </h6>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-90">
                                        <p class="text-xs mb-0 text-capitalize font-weight-bold text-dark">Bad Debt</p>
                                        <h6 class="font-weight-bolder mb-0">
                                            <span id="invoice_bad_debt">0</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <!-- Line Chart-->
        <div class="row">
            <div class="col-xl-8 col-sm-12 mb-md-4">
                <div class="card z-index-2">
                    <div class="card-header pb-0 d-flex justify-content-between">
                        <h6>Revenue</h6><span class="text-sm">
                            <i class="fa fa-arrow-up text-success"></i>
                            <span class="font-weight-bold">4% more</span> in 2023
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="tickets-line-chart" class="chart-canvas" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-12">
                <div class="card">
                    <div class="card-header pb-0"> <h6 class="font-weight-bold">Checkins</h6></div>
                    <div class="card-body p-3">
                        <div>
                            <canvas id="checkin-types-doughnut-chart" class="chart-canvas" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script type="text/javascript">
        var ticketsChart = null;
        var checkinTypesChart = null;
        $(function() {
            $('input[name="datetimes"]').daterangepicker({
                timePicker: true,
                autoUpdateInput: true,
                startDate: moment().subtract(1, 'days').startOf('day'),
                endDate: moment().endOf('day'),
                timeZone: 'utc',
                locale: {
                    format: 'ddd MMM DD, YYYY',
                    cancelLabel: 'Clear'
                },ranges: {
                    'All': [ moment('{{ app('branch')?->created_at->toDateTimeString() }}', 'YYYY-MM-DD hh:mm A'), moment()],
                    'Today': [moment().startOf('day'), moment().endOf('day')],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, function() {
                getStatistics();
            });
        });
        $(document).ready(function () {
            $('#branch').multiselect();
            getStatistics();
        });

        $('#branch').on('change', function (){
            getStatistics();
        });

        function getStatistics(){
            let start = $('input[name="datetimes"]').data('daterangepicker').startDate;
            let end = $('input[name="datetimes"]').data('daterangepicker').endDate;

            let formattedStart = start.format('YYYY-MM-DD hh:mm A');
            let formattedEnd = end.format('YYYY-MM-DD hh:mm A');

            console.log(formattedStart, formattedEnd);
            let branch = $('#branch').val() == undefined ? null : $('#branch').val();

            $.ajax({
                type:  'GET',
                url: '/admin/statistics'+`?start=${formattedStart}&end=${formattedEnd}`+`&branch=${branch}`,
                processData: true,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                beforeSend: function(){
                    ticketsChart != null ?  ticketsChart.destroy() : '';
                    checkinTypesChart != null ?  checkinTypesChart.destroy() : '';
                },
                success: function (xhr) {
                    $('#loaderModal').modal('hide')
                    let revenue = xhr.data.revenue;
                    let tickets = xhr.data.tickets;
                    let customers = xhr.data.customers;
                    let invoices = xhr.data.invoices;
                    console.log(revenue.total);
                    $('#total_revenue').html(` ${formatCurrency(revenue.total)} <span class="text-success text-sm font-weight-bolder">+0%</span> `);
                    $('#tickets_revenue').html(` ${formatCurrency(revenue.ticketRevenue)}`);
                    $('#sales_revenue').html(` ${formatCurrency(revenue.saleRevenue)}`);
                    $('#tickets_total').html(` ${tickets.counts.total} <span class="text-success text-sm font-weight-bolder">+0%</span> `);
                    $('#tickets_open').html(` ${tickets.counts.open}`);
                    $('#tickets_closed').html(` ${tickets.counts.closed}`);
                    $('#tickets_cancelled').html(` ${tickets.counts.cancelled}`);
                    Object.entries(tickets.counts).forEach(([status, value]) => {
                        $(`#ticket_stats_${status.replaceAll(' ', '_')}`).text(value);
                        $(`#tickets_${status.replaceAll(' ', '_')}`).text(value);
                    });
                    Object.entries(invoices).forEach(([status, value]) => {
                        $(`#invoices_${status.replaceAll(' ', '_')}`).text(formatCurrency(value));
                    });
                    Object.entries(tickets.phases).forEach(([phase, data]) => {
                        Object.entries(data).forEach(([status, value]) => {
                            $(`#${phase}_${status.replaceAll(' ', '_')}`).text(value);
                        });
                    });
                    $('#total_customers').html(`${customers.total} <span class="text-success text-sm font-weight-bolder">+0%</span> `);
                    $('#lead_customers').html(` ${customers.type.lead}`);
                    $('#new_customers').html(` ${customers.type.converted}`);
                    // $('#total_balance').html(`${formatCurrency(balance.total)} <span class="text-success text-sm font-weight-bolder">+0%</span> `);


                    $()
                    showCharts(xhr.data);
                },

                error: function (xhr,status,error){
                    showError();
                    // $("#loadProgressSpinner").modal('hide');
                    if(xhr.status == 422){
                        let keys = Object.keys(xhr.responseJSON['errors']);
                    }
                }
            });
        }

        function showCharts(data){
            var checkinChart = document.getElementById("checkin-types-doughnut-chart").getContext('2d');
            var doughnutChartOptions = {
                cutout: 80,
                responsive: true,
                maintainAspectRatio: false,
                tooltipTemplate: "<%= value %>",

                showTooltips: true,

                onAnimationComplete: function() {
                    this.showTooltip(this.datasets[0].points, true);
                },
                tooltipEvents: [],
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            };
            checkinTypesChart  =  new Chart(checkinChart,
                {
                    type: 'doughnut',
                    data:  {
                        labels: Object.keys(data.checkin_types).map(w => w.charAt(0).toUpperCase() + w.slice(1)),
                        datasets: [{
                            label: 'Orders Chart',
                            data: Object.values(data.checkin_types),
                            backgroundColor: [
                                '#cb0c9f',
                                '#67748e',
                                '#82d616',
                                '#17c1e8',
                            ],
                            hoverOffset: 4,
                        }]
                    },
                    options: doughnutChartOptions,
                }
            );
            var ctx2 = document.getElementById("tickets-line-chart").getContext("2d");

            var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);

            gradientStroke1.addColorStop(1, 'rgba(203,12,159,0.2)');
            gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
            gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)'); //purple colors

            var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);

            gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
            gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
            gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

            ticketsChart =  new Chart(ctx2, {
                data: {
                    labels: ["Jan", "Feb", "March", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [
                        {
                        type: "line",
                        label: "Tickets Sale",
                        tension: 0.4,
                        borderWidth: 0,
                        pointRadius: 0,
                        borderColor: "#cb0c9f",
                        borderWidth: 3,
                        backgroundColor: gradientStroke1,
                        fill: true,
                        data: Object.values(data.tickets_revenue_by_month),
                        maxBarThickness: 6

                    },
                        {
                            type: "line",
                            label: "POS Sales",
                            tension: 0.4,
                            borderWidth: 0,
                            pointRadius: 0,
                            borderColor: "#3A416F",
                            borderWidth: 3,
                            backgroundColor: gradientStroke2,
                            fill: true,
                            data: Object.values(data.sales_revenue_by_month),
                            maxBarThickness: 6
                        }

                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom'
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    scales: {
                        y: {
                            grid: {
                                drawBorder: false,
                                display: true,
                                drawOnChartArea: true,
                                drawTicks: false,
                                borderDash: [5, 5]
                            },
                            ticks: {
                                display: true,
                                padding: 10,
                                color: '#b2b9bf',
                                font: {
                                    size: 11,
                                    family: "Open Sans",
                                    style: 'normal',
                                    lineHeight: 2
                                },
                            }
                        },
                        x: {
                            grid: {
                                drawBorder: false,
                                display: false,
                                drawOnChartArea: false,
                                drawTicks: false,
                                borderDash: [5, 5]
                            },
                            ticks: {
                                display: true,
                                color: '#b2b9bf',
                                padding: 20,
                                font: {
                                    size: 11,
                                    family: "Open Sans",
                                    style: 'normal',
                                    lineHeight: 2
                                },
                            }
                        },
                    },
                },
            });

            $('#locations-revenue-bar').empty();

            Object.entries(data.revenue.locations).forEach(function([key, value]) {
                $('#locations-revenue-bar').append(`
                    <div class="progress-wrapper mx-auto mb-3">
                        <div class="progress-info mb-1">
                            <div class="progress-percentage d-flex justify-content-between">
                                <span class="text-xs font-weight-bold">${ key }</span>
                                <span class="text-xs font-weight-bold">$${ value }</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-gradient-info w-60" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                `);
            });
        }

    </script>
@endsection
