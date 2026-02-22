@php use Illuminate\Support\Carbon; @endphp
@php use Carbon\CarbonInterface; @endphp
@extends('b2b.main')
@section('page-action', 'Customer Portal')
@section('page-title', 'Tracker')
@section('page-content')
    <div class="card w-80 mx-auto">
        <div class="card shadow-none"  id="invoice-section">
            <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="d-flex justify-content-between m-2">
                    <div class="right-content">
                        <h4 class="text-dark font-weight-bolder">{{ ucfirst($invoice->business_branch->branch_name) }}</h4>
                        <p>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: {{ $invoice->business_branch->branch_phone }}</span><br>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Email: {{ $invoice->business_branch->branch_email }}</span>
                        </p>
                    </div>
                    <div class="left-content">
                        <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder">job #</h4>
                        <p>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Scheduled: </span><br>
                        </p>
                    </div>
                </div>
                <span class="text-dark text-sm font-weight-bolder text-dark font-weight-bolder text-uppercase">Recipient:</span>
                <div class="d-flex justify-content-between m-2">
                    <div class="right-content">
                        <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder">{{ $invoice->customer->full_name }}</h4>
                        <p>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: {{ $invoice->customer->phone }}</span><br>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Email: {{ $invoice->customer->email }}</span>
                        </p>
                    </div>
                </div>
            </div>
            @php
                $ticket = $invoice->ticket->first();
                $quote = isset($ticket) ? $ticket->quote->first() : $invoice->quote;
            @endphp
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
                        <span class="text-dark text-lg font-weight-bolder">${{ $quote->total }}</span>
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
                            @foreach($quote->quoteItems as $index => $item)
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
                                        <span class="text-xs font-weight-bold">${{ $item->subtotal }}</span>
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
                        <tr>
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <button class="btn btn-success" id="print-button"><i class="fas fa-print"></i> Print</button>
                <button class="ms-2 btn btn-primary"><i class="fas fa-download"></i> Download</button>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(() => {
            $("#print-button").click(function (){
                var bodyContent = document.getElementById("body").innerHTML;
                var prtContent = document.getElementById("invoice-section").innerHTML;
                document.getElementById('body').innerHTML = prtContent;
                window.print();
                document.getElementById('body').innerHTML = bodyContent;
            });
        })
    </script>
@endsection
