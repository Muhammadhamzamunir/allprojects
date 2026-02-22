@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('transaction-register.index') }}';"><b>Registers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>History</b></li>
@endsection
@section('page-content')
    <div class="card min-height-full-body">
        <div class="card-body p-4">
            <p class="text-sm text-capitalize font-weight-bolder">{{ $transaction_register->name }} <i class="fas fa-circle ms-2 text-xs text-{{ $transaction_register->status == "closed" ? 'danger' : 'success'  }}"></i> <span class="text-xs">{{ ucfirst($transaction_register->status) }}</span></p>
            <div class="d-flex flex-column w-lg-20">
                <label for="datetimes" class="col-form-label-sm py-0">Date</label>
                <input class="form-control form-control-sm cursor-pointer" type="text" name="datetimes"/>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table align-items-center justify-content-center mb-0" id="register-history-table">
                            <thead class="bg-gradient-light">
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Time</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">User</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Reason</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Transaction ({{ business_setting('currency') }})</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transaction_register_histories as $transaction_register_history)
{{--                                @dd($transaction_register_history)--}}
                                <tr>
                                    <td>
                                        <span class="text-secondary text-xs font-weight-bold">@displayDate($transaction_register_history->created_at, 'D d M, Y H:i A')</span>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-tie me-sm-1"></i>
                                        <span class="text-secondary text-xs font-weight-bold">{{ $transaction_register_history->current_user()->first()?->full_name  }}</span>
                                    </td>
                                    @php
                                        $action = explode('|', $transaction_register_history->action);
                                    @endphp
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-secondary text-xs font-weight-bold">{{ ucwords($action[0]) }}</span>
                                            @if(count($action) > 1)
                                                <small class="text-xxs">Action: {{ ucfirst($action[1]) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-secondary text-xs font-weight-bold">{{ $transaction_register_history->total_amount }}</span>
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
        $(function() {
            $('input[name="datetimes"]').daterangepicker({
                timePicker: true,
                autoUpdateInput: true,
                startDate: moment('{{ $start }}', 'YYYY-MM-DD hh:mm A'),
                endDate: moment('{{ $end }}', 'YYYY-MM-DD hh:mm A'),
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
                let start = $('input[name="datetimes"]').data('daterangepicker').startDate.subtract(5, 'hours').format('YYYY-MM-DD hh:mm A');
                let end = $('input[name="datetimes"]').data('daterangepicker').endDate.subtract(5, 'hours').format('YYYY-MM-DD hh:mm A');
                window.location = '{{ route('transaction-register.show', ['transaction_register' => $transaction_register, 'action' => 'history']) }}'+`&start=${start}&end=${end}`;
            });
        });

        let table = $('#register-history-table').DataTable({
            "order": [],
        });

        $('#register-history-table_filter').addClass('d-flex').append(`
                 <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_reason">
                        <option disabled selected value="">Filter by Reason</option>
                        <option value="Repair Ticket Payment">Repair Ticket Payment</option>
                        <option value="Payout">Payout</option>
                        <option value="Payin">Payin</option>
                        <option value="Open">Open</option>
                        <option value="Close">Close</option>
                    </select>
                </div>
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_user">
                        <option disabled selected value="">Filter by User</option>
                        @foreach($users as $user)
                            <option value="{{ucfirst($user->full_name)}}">{{ ucfirst($user->full_name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
            `);

        $('#filter_by_reason').on('change', function (){
            table.columns(2).search($('#filter_by_reason').val().trim()).draw();
        });

        $('#filter_by_user').on('change', function (){
            table.columns(1).search($('#filter_by_user').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_reason').val('');
            $('#filter_by_user').val('');
            table.search('').columns().search('').draw();
        });

        function editRegister(register){
            $('#register_id').removeClass('d-none');
            $('#register_id').val(register.id);
            $('#register_name').val(register.name);
            $('#submit-btn').text('Update');
        }

        $('form[id="transaction-register-form"]').validate({
            rules: {
                register_name: {
                    required: true,
                    special_char: true,
                }
            },
            messages: {
                register_name: {
                    special_char: 'Special Characters not Allowed'
                },
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

        function settleTill(){
            var till = {};
            let extra_amount = parseFloat($('input[name="extra_amount"]').val());
            let total_amount = isNaN(extra_amount) ? 0.0 : extra_amount;
            $(".till-input").each(function () {
                let key = this.name;
                let key_val = parseFloat(this.value);
                if (isNaN(key_val)) {
                    key_val = 0;
                }
                till[key] = key_val;
                total_amount += (parseFloat(key) * key_val);
            });
            $('input[name="total_amount"]').val(total_amount.toFixed(2));
            $('input[name="till"]').val(JSON.stringify(till));
            $('#counted-amount').text(total_amount.toFixed(2));
        }

    </script>
@endsection
