@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('transaction-register.index') }}';"><b>Registers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Close</b></li>
@endsection
@section('page-content')
    <style>
        #register-history-table_wrapper {
            padding: 0;
        }
    </style>
    @php $currency =  business_setting('currency')  @endphp
    <div class="card min-height-full-body">
        <div class="card-body p-4">
            <p class="text-sm text-capitalize font-weight-bolder">{{ $transaction_register->name }} <i class="fas fa-circle ms-2 text-xs text-{{ $transaction_register->status == "closed" ? 'danger' : 'success'  }}"></i> <span class="text-xs">{{ $transaction_register->status }}</span></p>
            <div class="row">
                <div class="col-lg-8 col-md-6">
                    <p class="text-sm text-capitalize font-weight-bolder">Closing Totals</p>
                    <div class="table-responsive">
                        <table class="table align-items-center justify-content-center mb-0">
                            <thead class="bg-gradient-light">
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Type</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Calculated ({{ $currency }})</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Counted ({{ $currency }})</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Short/Over ({{ $currency }})</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">Cash</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-xxs font-weight-bold">Opening: {{ number_format($payments['opening'], 2) }} </small>
                                        <small class="text-xxs font-weight-bold">Pay-In: {{ number_format($payments['payin'], 2) }}</small>
                                        <small class="text-xxs font-weight-bold">Pay-Out: {{ number_format($payments['payout'], 2) }}</small>
                                        <small class="text-xxs font-weight-bold" id="calculated-amount">Payments: {{ number_format($payments['cash'], 2) }}</small>
                                        <small class="text-xxs font-weight-bold">Total: {{ number_format($payments['cash-total'], 2) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold" id="counted-amount">0.00</span>
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold" id="short_over_amount">0.00</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">Account</span>
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">{{ number_format($payments['account'], 2) }}</span>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm w-50" name="account" onblur="calculateTotals()" placeholder="{{ $currency }}">
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">0.00</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">Debit Card</span>
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">{{ number_format($payments['debit card'], 2) }}</span>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm w-50" name="account" onblur="calculateTotals()" placeholder="{{ $currency }}">
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">0.00</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">Credit Card</span>
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">{{ number_format($payments['credit card'], 2) }}</span>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm w-50" name="account" onblur="calculateTotals()" placeholder="{{ $currency }}">
                                </td>
                                <td>
                                    <span class="text-secondary text-xs font-weight-bold">0.00</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-dark text-xs font-weight-bolder">Total</span>
                                </td>
                                <td>
                                    <span class="text-dark text-xs font-weight-bolder">{{ number_format($payments['total'], 2) }}</span>
                                </td>
                                <td>
                                    <span class="text-dark text-xs font-weight-bolder">0.00</span>
                                </td>
                                <td>
                                    <span class="text-dark text-xs font-weight-bolder">0.00</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6">
                    <p class="text-sm text-capitalize font-weight-bolder">Till Count</p>
                    <div class="d-flex">
                        <div class="w-50">
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40 pe-0" placeholder="{{ $currency }}100 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="100" onblur="settleTill('100')" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}50 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="50" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}20 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="20" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}10 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="10" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}5 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="5" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}2 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="2" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}1 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="1" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                        </div>
                        <div class="ms-2 w-50">
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="25c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.25" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="10c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.1" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="5c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.05" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="1c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.01" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                        </div>
                    </div>
                    <br>
                    <form id="register-open-form" action="{{ route('transaction-register.update', ['transaction_register' => $transaction_register, 'action' => 'closed']) }}" method="post">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="till">
                        <input type="hidden" name="calculated">
                        <input type="hidden" name="counted">
                        <input type="hidden" name="short_over">
                        <div class="w-50 mb-2 d-flex justify-content-start">
                            <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Extra {{ $currency }}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                            <input type="number" class="form-control form-control-sm w-60" name="extra_amount" onblur="settleTill()" placeholder="0.0" step="0.01" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                        </div>
                        <div class="w-50 mb-2 d-flex justify-content-start">
                            <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Total {{ $currency }}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                            <input type="number" class="form-control form-control-sm w-60" name="total_amount" placeholder="0.0" step="0.01" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                        </div>
                        <br>
                        <div class="d-flex">
                            <a href="{{ route('transaction-register.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-sm btn-dark me-2">Submit Count</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>

        $(document).ready(function() {
            calculateTotals();
        });
            let table = $('#register-history-table').DataTable({
                "pageLength": 5,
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
            total_amount = total_amount.toFixed(2);
            $('input[name="total_amount"]').val(total_amount);
            $('input[name="till"]').val(JSON.stringify(till));
            $('#counted-amount').text(total_amount);
            let short_over_amount = parseFloat('{{$payments['cash-total']}}') - total_amount;
            $('#short_over_amount').text(short_over_amount.toFixed(2));
            calculateTotals();
        }

        function calculateTotals(){
            let total_counted = 0;
            let total_short_over = 0;

            // Iterate over each row, except the total row
            $("tbody tr").not(":last").each(function() {


                const $row = $(this);

                $row.find('td:nth-child(3) input').on('input', function() {
                    // Get the new counted value
                    let countedValue = $(this).val();
                    countedValue = countedValue ? parseFloat(countedValue) : 0;

                    // Get the calculated value from the same row, assuming it's always in a span
                    let calculatedValue = $row.find('td:nth-child(2) span').last().text(); // Assuming it's the last span in the Calculated cell
                    calculatedValue = calculatedValue ? parseFloat(calculatedValue.replace(',', '')) : 0;

                    // Calculate the difference
                    let difference = calculatedValue - countedValue;

                    // Update the Short/Over column
                    $row.find('td:nth-child(4) span').text(difference.toFixed(2));
                });

                let countedElement = $row.find('td:nth-child(3)').children().first();
                let counted = 0;
                if (countedElement.is('input')) {
                    // Input field
                    counted = parseFloat(countedElement.val()) || 0;
                } else if (countedElement.is('span')) {
                    // Span element
                    counted = parseFloat(countedElement.text().replace(',', '')) || 0;
                }

                total_counted += counted;

                // Since Short/Over are still spans, we continue using text extraction
                const shortOverValue = $row.find('td:nth-child(4) span').text();
                const short_over = parseFloat(shortOverValue.replace(',', '')) || 0;
                total_short_over += short_over;
            });

            let total_calculated = $("tbody tr:last").find("td:nth-child(2) span").text();
            // Update the total row with the computed totals
            $("tbody tr:last").find("td:nth-child(3) span").text(total_counted.toFixed(2));
            $("tbody tr:last").find("td:nth-child(4) span").text(total_short_over.toFixed(2));

            // Update the total inputd with the computed totals
            $('input[name="calculated"]').val(parseFloat(total_calculated).toFixed(2));
            $('input[name="counted"]').val(total_counted.toFixed(2));
            $('input[name="short_over"]').val(total_short_over.toFixed(2));
        }

    </script>
@endsection
