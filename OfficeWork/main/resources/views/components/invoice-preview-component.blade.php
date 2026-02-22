<style>
    #invoice-POS {
        box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
        padding: 2mm;
        margin: 0 auto;
        width: 44mm;
        background: #FFF;
    }

    ::selection {background: #f31544; color: #FFF;}
    ::moz-selection {background: #f31544; color: #FFF;}
    h1{
        font-size: 1.5em;
        color: #222;
    }
    h2{font-size: .9em;}
    h3{
        font-size: 1.2em;
        font-weight: 300;
        line-height: 2em;
    }
    p{
        font-size: .7em;
        color: #666;
        line-height: 1.2em;
    }

    #top, #mid,#bot{ /* Targets all id with 'col-' */
        border-bottom: 1px solid #EEE;
    }

    #top{min-height: 100px;}
    #mid{min-height: 80px;}
    #bot{ min-height: 50px;}

    #top .logo{
    //float: left;
        height: 60px;
        width: 60px;
        background: url(http://michaeltruong.ca/images/logo1.png) no-repeat;
        background-size: 60px 60px;
    }
    .clientlogo{
        float: left;
        height: 60px;
        width: 60px;
        background: url(http://michaeltruong.ca/images/client.jpg) no-repeat;
        background-size: 60px 60px;
        border-radius: 50px;
    }
    .info{
        display: block;
    //float:left;
        margin-left: 0;
    }
    .title{
        float: right;
    }
    .title p{text-align: right;}
    table{
        width: 100%;
        border-collapse: collapse;
    }
    td{
    //padding: 5px 0 5px 15px;
    //border: 1px solid #EEE
    }
    .tabletitle{
    //padding: 5px;
        font-size: .5em;
        background: #EEE;
    }
    .service{border-bottom: 1px solid #EEE;}
    .item{width: 24mm;}
    .itemtext{font-size: .5em;}

    #legalcopy{
        margin-top: 5mm;
    }
</style>
<div class="modal fade" id="previewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-receipt"  style="font-size: 20px"></i>
                        <h6 class="ms-2 modal-title font-weight-bolder" id="exampleModalLabel">Invoice</h6>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <br>
                @php
                    $step = "unscheduled";
                    $customer = $ticket->customer->first();
                    $quote = $ticket->quote->first();
                    $invoice = $ticket->invoice->first();
                    $payment = $ticket->payment->last();
                @endphp
                <div class="card">
                    <div class="card shadow-none"  id="invoice-section">
                        <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                            <div class="d-flex justify-content-between m-2">
                                <div class="right-content">
                                    <h4 class="text-dark font-weight-bolder">{{ ucfirst( app('branch')->branch_name) }}</h4>
                                    <p>
                                        <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: {{  app('branch')->branch_phone }}</span><br>
                                        <span class="text-dark text-xs font-weight-bolder opacity-6">Email: {{  app('branch')->branch_email }}</span>
                                        <input type="hidden" id="business_email" value="{{  app('branch')->branch_email }}">
                                    </p>
                                </div>
                                <div class="left-content">
                                    <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder">Ticket #{{ $ticket->uid }}</h4>
                                    <p>
                                        <span class="text-dark text-xs font-weight-bolder opacity-6">Dated: {{ date("F jS, Y", strtotime($invoice?->created_at))}}</span><br>
                                    </p>
                                </div>
                            </div>
                            <span class="text-dark text-sm font-weight-bolder text-dark font-weight-bolder text-uppercase">Recipient:</span>
                            <div class="d-flex justify-content-between m-2">
                                <div class="right-content">
                                    <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder">{{ $customer->full_name }}</h4>
                                    <p>
                                        <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: {{ $customer->phone }}</span><br>
                                        <span class="text-dark text-xs font-weight-bolder opacity-6">Email: {{ $customer->email }}</span>
                                        <input type="hidden" id="customer_email" value="{{ $customer->email }}">
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                            <div class="row">
                                <div class="col-lg-3 col-6">
                                    <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Invoice No</span><br>
                                    <span class="text-dark font-weight-bolder text-lg">DKK45454</span>
                                </div>
                                <div class="col-lg-4 col-6">
                                    <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Date</span><br>
                                    <span class="text-dark text-lg font-weight-bolder">{{ \Carbon\Carbon::now()->toDayDateTimeString() }}</span>
                                </div>
                                <div class="col-lg-2  col-6">
                                    <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Payment Status</span><br>
                                    <span class="text-success text-lg font-weight-bolder">UNPAID</span>
                                </div>
                                <div class="col-lg-3  col-6">
                                    <span class="text-dark text-uppercase text-xs font-weight-bolder opacity-6">Total Amount</span><br>
                                    <span class="text-dark text-lg font-weight-bolder">${{ $quote?->total }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <table class="table align-items-center justify-content-center mb-0">
                                        <thead>
                                        <tr class="table-active">
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">#</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Quantity</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Price</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Discount</th>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Subtotal</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($quote?->quoteItems as $index => $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 text-dark text-center text-xxs font-weight-bolder">
                                                        {{ $index + 1 }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="text-sm font-weight-bold mb-0">{{ $item->name }} </p>
                                                </td>
                                                <td>
                                                    <span class="text-xs font-weight-bold">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="text-xs font-weight-bold">${{ $item->price }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="text-xs font-weight-bold">${{ $item->discount_amount }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="text-xs font-weight-bold">${{  $invoice?->invoice_amount }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-end m-2">
                                <div class="w-50">
                                    <div class="alert">
                                        <p class="mb-0 text-xs"><span class="fw-semibold">NOTES:</span> All accounts are to be paid within 7 days from receipt of invoice. To be paid by cheque or credit card or direct payment online. If account is not paid within 7 days the credits details supplied as confirmation of work undertaken will be charged the agreed quoted fee noted above.</p>
                                    </div>
                                </div>
                                <table class="table table-borderless text-start table-nowrap align-middle mb-0 w-30">
                                    <tbody>
                                    <tr class="my-1">
                                        <td><span class="text-dark font-weight-bolder opacity-6">Subtotal: </span></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder opacity-6">${{ $quote->subtotal }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="text-dark font-weight-bolder opacity-6">Discount: </span></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder opacity-6">${{ $quote->total_discount_amount }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="text-dark font-weight-bolder opacity-6">Tax: </span></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder opacity-6">${{ $quote->total_tax_amount }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><h4 class="text-dark font-weight-bolder">Total: </h4></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder">${{ $quote->total }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="text-dark font-weight-bolder opacity-6">Paid: </span></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder opacity-6" id="invoice_payment">${{ $payment?->payment_amount }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="text-dark font-weight-bolder opacity-6">Balance: </span></td>
                                        <td class="text-end"><span class="text-dark font-weight-bolder opacity-6" id="invoice_balance">${{ $invoice?->invoice_amount }}</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-success" id="print-invoice-button"><i class="fas fa-print"></i> Print</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(() => {
        $("#print-invoice-button").click(function (){
            var bodyContent = document.getElementById("body").innerHTML;
            var prtContent = document.getElementById("invoice-POS").innerHTML;
            document.getElementById('body').innerHTML = prtContent;
            window.print();
            document.getElementById('body').innerHTML = bodyContent;
            location.reload();
        });
    })
</script>
