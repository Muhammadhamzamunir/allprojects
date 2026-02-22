@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('sale.index') }}';"><b>Sale</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>{{ isset($sale) ? $sale->uid : 'Add' }}</b></li>
@endsection
@section('page-content')
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="sale-form" onsubmit="event.preventDefault();" method="post" role="form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="sale_id" name="sale_id" value="{{ isset($sale) ? $sale->id : '' }}">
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
        <div class="row">
            <div class="col-lg-9">
{{--                <div class="card mb-4">--}}
{{--                    <div class="card-body py-2">--}}
{{--                        <div class="w-40">--}}
{{--                            <x-search-list-input :placeholder="'Scan or Search Customer, Invoice or Ticket'" :modal="'searchSaleModal'"></x-search-list-input>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                @php $customer = isset($sale) ? $sale->customer : null @endphp
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="numbers">
                                    <div class="d-flex">
                                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Customer</p>
                                        <i class="fa fa-pencil ms-2 text-xs cursor-pointer d-none" id="editCustomerAction" data-bs-toggle="modal" data-bs-target="#searchCustomerModal"></i>
                                        <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="customer-error">* Select Customer</span>
                                    </div>
                                    <input type="hidden" name="customer_id" id="c-id" value="{{ isset($customer) ? $customer->id : '' }}">
                                    <label class="col-form-label-sm c-add-request-btn {{ isset($customer) ? 'd-none' : '' }}">
                                        <a href="#" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add</u></a>
                                    </label>
                                    <div class="m-1 {{ isset($customer) ? '' : 'd-none' }} customer_details">
                                            <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1"></i>
                                                <b class="c-full-name">{{ $customer?->fullname }}</b></span>
                                        <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold {{ $customer?->lead ? '' : 'd-none' }}" id="c-lead">Lead</span>
                                        <u class="cursor-pointer text-xs font-weight-bold ms-2 {{ isset($customer) && $customer->show_history ? '' : 'd-none' }}" id="c-history" data-bs-toggle="modal" data-bs-target="#customerHistoryModal"><i class="fas fa-history cursor-pointer"></i> View History</u>
                                        <div class="mt-2">
                                            <div class="d-flex align-items-start">
                                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Company</span>
                                                <span class="text-xs lh-2 ps-3 w-85 font-italic font-weight-bold {{ $customer?->business_name ? 'text-danger' : 'text-info'}}" id="c-business-name">{{ $customer?->business_name ?? 'Individual'}}</span>
                                            </div>
                                            <div class="d-flex align-items-start">
                                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Email</span>
                                                <span class="text-xs lh-2 ps-3 w-85 c-email">{{ $customer?->email }}</span>
                                            </div>
                                            <div class="d-flex align-items-start">
                                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Phone</span>
                                                <span class="text-xs lh-2 ps-3 w-85 c-phone">{{ $customer?->phone }}</span>
                                            </div>
                                            <div class="d-flex align-items-start">
                                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Address</span>
                                                <span class="text-xs lh-2 ps-3 w-85" id="c-location">
                                                    {{ isset($customer->address) ? $customer?->address : '----' }}{{isset($customer->state)?', '.$customer->state : '' }}{{isset($customer->country)?', '.$customer->country : '' }}{{isset($customer->post_code)?', '.$customer->post_code : '' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div id="inventory-section">
                        @php
                            $quote = isset($sale) ? $sale->quote : null;
                            $date = \Illuminate\Support\Carbon::today()->format('M d Y, g:i A');
                            $payments = isset($sale) ?  $sale?->payment : null;
                            $payment_amount = $payments?->sum(function ($payment){
                                return $payment->payment_amount;
                            }) ?? 0.0;
                        @endphp
                        {{-- Inventory --}}
                        <x-inventory :showQuote="true"  :quote="$quote" :showService="false" ></x-inventory>
                </div>
            </div>
            <div class="col-lg-3 mt-lg-0 mt-md-4 mt-sm-4">
                <div class="card mb-4 min-height-full-body">
                    <div class="card-body">
                        <input type="hidden" id="billing_type" value="charge">
                        <input type="hidden" id="paid_amount" value="{{ $payment_amount }}">
                        <div class="p-2">
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm font-weight-bolder">Subtotal: </label>
                                <span class="text-uppercase font-weight-bolder receipt_subtotal">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm font-weight-bolder">Discount: </label>
                                <span class="text-uppercase font-weight-bolder receipt_discount">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm font-weight-bolder">Tax: </label>
                                <span class="text-uppercase font-weight-bolder receipt_tax">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm"><h6><b>Total</b></h6></label>
                                <h5><span class="text-uppercase font-weight-bolder ms-4 total-value">$0.00</span></h5>
                            </div>
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm p-0">Payment</label>
                                <span class="text-uppercase font-weight-bolder ms-4 payment-value" id="payment-amount-info">${{ number_format($payment_amount, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <label class="col-form-label-sm p-0">Balance</label>
                                <span class="text-uppercase font-weight-bolder ms-4 balance-value">$0.00</span>
                            </div>
                            <hr class="horizontal dark mt-0">
                            <div class="text-center">
                                <div @if(app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value) data-bs-toggle="tooltip" data-bs-placement="top" title="{{ is_null(app('register')) ? 'No Register' :  (app('register')?->status == "close" ? 'Register Closed' : '') }}" @endif>
                                    <button class="btn btn-primary btn-sm {{ app('register')?->status ==  \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'text-dark disabled' : 'text-white' }}" data-bs-toggle="modal" data-bs-target="#paymentModal"><i class="fas fa-money-bill text-lg me-2"></i> Payment</button>
                                </div>
                            </div>
                            <br>
                            <div class="d-flex justify-content-between">
                                <button onclick="processPayment('{{ \App\Enums\SaleStatusEnum::ON_HOLD->value }}')" class="btn btn-secondary btn-sm d-flex align-items-center"><i class="fas fa-pause-circle text-sm me-1"></i> Hold</button>
                                <button class="btn btn-secondary btn-sm d-flex align-items-center"><i class="fas fa-trash text-sm me-1"></i> Discard</button>
                            </div>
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
                                                        <div class="invoice-summary">
                                                            <div class="d-flex justify-content-between">
                                                                <span>Subtotal</span>
                                                                <span class="receipt_subtotal">$0.0</span>
                                                            </div>
                                                            <div class="d-none" id="discount_types"></div>
                                                            <div class="d-none" id="tax_types"></div>
                                                            <div class="d-flex justify-content-between total-line pt-2">
                                                                <div class="d-flex flex-column">
                                                                    <span>TOTAL</span>
                                                                    <div class="d-none" id="inclusive_tax_types"></div>
                                                                </div>
                                                                <span class="total-value"></span>
                                                            </div>
                                                            <div class="{{ is_null($payments) ? 'd-none' : '' }}" id="payments">
                                                                @if(!is_null($payments))
                                                                    @foreach($payments as $payment)
                                                                        <div class="d-flex justify-content-between text-sm mb-2">
                                                                            <div class="d-flex flex-column">
                                                                                <span>Payment ({{ ucwords($payment->billing_type)  }})</span>
                                                                                <span class="text-xs">{{ $payment->created_at->format('D, d M Y h:mA') }}</span>
                                                                            </div>
                                                                            <span>${{ number_format($payment->payment_amount,2) }}</span>
                                                                        </div>
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                            <div class="d-flex justify-content-between total-line pt-2">
                                                                <span>Balance</span>
                                                                <span class="balance-value">$0.0</span>
                                                            </div>
                                                            <div class="d-flex justify-content-between d-none text-sm" id="change-section">
                                                                <span>Change Due</span>
                                                                <span class="text-danger" id="change-value">$0.0</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="card border-lightblue {{ is_null($customer) ? 'd-none' : ''  }} customer_details">
                                                            <div class="card-header py-1">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            <div class="badge bg-primary rounded-circle text-uppercase c-name-prefix" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">{{ $customer?->name_prefix }}</div>
                                                                        </div>
                                                                        <div>
                                                                            <h5 class="m-0 c-full-name">{{ $customer?->full_name }}</h5>
                                                                            <small class="text-muted">
                                                                                <span class="c-email">{{ $customer?->email }}</span> |
                                                                                <span class="c-phone">{{ $customer?->phone }}</span></small>
                                                                        </div>
                                                                    </div>
                                                                    <div>
                                                                        <span class="badge bg-secondary c-type">{{ ucfirst($customer?->type) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <h6 class="card-title text-muted">Account Balance</h6>
                                                                        <p class="card-text text-dark c-account_balance">${{ number_format( 0.0, 2) }}</p>
                                                                    </div>
                                                                    <div class="col">
                                                                        <h6 class="card-title text-muted">Deposit</h6>
                                                                        <p class="card-text text-dark">${{ number_format( 0.0, 2) }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card border-lightblue {{ is_null($customer) ? '' : 'd-none'  }} no_customer_details">
                                                            <div class="card-body py-1">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div class="d-flex align-items-center">
                                                                    </div>
                                                                    <div>
                                                                        <span class="badge bg-secondary c-type">No Customer</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div class="row">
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
                                                                                onclick="settleTil('100')">$100
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-50"
                                                                                onclick="settleTil('50')">$50
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-20"
                                                                                onclick="settleTil('20')">$20
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-10"
                                                                                onclick="settleTil('10')">$10
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-5"
                                                                                onclick="settleTil('5')">$5
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-2"
                                                                                onclick="settleTil('2')">$2
                                                                        </button>
                                                                        <button class="btn btn-sm c-w-60 btn-outline-primary px-2 till-btn" id="till-1"
                                                                                onclick="settleTil('1')">$1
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
                                                                        <input type="number" class="form-control form-control-sm w-60 c-input" name="cash_amount" id="cash_amount" onblur="calculateBilling()" placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                                                    </div>
                                                                    <div class="mb-2 d-flex">
                                                                        <button type="button" onclick="setMaxCash('account_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Account</button>
                                                                        <input type="number" class="form-control form-control-sm w-60 c-input" name="account_amount" id="account_amount" onblur="calculateBilling()" placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                                                    </div>
                                                                    <div class="mb-2 d-flex">
                                                                        <button type="button" onclick="setMaxCash('credit_card_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Credit Card</button>
                                                                        <input type="number" class="form-control form-control-sm w-60 c-input" name="credit_card_amount" id="credit_card_amount" onblur="calculateBilling()" placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                                                    </div>
                                                                    <div class="mb-2 d-flex">
                                                                        <button type="button" onclick="setMaxCash('debit_card_amount')" class="btn btn-sm bg-gradient-faded-primary text-white p-2 py-1 text-center m-0 w-40" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important; line-height: 24px !important;">Debit Card</button>
                                                                        <input type="number" class="form-control form-control-sm w-60 c-input" name="debit_card_amount" id="debit_card_amount" onblur="calculateBilling()" placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                                                    </div>
                                                                    <div class="mb-2 d-flex">
                                                                        <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Total" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                                                        <input type="number" class="form-control form-control-sm w-60 c-input" id="total-input"  placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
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
                                                <button type="button" class="btn btn-sm btn-primary me-2" onclick="closeSuccessPaymentModal()">New Sale</button>
                                                <button type="button" onclick="printReceipt()" class="btn btn-sm btn-dark me-2"><i class="fas fa-receipt text-xs"></i> Print Receipt</button>
                                                <button type="button" class="btn btn-sm btn-dark me-2"><i class="fas fa-receipt text-xs"></i> Email Receipt</button>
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
                                                <span class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Customer</span>
                                                <div class="d-flex justify-content-start w-lg-80">
                                                    <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1" aria-hidden="true"></i><b id="deposit-customer-name"></b></span>
                                                </div>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <div class="text-xs text-start w-50">
                                                        <span class="text-xs font-weight-bold text-dark lh-2">Available Balance</span><br>
                                                    </div>
                                                    <div class="text-xs text-start w-50">
                                                        <span class="text-xs mt-2 lh-2 credit-balance-text">$0.0</span><br>
                                                    </div>
                                                </div>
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
                                                    <input type="number" class="form-control form-control-sm w-50 c-input" name="deposit_refund_amount" id="deposit_amount" placeholder="$">
                                                    <div class="w-50 d-flex align-items-center d-none" id="refund_section">
                                                        <small class="text-xs">Deposit: <span>$0.0</span></small>
                                                        <div class="form-check ms-2">
                                                            <input class="form-check-input apply-deposit" type="checkbox" onclick="refundDeposit(this, 0.0)">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
    <x-search-customer></x-search-customer>
    <x-item-details :faultItem="null"></x-item-details>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <x-printer></x-printer>
{{--    <x-search-sale></x-search-sale>--}}
    <script>
        $(document).ready( function (){
            calculateTotal();
        });
        function closePaymentModal(){
            $('#paymentModal').modal('hide');
            resetTill();
        }

        function calculateChange(){
            let cash_payment = $('#cash_amount').val();
            let total = removeCurrencySymbol($('#total-value').text());
            if(parseFloat(cash_payment) > parseFloat(total)){
                let change = parseFloat(cash_payment) - parseFloat(total);
                $('#change-section').removeClass('d-none');
                $('#change-value').text(formatCurrency(change));
            }else{
                $('#change-section').addClass('d-none')
            }
        }

        function closeSuccessPaymentModal(){
            window.location.reload();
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
            $('#max_payment, #max_cash').val('');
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

            // Update total input
            $('#total-input').val(total || '');

            // Toggle disabled class based on total
            $('#process-payment-btn').toggleClass('disabled', !total);

            calculateChange();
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

        function processPayment(status){
            if ($("#sale-form").valid()) {
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }
                let payment =  $('#total-input').val() || 0.0;
                let total = removeCurrencySymbol($('.total-value').text());
                let balance = removeCurrencySymbol($('.balance-value').text());
                let prev_payment = removeCurrencySymbol($('#payment-value').text());
                let billing_type = $('#billing_type').val();

                balance = balance < 0 ? 0 : (payment - balance);
                // total = total < 0 ? 0 : total;

                let deposit = removeCurrencySymbol($('#deposit-text').text());

                calculateBilling()
                var till = []
                $(".till-btn").each(function () {
                    if ($(this).children('small').length != 0) {
                        till.push($(this).text().replace(/(\s\r\n|\n|\r)/gm, ""));
                    }
                });

                var formData = new FormData();
                formData.append('sale_id', '{{ isset($sale) ? $sale->id : '' }}');
                formData.append('status', status);
                formData.append('customer_id', $('#c-id').val());
                formData.append('quote', JSON.stringify(quoteData()));
                formData.append('billing_type', billing_type);
                formData.append('payment_method', checkPaymentMethod());
                formData.append('total', total);
                formData.append('payment', payment);
                formData.append('balance', balance);
                formData.append('apply_deposit', $('.apply-deposit').is(":checked"));
                formData.append('deposit', deposit);
                formData.append('account', $('#account_amount').val());
                formData.append('cash', $('#cash_amount').val());
                formData.append('debit_card', $('#debit_card_amount').val());
                formData.append('credit_card', $('#credit_card_amount').val());
                formData.append('till', till);

                $.ajax({
                    type: 'POST',
                    url: '{{ route('sale.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    beforeSend: function(){
                        if(status !== 'on hold'){
                            setTimeout( $('#loaderModal').modal('show'), 2000);
                        }
                    },
                    success: function (xhr) {
                        showSuccess();
                        if(status === 'on hold'){
                            window.location.reload();
                        }
                        $("#submit-btn").html("Update");
                        $('#work-item-error').addClass('d-none');
                        $("#sale_id").val(xhr.data.id);
                        $('#paymentModal').modal('hide');
                        $('#successPaymentModal').modal('show')
                    },

                    error: function (xhr) {
                        showError();
                        // $("#loadProgressSpinner").modal('hide');
                        if (xhr.status == 422) {
                            let keys = Object.keys(xhr.responseJSON['errors']);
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
        }

        $('#editCustomerAction').on('click', function () {
            $('#searchCustomerModal').modal('show');
        });

    </script>
@endsection
