<script type="text/javascript">
    function openNav() {
        var screenWidth = window.innerWidth;
        var sideNav = document.getElementById("mySidenav");
        if (screenWidth > 1024) {
            sideNav.style.width = "17%";
        } else {
            sideNav.style.width = "22%";
        }
    }


    function closeSuccessPaymentModal(){
        if ({{ request()->routeIs('checkin.create')}}){
            let checkin_id = $('#checkin_id').val();
            window.location = '{{ route('checkin.index') }}/'+checkin_id+'/edit?';;
        }else{
            $('#successPaymentModal').modal('hide')
        }
    }

    function applyPayment(payment_method, id, modal){
        let val = $(id).val();
        $(".other-payment").map(function (){
            let method = $(this).children('label').text().trim().replace(":");
            if (method === payment_method){
                $(this).remove();
            }
        });
        $('#applied_payments').append(`
            <div class="d-flex justify-content-between align-items-center px-2 py-0 row-hover other-payment mb-1 border-secondary">
                <label class="col-form-label-sm font-weight-bolder">${payment_method}: </label>
                 <div class="d-flex align-items-center">
                    <span class="text-sm font-weight-bolder me-3" id="receipt_subtotal">$${val}</span>
                    <a class="text-xs" title="Remove" onclick="removePayment(this)">
                        <i class="fas fa-minus-circle text-xs text-dark"></i>
                    </a>
                </div>
            </div>
        `);
        $('#paymentModal').modal('show');
        $(modal).modal('hide');
    }

    function removePayment(element){
        let payment_method = $(element).closest('.other-payment').children('label').text().trim().replace(":", "").toLowerCase();
        if(payment_method === 'cash'){
            $('#max_cash').val(0.0);
        }
        if(payment_method === 'gift card'){
            $('#max_points').val(0.0);
        }

        if(payment_method === 'credit / debit card'){
            $('#max_payment').val(0.0);
            $('#terminal').val("");
        }
        $(element).closest('.other-payment').remove();
    }

    function setMaxCash(val){
        var total_val = removeCurrencySymbol($('#balance-value').text());
        $(`input[name="${val}"]`).val(total_val);
        // maxCash(val);
    }
    function maxCash(val){
        let max_cash = $(`input[name="${val}"]`).val();
        if(max_cash === "") return;
        let payment_val = removeCurrencySymbol($('#payment-value').text());
        let balance_val = removeCurrencySymbol($('#balance-value').text());
        var total_payment_val = payment_val + parseFloat(max_cash);
        balance_val = balance_val - parseFloat(max_cash);
        $('#payment-value').text('$' + total_payment_val.toFixed(2));
        $('#balance-value').text('$' + balance_val.toFixed(2));
    }

    function settleTil(val) {
        let till_btn = '#till-' + val;
        if ($(till_btn).children('small').length == 0) {
            $(till_btn).append('<small class="text-secondary ms-1" style="font-size: 9px;">x0</small>');
        }
        till_btn_count = Number($(till_btn).children('small').text().trim().replace('x', ''));
        $(till_btn).children('small').text('x' + (++till_btn_count));
        let cash_payment = $('#max_cash').val() === "" ? 0.0 : $('#max_cash').val();
        let till_val = parseFloat(val) + parseFloat(cash_payment);
        $('#max_cash').val(till_val)
    }

    function resetTill(){
        $('.till-btn small').remove();
        $(`input[name="max_cash"]`).val(0.0);
        calculateBilling();
    }

    function addDeposit(){
        let deposit_payment_type = $('#deposit_payment_type').val();
        let deposit_amount = $('#deposit_amount').val();

        if("Cash" === deposit_payment_type){
            $(`input[name="max_cash"]`).val(deposit_amount);
        }else if("Credit / Debit Card" === deposit_payment_type){
            $('#applied_payments').append(`
                    <div class="d-flex justify-content-between align-items-center px-2 py-0 row-hover other-payment mb-1 border-secondary">
                        <label class="col-form-label-sm font-weight-bolder">${ucfirst(deposit_payment_type)}: </label>
                         <div class="d-flex align-items-center">
                            <span class="text-sm font-weight-bolder me-3" id="receipt_subtotal">$${deposit_amount}</span>
                            <a class="text-xs" title="Remove" onclick="removePayment(this)">
                                <i class="fas fa-minus-circle text-xs text-dark"></i>
                            </a>
                        </div>
                    </div>
                `);
            $('#max_payment').val(deposit_amount);
        }else if("Gift Card" === deposit_payment_type){
            $('#applied_payments').append(`
                    <div class="d-flex justify-content-between align-items-center px-2 py-0 row-hover other-payment mb-1 border-secondary">
                        <label class="col-form-label-sm font-weight-bolder">${ucfirst(deposit_payment_type)}: </label>
                         <div class="d-flex align-items-center">
                            <span class="text-sm font-weight-bolder me-3" id="receipt_subtotal">$${deposit_amount}</span>
                            <a class="text-xs" title="Remove" onclick="removePayment(this)">
                                <i class="fas fa-minus-circle text-xs text-dark"></i>
                            </a>
                        </div>
                    </div>
                `);
            $('#max_points').val(deposit_amount);
        }
        $('#billing_type').val("deposit");
        $('#paymentModal').modal('show');
        $('#addDeposit').modal('hide');
    }

    function calculateBilling(){
        let billing_type =   $('#billing_type').val();
        let cash_payment = $('#max_cash').val();
        let credit_point_payment = $('#max_points').val();
        let card_payment = $('#max_payment').val();
        let total = removeCurrencySymbol($('#total-value').text());
        let payment = '{{ $payment_amount }}', balance = '{{ $balance_amount }}';

        if ("deposit" === billing_type){
            return;
        }
        if(cash_payment !== ""){
            payment = parseFloat(payment) + parseFloat(cash_payment);
            balance = parseFloat(total) - parseFloat(payment);
        }

        if(credit_point_payment !== ""){
            payment = parseFloat(payment) + parseFloat(credit_point_payment);
            balance = parseFloat(total) - parseFloat(payment);
        }

        if(card_payment !== ""){
            payment = parseFloat(payment) + parseFloat(card_payment);
            balance = parseFloat(total) - parseFloat(payment);
        }
        if(balance < 0){
            balance = balance.toLocaleString('en-US', {
                style: 'currency',
                currency: 'USD'
            });
            $('#balance-value').addClass('text-danger');
        }else{
            $('#balance-value').removeClass('text-danger');
        }
        $('#payment-value').text(formatCurrency(payment));
        $('#balance-value').text(formatCurrency((balance)));

    }
    function checkPaymentMethod(){
        let cash_payment = $('#max_cash').val();
        let other_payments = $(".other-payment");
        if (other_payments.length === 0 && cash_payment !== ""){
            return 'cash';
        }

        if (other_payments.length === 1 && cash_payment === ""){
            return other_payments.children('label').text().trim().replace(":","").toLowerCase();
        }
        return 'mix';
    }

    function processPayment() {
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
        formData.append('total', $('#hidden_total-value').val());
        formData.append('payment', removeCurrencySymbol($('#payment-value').text());
        formData.append('balance', removeCurrencySymbol($('#balance-value').text());
        formData.append('ticket_id', $('#ticket_id').val().trim());
        formData.append('max_cash', $('#max_cash').val());
        formData.append('max_points', $('#max_points').val());
        formData.append('max_payment', $('#max_payment').val());
        formData.append('till', till);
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
                $('#billing-info').empty();
                if('{{ \App\Enums\BillingTypesEnum::DEPOSIT }}' === xhr.billing_type){
                    $('#billing-info').append(`
                        <span class="badge badge-sm bg-gradient-secondary">
                                Deposit: <span id="payment-amount-info">$${parseFloat(xhr.payment_amount).toFixed(2)}</span>
                            </span>
                        </span>
                    `);
                }else{
                    $('#billing-info').append(`
                        <span class="badge badge-sm bg-gradient-secondary">
                                Paid: <span id="payment-amount-info">$${parseFloat(xhr.payment_amount).toFixed(2)}</span>
                            </span>
                                <span class="text-sm font-weight-bolder me-2"><span class="badge badge-sm bg-gradient-secondary">
                                Balance: <span id="payment-balance-info" class="$${ xhr.balance_amount > 0 ? 'text-danger' : '' }">${parseFloat(xhr.balance_amount).toFixed(2)}</span>
                            </span>
                        </span>
                    `);
                }

                $('#balance-value').text(parseFloat(xhr.balance_amount).toFixed(2));
                markItemsAsPaid();
                $('#paymentModal').modal('hide');
                $('#successPaymentModal').modal('show');
            },
            error: function (){
                showError();
            }
        });
    }

    function markItemsAsPaid(){
        if ($("#inventory-table-body tr").length > 0) {
            $("#inventory-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    let _col = $(this).find("td:eq(7)")
                    if(!_col.hasClass('paid')){
                        _col.addClass('paid')
                        _col.html(`
                        <small><b class="text-primary text-xxs">Paid</b></small>
                    `);
                    }
                }
            });
        }
    }
    function toggleSections(){
        _val = $('#payment_type_select').val();

        var total_val = removeCurrencySymbol($('#total-value').text());
        var payment_val = removeCurrencySymbol($('#payment-value').text());
        var balance_val = removeCurrencySymbol($('#balance-value').text());

        let invoice_amount  = payment_val === 0 ? total_val : balance_val;

        if(_val === 'invoice') {
            $('#payment_method_section').addClass('d-none');
            $('#invoice_section').removeClass('d-none');
            $('#due_date_section').removeClass('d-none');
            $('#balance_amount_section').html(`
                 <label class="col-form-label-sm p-0">Invoice</label>
                 <span class="text-uppercase font-weight-bolder ms-4"
                      id="balance-value">$${invoice_amount}</span>
           `);

        }else {
            $('#invoice_section').addClass('d-none');
            $('#payment_method_section').removeClass('d-none');
            $('#due_date_section').addClass('d-none');
            $('#balance_amount_section').html(`
                 <label class="col-form-label-sm p-0">Balance</label>
                 <span class="text-uppercase font-weight-bolder ms-4"
                      id="balance-value">$${balance_val}</span>
           `);
        }
    }


    function printReceipt(){
        getReceiptData().then(function (data) {
            // Use the retrieved data here
            if(!qz.websocket.isActive()){
                qz.websocket.connect({ retries: 2, delay: 1 }).then(function (){
                    print(data);
                }).catch(function(e) { console.error(e); });
            }else{
                print(data);
            }
        }).catch(function (error) {
            // Handle errors here
            console.error("Error:", error);
        });
    }
    function print(receipt_data){
        qz.printers.getDefault().then(function(data) {
            return data;
        }).then(function (printer){
            var config = qz.configs.create(printer);       // Create a default config for the found print
            var code = receipt_data.code;
            var chr = function(n) { return String.fromCharCode(n); };
            var barcode = '\x1D' + 'h' + chr(80) +   //barcode height
                '\x1D' + 'f' + chr(0) +              //font for printed number
                '\x1D' + 'k' + chr(69) + chr(code.length) + code + chr(0); //code39
            var receipt = [
                '\x1B' + '\x61' + '\x31', // center align
                receipt_data.business_image ? { type: 'raw', format: 'image', flavor: 'file', data: receipt_data.business_image, options: { language: "ESCPOS", dotDensity: 'double' } } : '',
                '\x1B' + '\x40',          // init
                '\x1B' + '\x61' + '\x31', // center align
                '\x1B' + '\x21' + '\x30', // em mode on
                receipt_data.business + '\x0A',
                '\x1B' + '\x21' + '\x0A' + '\x1B' + '\x45' + '\x0A', // em mode off
                '\x0A',                   // line break
                `Store: ${receipt_data.branch_name}` + '\x0A', // text and line break
                `Store Manager: ${receipt_data.store_manager}` + '\x0A', // text and line break
                `Phone: ${receipt_data.phone}` + '\x0A', // text and line break
                `Date: ${receipt_data.date}` + '\x0A',
                '\x0A',                   // line break
                '\x1B' + '\x45' + '\x0D', // bold on
                'Repair Ticket Invoice #'+`INV00045`,
                '\x1B' + '\x45' + '\x0A', // bold off
                '\x0A',                   // line break
                '\x0A',
                '===============================================' + '\x0A',
                'Description                           Amount($)', //print special char symbol after numeric
                '\x0A',                   // line break
                '-----------------------------------------------' + '\x0A',
                ...receipt_data.items.map(item => `${item.name.padEnd(40)}${item.price.toFixed(2)}` + '\x0A'),
                '\x0A',
                '-----------------------------------------------' + '\x0A',

                `${'Invoice Total:'.padEnd(40)}${ receipt_data.subtotal.toFixed(2) }` + '\x0A',

                '-----------------------------------------------' + '\x0A',
                `${'Discount'.padEnd(40)}${ receipt_data.discount.toFixed(2) }` + '\x0A',
                ...receipt_data.all_discounts.map(item => `${item.name.padEnd(40)}${item.amount}` + '\x0A'),
                '\x0A',
                `${'TAX'.padEnd(40)}${ receipt_data.tax.toFixed(2) }` + '\x0A',
                ...receipt_data.all_taxes.map(item => `${item.name.padEnd(40)}${item.amount}` + '\x0A'),

                '-----------------------------------------------' + '\x0A',
                `${'Invoice Net Total:'.padEnd(40)}${ receipt_data.total.toFixed(2) }` + '\x0A',
                '-----------------------------------------------' + '\x0A',
                `${'Payment Method:'.padEnd(40)} Cash` + '\x0A',
                '\x1B' + '\x45' + '\x0D', // bold on
                `${'Paid:'.padEnd(37)} ${ receipt_data.payment.toFixed(2) }` + '\x0A',
                '\x1B' + '\x45' + '\x0A', // bold off
                `${'Balance Amount:'.padEnd(40)} ${ receipt_data.balance.toFixed(2) }` + '\x0A',
                '===============================================' + '\x0A',

                '\x0A',                   // line break
                // '\x1B' + '\x61' + '\x32', // right align

                '\x1B' + '\x45' + '\x0A', // bold off
                '\x1B' + '\x61' + '\x31', // center align
                '\x1B' + '\x4D' + '\x31', // small text
                'Thank you for shopping' + '\x0A',
                'For Trading Hours please visit www.getrepaisquare.com' + '\x0A',
                '\x1B' + '\x4D' + '\x30', // normal text
                '------------------------------------------' + '\x0A',
                '\x1B' + '\x61' + '\x31', // center align
                `${barcode}`,
                '\x0A' + '\x0A' + '\x0A' + '\x0A' + '\x0A' + '\x0A' + '\x0A',
                '\x1B' + '\x69',          // cut paper (old syntax)
                '\x10' + '\x14' + '\x01' + '\x00' + '\x05',  // Generate Pulse to kick-out cash drawer
            ];
            qz.print(config, receipt);
        }).catch(function(e) { console.error(e); });
    }

    function getReceiptData(){
        var formData = new FormData();
        formData.append('transaction_type',"ticket");
        formData.append('id',  $('#ticket_id').val());

        return new Promise(function (resolve, reject) {
            $.ajax({
                type: 'POST',
                url: '<?php echo e(route('receipt.print')); ?>',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'},
                success: function (xhr) {
                    resolve(xhr.data);
                },
                error: function (){
                    showError();
                    reject("Error occurred during the AJAX request.");
                }
            });
        });

    }
</script>
