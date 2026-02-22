@extends('dashboard.layouts.right-toggle-bar')
@section('side-section-content')
    <style>
        .modal-fullscreen-custom {
            width: 70vw;
            height: 80vh;
            margin: 0;
            margin-right: auto;
            margin-left: auto;
            max-width: unset;
        }
        .invoice-summary {
            max-width: 300px;
            margin: 20px;
        }
        .total-line {
            border-top: 2px solid #000;
            font-weight: bold;
        }
    </style>
    @php $currency =  business_setting('currency')  @endphp
    <input type="hidden" id="ticket_id" value="{{ $ticket?->id }}">
    <input type="hidden" id="billing_type" value="charge">
    <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-fullscreen-custom  modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="text-end">
                        <button type="button" class="close" onclick="closePaymentModal()" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="mx-3">
                         <div class="row">
                            <div class="col-4">
                                <div class="w-90 p-2">
                                    <div class="invoice-summary">
                                        <div class="d-flex justify-content-between">
                                            <span>Subtotal <span class="text-xs" id="quote-items-count"></span></span>
                                            <span class="receipt_subtotal">{{ $currency }}0.0</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Discount</span>
                                            <span class="receipt_discount">{{ $currency }}0.0</span>
                                        </div>
                                        <div class="d-none" id="discount_types"></div>
                                        <div class="d-none" id="exclusive_tax_types"></div>
                                        <div class="d-flex justify-content-between total-line pt-2">
                                            <div class="d-flex flex-column">
                                                <span>TOTAL</span>
                                                <div class="d-none" id="inclusive_tax_types"></div>
                                            </div>
                                            <span class="total-value">{{ $currency }}0.0</span>
                                        </div>
                                        <div class="d-none" id="payments">

                                        </div>
                                        <div class="d-flex justify-content-between total-line pt-2">
                                            <span>Balance</span>
                                            <span class="balance-value">{{ $currency }}0.0</span>
                                        </div>
                                        <div class="d-flex justify-content-between d-none text-sm" id="change-section">
                                            <span>Change Due</span>
                                            <span class="text-danger" id="change-value">{{ $currency }}0.0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="card border-lightblue">
                                    <div class="card-header py-1">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <div class="badge bg-primary rounded-circle text-uppercase" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        {{ $customer?->name_prefix }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h5 class="m-0" id="customer-name">{{ $customer?->full_name }}</h5>
                                                    <small class="text-muted" id="customer-email-phone">{{ $customer?->email }} | {{ $customer?->phone }}</small>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="badge bg-secondary">{{ ucfirst($customer?->type) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h6 class="card-title text-muted">Account Balance</h6>
                                                <p class="card-text">{{ formatCurrency($credit_balance) }}</p>
                                            </div>
                                            <div class="col">
                                                <h6 class="card-title text-muted">Deposit</h6>
                                                <p class="card-text">{{ formatCurrency($deposit_amount) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row justify-content-between">
                                    <div class="col-6">
                                        <div class="w-90">
                                            <div class="d-flex flex-wrap justify-content-start">
                                                <button class="btn btn-sm btn-outline-secondary me-2"
                                                        onclick="resetTill()"><i class="fas fa-redo-alt text-lg"></i> Reset
                                                </button>
                                                <button class="btn btn-sm btn-outline-secondary me-2"
                                                        onclick="resetTill()"><i class="fas fa-inbox text-lg"></i> Open Drawer
                                                </button>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-between">
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-100"
                                                        onclick="settleTil('100')">{{ $currency }}100
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-50"
                                                        onclick="settleTil('50')">{{ $currency }}50
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-20"
                                                        onclick="settleTil('20')">{{ $currency }}20
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-10"
                                                        onclick="settleTil('10')">{{ $currency }}10
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-5"
                                                        onclick="settleTil('5')">{{ $currency }}5
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-2"
                                                        onclick="settleTil('2')">{{ $currency }}2
                                                </button>
                                                <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-1"
                                                        onclick="settleTil('1')">{{ $currency }}1
                                                </button>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-between">
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.50"
                                                        onclick="settleTil('0.50')">c50
                                                </button>
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.25"
                                                        onclick="settleTil('0.25')">c25
                                                </button>
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.20"
                                                        onclick="settleTil('0.20')">c20
                                                </button>
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.10"
                                                        onclick="settleTil('0.10')">c10
                                                </button>
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.05"
                                                        onclick="settleTil('0.05')">c5
                                                </button>
                                                <button class="btn btn-sm c-w-40 btn-outline-secondary till-btn" id="till-0.01"
                                                        onclick="settleTil('0.01')">c1
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="w-90">
                                            <div class="mb-2 d-flex">
                                                <button type="button" onclick="setMaxCash('cash_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Cash</button>
                                                <input type="number" class="form-control form-control-sm w-60 c-input" name="cash_amount" id="cash_amount" onblur="calculateBilling()" placeholder="{{ $currency }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            </div>
                                            <div class="mb-2 d-flex">
                                                <button type="button" onclick="setMaxCash('account_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Account</button>
                                                <input type="number" class="form-control form-control-sm w-60 c-input" name="account_amount" id="account_amount" onblur="calculateBilling()" placeholder="{{ $currency }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            </div>
                                            <div class="mb-2 d-flex">
                                                <button type="button" onclick="setMaxCash('credit_card_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Credit Card</button>
                                                <input type="number" class="form-control form-control-sm w-60 c-input" name="credit_card_amount" id="credit_card_amount" onblur="calculateBilling()" placeholder="{{ $currency }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            </div>
                                            <div class="mb-2 d-flex">
                                                <button type="button" onclick="setMaxCash('debit_card_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Debit Card</button>
                                                <input type="number" class="form-control form-control-sm w-60 c-input" name="debit_card_amount" id="debit_card_amount" onblur="calculateBilling()" placeholder="{{ $currency }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            </div>
                                            <div class="mb-2 d-flex">
                                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Total" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                                <input type="number" class="form-control form-control-sm w-60 c-input" id="total-input"  placeholder="{{ $currency }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="d-flex justify-content-end">
                        <button type="button" onclick="closePaymentModal()" class="btn btn-sm btn-secondary me-2" data-dismiss="modal">Close</button>
                        <button class="btn btn-sm btn-dark me-2" data-bs-toggle="modal" data-bs-target="#addDeposit">Deposit / Refund</button>
                        <button onclick="processPayment()" id="process-payment-btn" class="btn btn-primary btn-sm bg-primary disabled"><i class="fas fa-money-bill text-lg me-2"></i>Process Payment</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addDeposit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="revert" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#paymentModal" aria-label="Close">
                            <i class="fas fa-arrow-circle-left text-primary"></i>
                        </button>
                        <button type="button" class="close" data-bs-dismiss="modal" data-bs-toggle="modal"  data-bs-target="#paymentModal" aria-label="Close">
                            <span aria-hidden="true">&times</span>
                        </button>
                    </div>
                    <div class="p-2">
                        <div class="card border-lightblue">
                            <div class="card-header py-1">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            <div class="badge bg-primary rounded-circle text-uppercase" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                {{ $customer?->name_prefix }}
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="m-0">{{ $customer?->full_name }}</h5>
                                            <small class="text-muted">{{ $customer?->email }} | {{ $customer?->phone }}</small>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge bg-secondary">{{ ucfirst($customer?->type) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-muted">Account Balance</h6>
                                        <p class="card-text">{{ formatCurrency($credit_balance) }}</p>
                                    </div>
                                    <div class="col">
                                        <h6 class="card-title text-muted">Deposit</h6>
                                        <p class="card-text">{{ formatCurrency($deposit_amount) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <fieldset id="deposit_refund_group">
                            <input type="radio" name="deposit_refund_type" onchange="toggleRefundSection(this)" class="c-radio-input ms-2 cursor-pointer" value="deposit" checked>
                            <label class="col-form-label-sm">Deposit</label>
                            <input type="radio" name="deposit_refund_type" onchange="toggleRefundSection(this)" class="c-radio-input ms-2 cursor-pointer" value="refund">
                            <label class="col-form-label-sm">Refund</label>
                        </fieldset>
                        <div>
                            <label class="col-form-label-sm">Payment source</label>
                            <select class="form-control form-control-sm border-right-corner mb-2 w-50" name="deposit_payment_type" id="deposit_payment_type">
                                <option value="cash_amount" selected>Cash</option>
                                <option value="credit_card_amount">Credit Card</option>
                                <option value="debit_card_amount">Debt Card</option>
                            </select>
                        </div>
                        <div>
                            <label class="col-form-label-sm">Amount</label>
                            <input type="number" class="form-control form-control-sm w-50 c-input" name="deposit_refund_amount" id="deposit_amount" placeholder="{{ $currency }}">
                            <div class="w-50 d-flex align-items-center d-none" id="refund_section">
                                <small class="text-xs">Deposit: <span>${{ formatCurrency($deposit_amount) }}</span></small>
                                <div class="form-check ms-2">
                                    <input class="form-check-input apply-deposit" type="checkbox" onclick="refundDeposit(this, {{ $deposit_amount }})">
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-sm btn-secondary me-2" data-bs-dismiss="modal" data-bs-target="#addDeposit">close</button>
                        <button type="button" onclick="saveDepositRefund()" class="btn btn-sm btn-dark me-2"><i class="fas fa-print text-xs text-dark"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function toggleRefundSection(_el){
        const selectedValue = $(_el).val();
        if (selectedValue) {
            if (selectedValue === 'refund') {
                $('#refund_section').removeClass('d-none');
            } else {
                $('#refund_section').addClass('d-none');
            }
        }
    }

    function openNav() {
        $('#paymentModal').modal('show');
    }

    function closePaymentModal(){
        $('#paymentModal').modal('hide');
        resetTill();
    }

    function calculateChange(){
        let change = 0.0;
        let billing_type = $('#billing_type').val();
        if(billing_type === 'deposit'){
           return change;
        }
        let balance = removeCurrencySymbol($('.balance-value').text());
        let cash_payment = $('#cash_amount').val();
        if(parseFloat(cash_payment) > parseFloat(balance)){
            change = parseFloat(cash_payment) - parseFloat(balance);
            $('#change-section').removeClass('d-none');
            $('#change-value').text(formatCurrency(change));
        }else{
            change = 0.0;
            $('#change-section').addClass('d-none')
        }
       return change;
    }

    function closeSuccessPaymentModal(){
        if ('{{ request()->routeIs('checkin.create')}}'){
            let checkin_id = $('#checkin_id').val();
            window.location = '{{ route('checkin.index') }}/'+checkin_id+'/edit?';
        }else{
            window.location.reload();
        }
    }

    function setMaxCash(val){
        let account_balance = 0.0;
        var balance = removeCurrencySymbol($('.balance-value').text());
        if (balance < 0) return;
        let total = $('#total-input').val();
        let total_balance = total ? balance - total : balance;
        if (total_balance < 0) return;
        if("account_amount" === val){
            account_balance = removeCurrencySymbol($('.credit-balance-text').text());
            if(account_balance < total_balance){
                total_balance = account_balance;
            }
        }

        let current_val = $(`input[name="${val}"]`).val() || 0.0;
        let total_val = parseFloat(current_val) + parseFloat(total_balance);
        $(`input[name="${val}"]`).val(total_val);
        calculateBilling();
        // maxCash(val);
    }

    function maxCash(val){
        let input_val = $(`input[name="${val}"]`).val();
        if(input_val === "") return;
        let payment_val = removeCurrencySymbol($('#payment-value').text());
        let balance_val = removeCurrencySymbol($('.balance-value').text());
        var total_payment_val = payment_val + parseFloat(input_val);
        balance_val = balance_val - parseFloat(input_val);
        $('#payment-value').text(formatCurrency(total_payment_val.toFixed(2)));
        $('.balance-value').text(formatCurrency(balance_val.toFixed(2)));
    }

    function settleTil(val) {
        let till_btn = '#till-' + val;
        if ($(till_btn).children('small').length == 0) {
            $(till_btn).append('<small class="text-secondary ms-1" style="font-size: 9px;">x0</small>');
        }
        till_btn_count = Number($(till_btn).children('small').text().trim().replace('x', ''));
        $(till_btn).children('small').text('x' + (++till_btn_count));
        let cash_payment = $('#cash_amount').val() === "" ? 0.0 : $('#cash_amount').val();
        let till_val = parseFloat(val) + parseFloat(cash_payment);
        $('#cash_amount').val(till_val)
        calculateBilling();
    }

    function resetTill(){
        $('.till-btn small').remove();
        $('#account_amount').val('');
        $('#cash_amount').val('');
        $('#debit_card_amount').val('');
        $('#credit_card_amount').val('');
        calculateBilling();
    }

    function applyDeposit(_el, deposit_amount){
        if($(_el).is(':checked')){
            $('#account_amount').val(parseFloat(deposit_amount));
        }else{
            $('#account_amount').val('');
        }
        calculateBilling();
    }

    function refundDeposit(_el, deposit_amount){
        if($(_el).is(':checked')){
            $('#deposit_amount').val(parseFloat(deposit_amount));
        }else{
            $('#deposit_amount').val('');
        }
    }

    function saveDepositRefund(){
        $('#credit_card_amount, #cash_amount').val('');
        // Get values from input fields
        let deposit_payment_type = $('#deposit_payment_type').val();
        let deposit_refund_amount = $('#deposit_amount').val();
        const selectedValue = $('#deposit_refund_group input[name="deposit_refund_type"]:checked').val();
        if(selectedValue === 'refund'){
            if (deposit_refund_amount > 0) {
                deposit_refund_amount = deposit_refund_amount * -1;
            }
        }
        // Set deposit amount in corresponding input field
        $(`input[name="${deposit_payment_type}"]`).val(deposit_refund_amount);
        // Update billing type
        $('#billing_type').val(selectedValue);
        calculateBilling();

        // Show payment modal and hide deposit modal
        $('#paymentModal').modal('show');
        $('#addDeposit').modal('hide');
    }

    function calculateBilling(){
        // Get input values
        const account = parseFloat($('#account_amount').val()) || 0;
        const cash = parseFloat($('#cash_amount').val()) || 0;
        const gift_card = parseFloat($('#debit_card_amount').val()) || 0;
        const debit_card = parseFloat($('#credit_card_amount').val()) || 0;

        // Calculate total
        let total = account + cash + gift_card + debit_card;

        let change = calculateChange();
        if(change > 0.0){
            total = total - parseFloat(change);
        }
        // Update total input
        $('#total-input').val(total || '');

        // Toggle disabled class based on total
        $('#process-payment-btn').toggleClass('disabled', !total);

    }

    function checkPaymentMethod(){
        let account = $('#account_amount').val();
        let cash = $('#cash_amount').val();
        let debit_card = $('#debit_card_amount').val();
        let credit_card = $('#credit_card_amount').val();
        let nonEmptyCount = [account, cash, debit_card, credit_card].filter(value => value !== "").length;

        if (nonEmptyCount === 1) {
            if (account) return 'account';
            if (cash) return 'cash';
            if (debit_card) return 'debit card';
            if (credit_card) return 'credit card';
        }

        return 'mix';
    }

    function processPayment() {
        let payment =  $('#total-input').val();
        let total = removeCurrencySymbol($('.balance-value').text());
        let billing_type = $('#billing_type').val();
        let balance = billing_type === "deposit" || billing_type === "refund"  ? 0.0 : (total - payment);
        let deposit = removeCurrencySymbol($('#deposit-text').text());

        calculateBilling()
        var till = []
        $(".till-btn").each(function () {
            if ($(this).children('small').length != 0) {
                till.push($(this).text().replace(/(\s\r\n|\n|\r)/gm, ""));
            }
        });

        var formData = new FormData();
        formData.append('payment_method', checkPaymentMethod());
        formData.append('billing_type', $('#billing_type').val());
        formData.append('total', total);
        formData.append('payment', payment);
        formData.append('balance', balance);
        formData.append('ticket_id', $('#ticket_id').val().trim());
        formData.append('apply_deposit', $('.apply-deposit').is(":checked"));
        formData.append('deposit', deposit);
        formData.append('account', $('#account_amount').val());
        formData.append('cash', $('#cash_amount').val());
        formData.append('debit_card', $('#debit_card_amount').val());
        formData.append('credit_card', $('#credit_card_amount').val());
        formData.append('till', till);
        @if(request()->routeIs('invoice.preview_pdf'))
            formData.append('invoice_payment', true);
        @endif
        $.ajax({
            type: 'POST',
            url: '{{ route('payments.store') }}',
            contentType: false,
            processData: false,
            data: formData,
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            beforeSend: function(){
                setTimeout( $('#loaderModal').modal('show'), 2000);
            },
            success: function (xhr) {
                showSuccess();
                $('#ticket_id').val(xhr.data.id);
                $('#billing-info').empty().append(`
                    <div class="d-flex flex-column">
                        <small class="text-sm font-weight-bolder text-dark">Paid:  <span id="payment-amount-info">${formatCurrency(xhr.payment_amount)}</span></small>
                        <small class="text-xxs font-weight-bold">Balance: <span id="payment-balance-info">${formatCurrency(xhr.balance_amount)}</span></small>
                    </div>
                    `);
                $('#paymentModal').modal('hide');
                $('#successPaymentModal').modal('show');
                resetTill();
            },
            error: function (){
                showError();
            }
        });
    }

    function appendPaymentInfo(xhr){
        $('#customer-name').text(xhr.customer.full_name);
        $('#customer-email-phone').empty().text(`${xhr.customer.email} | ${xhr.customer.phone}`);
        $('.credit-balance-text').text(formatCurrency(xhr.credit_balance));
        $('#deposit-text').text(formatCurrency(xhr.deposit_amount));
        $('.total-value').text(formatCurrency(xhr.total));
        $('.receipt_subtotal').text(formatCurrency(xhr.subtotal));
        $('.receipt_discount').text(formatCurrency(xhr.discount));
        $('.receipt_tax').text(formatCurrency(xhr.tax));
        let discount_types = xhr.discount_types;
        let total_quote_items = xhr.total_quote_items;
        if(total_quote_items > 0){
            $('#quote-items-count').empty().text(`x ${total_quote_items} item${total_quote_items > 1 ? 's' : ''}`)
        }else{
            $('#quote-items-count').empty();
        }
        if(discount_types){
            let _el = $('#discount_types');
            _el.removeClass('d-none').empty();
            Object.entries(discount_types).forEach(([name, data]) => {
                _el.append(`
                            <div class="d-flex justify-content-between text-sm">
                                <span>${name} ${data.rate}</span>
                                <span>${formatCurrency(data.amount)}</span>
                            </div>
                        `);
            });
        }
        let tax_types = xhr.tax_types;
        if(tax_types){
            let _el = $('#tax_types');
            _el.removeClass('d-none').empty();
            Object.entries(tax_types).forEach(([tax_name, data]) => {
                _el.append(`
                            <div class="d-flex justify-content-between text-sm">
                                <span>${tax_name} ${data.rate}</span>
                                <span>${formatCurrency(data.amount)}</span>
                            </div>
                        `);
            });
        }
        $('#payment-value').text(formatCurrency(xhr.payment_amount));
        let balance = xhr.balance_amount;
        if(balance < 0){
            $('.balance-value').addClass('text-danger').removeClass('text-secondary');
            balance = balance*-1;
        }else{
            $('.balance-value').removeClass('text-danger').addClass('text-secondary');
        }
        $('.balance-value').text(formatCurrency(balance));
        $('#payment_type_select').val(xhr.billing_type);

        let payments = xhr.payments;
        if(payments){
            let _el = $('#payments');
            _el.removeClass('d-none').empty();
            Object.entries(payments).forEach(([key, data]) => {
                _el.append(`
                            <div class="d-flex justify-content-between text-sm mb-2">
                                <div class="d-flex flex-column">
                                    <span>Payment (${ucfirst(data.billing_type)})</span>
                                    <span class="text-xs">${moment(data.created_at).format('ddd, DD MMMM YY h:mmA')}</span>
                                </div>
                                <span>${formatCurrency(data.payment_amount)}</span>
                            </div>
                        `);
            });
        }
    }
</script>
