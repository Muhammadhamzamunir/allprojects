<!--Printer Modal -->
<div class="modal fade" id="successPaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-center my-5">
                    <i class="fas fa-check-circle mb-3" style="font-size: 50px"></i>
                    <h4>The transaction has been recorded</h4>
                    <h6>Next you probably want to do one of the following:</h6>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-sm btn-secondary me-2" onclick="closeSuccessPaymentModal()">Continue</button>
                    <button type="button" onclick="printReceipt()" class="btn btn-sm btn-dark me-2"><i class="fas fa-receipt text-xs"></i> Print Receipt</button>
                    <button type="button" class="btn btn-sm btn-dark me-2"><i class="fas fa-receipt text-xs"></i> Email Receipt</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
            console.log(receipt_data);
            var config = qz.configs.create(printer);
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
                `${ucfirst(receipt_data.invoice_type)} Invoice #`+`INV00045`,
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

                `${'Subtotal:'.padEnd(40)}${ receipt_data.quote.subtotal.toFixed(2) }` + '\x0A',

                '-----------------------------------------------' + '\x0A',
                `${'Discount'.padEnd(40)}${ parseFloat(receipt_data.discount).toFixed(2) }` + '\x0A',
                ...Object.entries(receipt_data.discount_types).map(([name, data]) => `${name.padEnd(40)}${ parseFloat(data.amount).toFixed(2)}` + '\x0A'),
                '\x0A',
                `${'TAX'.padEnd(40)}${ parseFloat(receipt_data.tax).toFixed(2) }` + '\x0A',
                ...Object.entries(receipt_data.tax_types).map(([name, data]) => `${name.padEnd(40)}${ parseFloat(data.amount).toFixed(2)}` + '\x0A'),
                '-----------------------------------------------' + '\x0A',
                `${'Total:'.padEnd(40)}${ parseFloat(receipt_data.quote.total).toFixed(2) }` + '\x0A',
                '-----------------------------------------------' + '\x0A',
                `${'Payment Method:'.padEnd(40)} Cash` + '\x0A',
                '\x1B' + '\x45' + '\x0D', // bold on
                // `${'Paid:'.padEnd(37)} ${ receipt_data.payment.toFixed(2) }` + '\x0A',
                // '\x1B' + '\x45' + '\x0A', // bold off
                // `${'Balance Amount:'.padEnd(40)} ${ receipt_data.balance.toFixed(2) }` + '\x0A',
                // '===============================================' + '\x0A',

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
        let type = '', id= '';
        if('{{ request()->routeIs('sale.*') }}'){
            type = 'sale';
            id = $('#sale_id').val()
        }else{
            type = 'ticket';
            id = $('#ticket_id').val()
        }
        var formData = new FormData();
        formData.append('transaction_type', type);
        formData.append('id',  id);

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
