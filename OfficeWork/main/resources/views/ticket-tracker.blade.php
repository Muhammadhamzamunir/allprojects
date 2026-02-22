@extends('layouts.app')

@section('content')
    <style>
        .line_box {
            display: flex;
            margin-bottom: 40px;
        }

        .text_circle {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .text_circle:after {
            background-color: grey;
            bottom: 1.25em;
            content: "";
            display: block;
            height: 3px;
            position: absolute;
            right: 0;
            width: 50%;
            z-index: -1;
        }

        .stav_projektu .text_circle:after, .stav_projektu .text_circle:before {
            background-color: grey;
        }

        .line_box h4 {
            color: #cb0c9f;
            font-weight: bold;
        }

        .line_box h4, .line_box p {
            font-size: 12px;
            margin-bottom: 0;
            padding: 0 5px;
        }

        .subline {
            position: absolute;
            right: -25px;
            bottom: -43%;
        }

        .subline:before {
            content: "";
            position: absolute;
            height: 15px;
            width: 15px;
            bottom: 14px;
            right: 15px;
            background-color: #cb0c9f;
            border-radius: 50%;
            top: -25px;
        }

        .subline h6 {
            margin-bottom: 0;
        }

        .timeline {
            margin: 40px 0;
        }

        .text_circle.done:after, .text_circle.done + .text_circle:before, .stav_projektu .text_circle.done:after, .stav_projektu .text_circle.done + .text_circle:before {
            background-color: #cb0c9f;
        }

        .text_circle.sub:after {
            background-color: #cb0c9f;
        }

        .text_circle:not(:first-child):before {
            bottom: 1.25em;
            content: "";
            display: block;
            height: 3px;
            position: absolute;
            left: 0;
            width: 50%;
            z-index: -1;
            background-color: grey;
        }

        .stav_projektu .text_circle:not(:first-child):before {
            background-color: grey;
        }

        .text_circle:last-child:after {
            width: 0;
        }

        .circle {
            height: 100%;
        }

        .tvar {
            height: 40px;
            width: 40px;
            border: 2px solid grey;
            display: flex;
            position: relative;
            border-radius: 100%;
            top: -43px;
            margin: 3px auto;
            background-color: #fff;
        }

        .tvar span {
            height: 36px;
            width: 36px;
            border-radius: 100%;
            color: #fff;
        }
        .border-done{
            border: 2px solid #cb0c9f !important;
        }

        .tvar span i {
            margin-top: 8px;
        }

        .stav_projektu .tvar {
            border: 2px solid grey;
        }

        .stav_projektu .done .tvar, .stav_projektu .sub .tvar {
            border: 2px solid #189599;
        }

        .subline h6 {
            color: #189599;
        }

        .timeline .card-header:hover {
            background-color: #ececec;
            cursor: pointer;
        }

        /* iPhone X ----------------------------------- */
        @media only screen and (device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3) {
            .subline:before {
                top: -43px;
            }
        }

        @media only screen and (device-width: 812px) and (device-height: 375px) and (orientation: landscape) and (-webkit-device-pixel-ratio: 3) {
            .subline:before {
                top: -31px;
            }
        }

        /* iPad portrait ----------------------------------- */
        @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: portrait) {
            .subline:before {
                top: -29px;
            }
        }

        /* mobile width till 767px ----------------------------------- */
        @media (max-width: 767px) {
            .subline:before {
                top: -30px;
            }
        }

        /* Portrait iPad Pro */
        @media only screen and (min-width: 1024px) and (max-height: 1366px) and (orientation: portrait) and (-webkit-min-device-pixel-ratio: 1.5) {
            .subline:before {
                top: -23px;
            }
        }

        /* mobile width till 480px ----------------------------------- */
        @media (max-width: 480px) {
            .subline:before {
                top: -43px;
            }
        }

    </style>
    @php
        $customer = $ticket->customer->first();
        $fault_item = $ticket->fault_item->first();
        $business_branch = $ticket->business_branch;
        $business = $business_branch->business;
        $create_order = $checkin = $diagnosis = $repair  = $delivery = false;

        switch ($ticket->sub_status){
        case 'work_request':
            $create_order = true;
            break;
        case 'checkin':
            $create_order = $checkin = true;
            break;

        case 'diagnostics': case 'customer_quote':
         $create_order = $checkin = $diagnosis = true;
            break;

        case 'work_order':
           $create_order = $checkin = $diagnosis = $repair  = true;
            break;

        case 'checkout':
           $create_order = $checkin = $diagnosis = $repair  = $delivery = true;
            break;
    }

    @endphp
    <div class="container">

        <div class="line_box" style="margin: 40px 0 40px 0;">
            <div class="text_circle {{ $create_order ? 'done' :''}}">
                <div class="circle">
                    <h4 class="text-sm">Create Order</h4>
                    <p class="font-weight-bolder">{{ $ticket->work_request->first()?->created_at->toDayDateTimeString() }}</p>
                </div>
                <a href="javascript:void(0)" class="tvar {{ $create_order ? 'border-done' :''}}">
                <span data-toggle="popover" title="Sample text" data-trigger="hover" data-placement="bottom"
                      data-content="Ukázkový text při hover">
                    <i class="fas fa-boxes text-{{ $create_order ? 'primary' : 'secondary'}}"></i>
                </span>
                </a>
            </div>
            <div class="text_circle {{ $checkin ? 'done' :''}}">
                <div class="circle">
                    <h4 class="text-sm">Checkin</h4>
                    <p class="font-weight-bolder">{{ $ticket->work_request->first()?->created_at->toDayDateTimeString() }}</p>
                </div>
                <a href="javascript:void(0)" class="tvar {{ $checkin ? 'border-done' :''}}">
                <span data-toggle="popover" title="Sample text" data-trigger="hover" data-placement="top"
                      data-content="Ukázkový text při hover">
                    <i class="fas fa-clipboard-list text-{{ $checkin ? 'primary' : 'secondary'}}"></i>
                </span></a>
            </div>
            <div class="text_circle {{ $diagnosis ? 'done' :''}}">
                <div class="circle">
                    <h4 class="text-sm">Diagnosis</h4>
                    <p class="font-weight-bolder">{{ $ticket->diagnostics->first()?->created_at->toDayDateTimeString() }}</p>
                </div>
                <a href="javascript:void(0)" class="tvar {{ $diagnosis ? 'border-done' :''}}">
                <span data-toggle="popover" title="Sample text" data-trigger="hover" data-placement="top"
                      data-content="Ukázkový text při hover">
                    <i class="fas fa-diagnoses text-{{ $diagnosis ? 'primary' : 'secondary'}}"></i>
                </span></a>
            </div>
            <div class="text_circle {{ $repair ? 'done' :''}}">
                <div class="circle">
                    <h4 class="text-sm">Repair</h4>
                    <p class="font-weight-bolder">{{ $ticket->work_order->first()?->created_at->toDayDateTimeString() }}</p>
                </div>
                <a href="javascript:void(0)" class="tvar {{ $repair ? 'border-done' :''}}">
                <span data-toggle="popover" title="Sample text" data-trigger="hover" data-placement="top"
                      data-content="Ukázkový text při hover">
                  <i class="fas fa-tools text-{{ $repair ? 'primary' : 'secondary'}}"></i>
                </span></a>
            </div>
            <div class="text_circle {{ $delivery ? 'done' :''}}">
                <div class="circle">
                    <h4 class="text-sm">Delivery</h4>
                    <p class="font-weight-bolder">{{ $delivery ? $ticket->checkout->first()?->created_at->toDayDateTimeString() : '' }}</p>
                </div>
                <a href="javascript:void(0)" class="tvar {{ $delivery ? 'border-done' :''}}">
                <span data-toggle="popover" title="Sample text" data-trigger="hover" data-placement="top"
                      data-content="Ukázkový text při hover">
                    <i class="fas fa-truck text-{{ $delivery ? 'primary' : 'secondary'}}"></i>
                </span></a>
            </div>
        </div>
        <h3 class="ms-2">Track your Order</h3>
        <div class="card">
            <div class="card-body border-bottom"
                 style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="d-flex justify-content-between">
                    <div class="row gx-4">
                        <div class="col-auto">
                            <div class="avatar avatar-xl position-relative">
                                <i class="fas fa-building text-dark" style="font-size: 50px;"></i>
                            </div>
                        </div>
                        <div class="col-auto my-auto">
                            <div class="h-100">
                                <h5 class="mb-1 font-weight-bold">
                                    {{ $business->name }}
                                </h5>
                                <p class="mb-0 font-weight-bold text-dark text-sm mt-1">
                                    <i class="fas fa-map-marked-alt"></i> {{ $business_branch->branch_name}}
                                    | {{ $business->address }}
                                </p>
                                <p class="mb-0 font-weight-bold text-dark text-sm mt-1">
                                    <i class="far fa-envelope"></i> {{ $business_branch->branch_email }}
                                    <i class="fas fa-mobile-alt ms-3"></i> {{ $business_branch->branch_phone }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <span><b>Order Number: </b> </span><span class="font-weight-bolder text-uppercase">{{ $ticket->uid }}</span><br>
                        <span class="text-sm text-dark"><b>Order Place: </b>{{ $ticket->created_at->toDayDateTimeString() }}</span><br>
                        <span><b>Payment Status: </b></span><span
                            class="font-weight-bolder text-uppercase"> {{ $ticket->payment->last() ? 'Paid' : 'UnPaid' }}</span><br>
                        <a href="" class="text-end text-sm">View Invoice</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body border-bottom"
                 style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="row">
                    <div class="col-4">
                        <h5 class="font-weight-bolder">Customer Information</h5>
                        <div class="m-1">
                    <span class="text-dark font-weight-bolder text-sm"><i
                            class="fa fa-user me-sm-1"></i><b
                            id="c-full-name">{{ $customer?->fullname }}</b></span>
                            <div class="d-flex mt-2">
                                <div class="text-xs text-end me-4">
                                                <span
                                                    class="text-xs font-weight-bold text-dark lh-2">Business</span><br>
                                    <span class="text-xs font-weight-bold text-dark lh-2">Email</span><br>
                                    <span class="text-xs font-weight-bold text-dark lh-2">Phone</span><br>
                                    <span class="text-xs font-weight-bold text-dark lh-2">Address</span><br>
                                </div>
                                <div class="text-xs text-start">
                                                <span id="c-business-name"
                                                      class="text-danger lh-2"> {{ $customer?->business_name == null ? 'Individual' : $customer?->business_name }}</span><br>
                                    <span id="c-email"
                                          class="text-xs mt-2 lh-2">{{ $customer?->email }}</span><br>
                                    <span id="c-phone"
                                          class="text-xs lh-2">{{ $customer?->phone }}</span><br>
                                    <span id="c-location"
                                          class="text-xs lh-2">{{ $customer?->address1 }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-4">
                        <h5 class="font-weight-bolder">Item Information</h5>
                        <div class="m-1">
                                        <span class="text-dark font-weight-bolder text-sm"><i
                                                classunpaid="fas fa-wrench me-sm-1"></i><b
                                                id="item-model">{{ $fault_item?->item()?->manufacturer }} {{ $fault_item?->item()?->item_model != null ? $fault_item?->item()?->item_model : 'Other' }}</b></span>
                            <div class="d-flex mt-2">
                                <div class="text-xs text-end me-4">
                                    <span class="text-xs font-weight-bold text-dark lh-2">Serial</span><br>
                                    <span class="text-xs font-weight-bold text-dark lh-2">Problem</span><br>
                                </div>
                                <div class="text-xs text-start">
                                                <span class="text-xs mt-2 lh-2"
                                                      id="item-serial">{{ $fault_item?->item_serial }}</span><br>
                                    <span class="text-dark lh-2" id="item-problem">
                                                    {{ $fault_item?->detailed_problem }}
                                                </span><br>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <br><br>
                <div class="row">
                    <div class="col-12">
                        <p class="mb-0 text-xs text-dark"><span class="fw-semibold">NOTES:</span> All accounts are to be paid within 7 days from receipt of invoice. To be paid by cheque or credit card or direct payment online. If account is not paid within 7 days the credits details supplied as confirmation of work undertaken will be charged the agreed quoted fee noted above.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function () {
            $('[data-toggle="popover"]').popover();
        });
    </script>

@endsection
