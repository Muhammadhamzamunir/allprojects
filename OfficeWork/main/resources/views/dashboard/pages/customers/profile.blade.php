@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"  onclick="javascript:window.location='{{ route('customers.index') }}';"><i class="fas fa-users me-1"></i><b>Customers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Profile</b></li>
@endsection
@section('page-content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="card card-body blur shadow-blur">
                <div class="row gx-4">
                    <div class="col-auto">
                        <div class="avatar avatar-xl">
                            <img src="{{ asset('assets/img/bruce-mars.jpg') }}" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
                        </div>
                    </div>
                    <div class="col-auto my-auto">
                        <div class="h-100">
                            <h5 class="mb-1">
                                {{ $customer->full_name }}
                            </h5>
                            @if($customer->type == 'business')
                                <p class="mb-0 font-weight-normal text-sm">
                                    <i class="far fa-user"></i> <b>{{ $customer->business_name }}</b>
                                </p>
                            @endif
                            <p class="mb-0 font-weight-normal text-sm mt-1 text-dark">
                                <i class="fas fa-map-marked-alt"></i> {{ $customer->address }}
                            </p>
                            <p class="mb-0 font-weight-normal text-sm mt-1 text-dark">
                                <i class="far fa-envelope"></i> {{ $customer->email }} <i class="fas fa-mobile-alt ms-3"></i> {{ $customer->phone }}
                            </p>
                            <p>
{{--                                {{ dd($customer->store_credits) }}--}}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                        <div class="nav-wrapper position-relative end-0">
                            <ul class="nav nav-pills nav-fill p-1 bg-transparent" role="tablist">
                                <li class="nav-item">
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="mb-0 px-0 py-1" aria-selected="false">
                                        <i class="fa fa-pencil text-xs"></i>
                                        <span class="text-sm font-weight-bold">Edit Profile</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-12">
                    @php
                        $workRequests  = $customer->ticket()->first()?->work_request;
                    @endphp
                    <div class="card card-body">
                        <div class="nav nav-tabs justify-content-start border-secondary mb-2">
                            <a class="nav-item nav-link text-bold font-weight-bolder text-sm active" data-toggle="tab" id="tab-pane-1-action" href="#tab-pane-1">
                                <i class="fas fa-ticket-alt"></i> Active Work
                            </a>
{{--                            <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" id="tab-pane-2-action" href="#tab-pane-2"> <i class="fas fa-receipt"></i> Invoices</a>--}}
{{--                            <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" id="tab-pane-3-action" href="#tab-pane-3"><i class="fas fa-comments-dollar"></i> Payments</a>--}}
{{--                            <a class="nav-item nav-link text-bold font-weight-bolder text-sm" data-toggle="tab" id="tab-pane-4-action" href="#tab-pane-4"><i class="fas fa-history"></i> History</a>--}}
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade show active second-section" id="tab-pane-1">
                                <div class="card-body px-0 pt-0 pb-2 text-center">
                                    @php
                                        $tickets = \App\Http\Services\Database\TicketService::build()->getCustomerTickets($customer->id);
                                    @endphp
                                    @if(count($tickets) != 0)
                                        <div class="table-responsive p-0">
                                            <table class="table align-items-center justify-content-center mb-0" id="profile-table">
                                                <thead>
                                                <tr>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">ID</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Item/Service Details</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Status</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Checkin Date</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Days In</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Priority</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Assigned</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Total Amount</th>
                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($tickets as $ticket)
                                                    <tr>
                                                        <td>
                                                            <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
                                                        </td>
                                                        <td class="text-start">
                                                            @php
                                                                $fault_item = $ticket->fault_item->first()
                                                            @endphp
                                                            @if(isset($fault_item))
                                                                <div class="d-grid">
                                                                    <span class="text-xs font-weight-bold text-dark">{{ $fault_item?->description }} </span>
                                                                    <span class="text-xs">{{ $fault_item?->detailed_problem }}</span>
                                                                </div>
                                                            @else
                                                                <span class="text-xs font-weight-bold"> N/A</span><br>
                                                            @endif
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            @php
                                                                $phase = $ticket->sub_status;
                                                                $phase_status = $ticket?->$phase->first()?->status;
                                                            @endphp
                                                            @if($ticket->sub_status == 'scheduled')
                                                                <span class="badge badge-sm bg-gradient-info">{{ ucfirst($phase_status) }}</span>
                                                            @elseif($ticket->sub_status == 'checkedin')
                                                                <span class="badge badge-sm bg-gradient-success">{{ ucfirst($phase_status) }}</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-danger">{{ ucfirst($phase_status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bolder">
                                                {{ !is_null($ticket->checkin->first()) ? $ticket->checkin->first()->created_at->format('d M Y') : '-' }}
                                            </span>
                                                        </td>
                                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bolder">
                                                {{ !is_null($ticket->checkin->first()) ? \Illuminate\Support\Carbon::parse($ticket->checkin->first()->created_at)->diffForHumans(\Illuminate\Support\Carbon::now(),  \Carbon\CarbonInterface::DIFF_ABSOLUTE) : '-' }}
                                            </span>
                                                        </td>
                                                        <td class="align-middle">
                                                            @php
                                                                $color = 'secondary';
                                                                if ($ticket->priority == 'low'){
                                                                    $color = 'success';
                                                                }
                                                                if ($ticket->priority == 'medium'){
                                                                    $color = 'info';
                                                                }
                                                                if ($ticket->priority == 'high'){
                                                                    $color = 'danger';
                                                                }
                                                            @endphp
                                                            <span class="badge badge-outline border-{{$color}} text-{{$color}} text-xxs font-weight-bold"> {{ ucwords($ticket->priority) }}</span>
                                                        </td>
                                                        <td class="align-middle text-xs font-weight-bold text-dark">
                                                            @if(count($ticket->teams) > 0)
                                                                @foreach($ticket->teams as $team)
                                                                    {{ $team->full_name }}
                                                                @endforeach
                                                            @else
                                                                {{ __('Not Appointed') }}
                                                            @endif
                                                        </td>
                                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bolder">
                                                {{ !is_null($ticket->quote->first()) ? '$'.$ticket->quote->first()->total : '$0' }}
                                            </span>
                                                        </td>
                                                        @php
                                                            $action = null;
                                                            switch ($phase){
                                                                case  'work_request':
                                                                      $action = route('requests.edit', $ticket?->work_request->first()?->id);
                                                                      break;
                                                                  case 'checkin':
                                                                     $action = route('checkin.edit', $ticket?->checkin->first()?->id);
                                                                     break;
                                                                 case  'assessment':
                                                                     $action = route('diagnostics.edit', $ticket?->diagnostics->first()?->id);
                                                                     break;
                                                                 case  'customer_quote':
                                                                     $action = route('quote.edit', $ticket?->customer_quote->first()?->id);
                                                                     break;
                                                                 case  'WorkOrder':
                                                                     $action = route('work-order.edit', $ticket?->work_order->first()?->id);
                                                                     break;
                                                                 case  'invoice':
                                                                     $action = route('invoice.edit', $ticket?->invoice->first()?->id);
                                                                     break;
                                                              }
                                                        @endphp
                                                        <td class="align-middle">
                                                            <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fas fa-ellipsis-v text-xs"></i>
                                                            </a>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                                <a class="dropdown-item" style="padding: 6px !important;">
                                                                    <form  action="{{ $action }}" method="get">
                                                                        <button type="submit" data-toggle="tooltip" data-placement="top" title="Edit" class="btn btn-link text-success text-gradient px-3 mb-0 pb-0">
                                                                            <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                                            <span class="ms-1">Edit</span>
                                                                        </button>
                                                                    </form>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-dark font-weight-bolder mt-3 mb-3">No Ticket Available</p>
                                    @endif
                                </div>
                            </div>
{{--                            <div class="tab-pane fade show second-section" id="tab-pane-2">--}}
{{--                                @php--}}
{{--                                    $invoices = \App\Http\Services\Database\InvoiceService::build()->getCustomerInvoices($customer->id);--}}
{{--                                @endphp--}}
{{--                                @if(count($invoices) != 0)--}}
{{--                                    <div class="table-responsive p-0 h-100">--}}
{{--                                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">--}}
{{--                                            <thead>--}}
{{--                                            <tr>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Invoice #</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Receipt Type</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Status</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Billing</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Register</th>--}}
{{--                                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Action</th>--}}
{{--                                            </tr>--}}
{{--                                            </thead>--}}
{{--                                            <tbody>--}}
{{--                                            @foreach($invoices as $invoice)--}}
{{--                                                @php--}}
{{--                                                    $ticket = $invoice->ticket->first();--}}
{{--                                                    if (isset($ticket)){--}}
{{--                                                        $customer = $ticket?->customer->first();--}}
{{--                                                        $payment = $ticket?->payment()->first();--}}
{{--                                                        $quote =  $ticket->quote->first();--}}
{{--                                                    }else{--}}
{{--                                                        $sale = $invoice->sale;--}}
{{--                                                        $customer = $sale?->customer;--}}
{{--                                                        $quote = $invoice->quote;--}}
{{--                                                        $payment =  $sale->payment;--}}
{{--                                                    }--}}
{{--                                                @endphp--}}
{{--                                                <tr class="cursor-pointer" onclick="showDetails('{{ $invoice->id }}')">--}}

{{--                                                    <td class="text-start">--}}
{{--                                                        <div class="d-flex flex-column">--}}
{{--                                                            <span class="text-xs font-weight-bold">{{ $invoice->uid }}</span>--}}
{{--                                                            <small class="text-xs">{{ $invoice->created_at->format(' D d M, Y H:i A') }}</small>--}}
{{--                                                        </div>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-start">--}}
{{--                                                        @if(isset($customer))--}}
{{--                                                            <p class="text-sm font-weight-bold mb-0 text-xs" style="text-align: left"><span class="font-weight-bold text-dark">{{ $customer->full_name  }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>--}}
{{--                                                                <br> <span class="font-weight-normal">{{ $customer->email }}</span>--}}
{{--                                                                <br>--}}
{{--                                                                <span class="font-weight-normal">{{ $customer->phone }}</span>--}}
{{--                                                            </p>--}}
{{--                                                        @else--}}
{{--                                                            {{ '---' }}--}}
{{--                                                        @endif--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-start">--}}
{{--                                                        <span class="text-xs font-weight-bold">{{ ucwords($invoice->type) }}</span>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-center text-sm">--}}
{{--                                                        @php--}}
{{--                                                            $text_color = 'secondary';--}}
{{--                                                            if ($invoice->status == 'Awaiting Payment'){--}}
{{--                                                                $text_color = 'info';--}}
{{--                                                            }--}}
{{--                                                            if ($invoice->status == 'paid'){--}}
{{--                                                                $text_color = 'success';--}}
{{--                                                            }--}}
{{--                                                        @endphp--}}
{{--                                                        <span class="badge badge-sm bg-gradient-{{$text_color}}">{{ ucwords($invoice->status) }}</span>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-start text-sm">--}}
{{--                                                        <div class="d-flex flex-column">--}}
{{--                                                            @if($invoice->status == 'Awaiting Payment')--}}
{{--                                                                <span class="text-xs font-weight-bold">{{ '$'.$invoice->invoice_amount }}</span>--}}
{{--                                                                <small class="text-xxs">Method: Invoice</small>--}}
{{--                                                                @if(isset($payment))--}}
{{--                                                                    <small class="text-xxs">Paid: {{ '$'.$payment->payment_amount }}</small>--}}
{{--                                                                @endif--}}
{{--                                                            @else--}}
{{--                                                                <span class="text-xs font-weight-bold">{{ '$'.$payment->payment_amount }}</span>--}}
{{--                                                                @if('paid' == $payment->status)--}}
{{--                                                                    <small class="text-xxs">Method: {{ ucwords($payment->payment_method) }}</small>--}}
{{--                                                                @endif--}}
{{--                                                            @endif--}}
{{--                                                        </div>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-start">--}}
{{--                                                        <span class="text-xs font-weight-bold">{{ isset($payment) ? $payment->transactionRegister->name : '----' }}</span>--}}
{{--                                                    </td>--}}
{{--                                                    <td class="text-start">--}}
{{--                                                        <div class="dropdown show">--}}
{{--                                                            <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
{{--                                                                <i class="fas fa-ellipsis-v text-xs"></i>--}}
{{--                                                            </a>--}}
{{--                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">--}}
{{--                                                                <a href="#" type="submit" class="dropdown-item border-radius-md">--}}
{{--                                                                    <i class="fa fa-edit text-xs" aria-hidden="true"></i>--}}
{{--                                                                    <span class="ms-1">Refund</span>--}}
{{--                                                                </a>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                    </td>--}}
{{--                                                </tr>--}}
{{--                                            @endforeach--}}
{{--                                            </tbody>--}}
{{--                                        </table>--}}
{{--                                    </div>--}}
{{--                                @else--}}
{{--                                    <p class="text-dark font-weight-bolder mt-3 mb-3">No Invoice Available</p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="tab-pane fade show second-section" id="tab-pane-3">--}}
{{--                                <div class="panel-title">Note on Prerequisites</div>--}}
{{--                                <p>We recommend that you complete Learn HTML before learning CSS.</p>--}}
{{--                            </div>--}}
{{--                            <div class="tab-pane fade show second-section" id="tab-pane-4">--}}
{{--                                <div class="row">--}}
{{--                                    <div class="col-12 mb-3">--}}
{{--                                        <div class="table-responsive p-0">--}}
{{--                                            @php--}}
{{--                                                $histories = \App\Http\Services\Database\TicketService::build()->getCustomerHistory($customer->id);--}}
{{--                                            @endphp--}}
{{--                                            <table class="table align-items-center justify-content-center mb-0" id="history-table">--}}
{{--                                                <thead>--}}
{{--                                                <tr>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start">ID</th>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Item/Service Details</th>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start">Status</th>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Checkin Date</th>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Days In</th>--}}
{{--                                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Total Amount</th>--}}
{{--                                                </tr>--}}
{{--                                                </thead>--}}
{{--                                                <tbody id="customer-history-table-section">--}}
{{--                                                    @foreach($histories as $history)--}}
{{--                                                        <tr class="cursor-pointer">--}}
{{--                                                            <td>--}}
{{--                                                                <span class="text-xs font-weight-bold">{{ $history['id'] }}</span>--}}
{{--                                                            </td>--}}
{{--                                                            <td class="text-start">--}}
{{--                                                                <span class="text-xs font-weight-bold">{{ $history['id'] }}</span><br>--}}
{{--                                                            </td>--}}
{{--                                                            <td>--}}
{{--                                                                <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold">{{ $history['id'] }}</span>--}}
{{--                                                            </td>--}}
{{--                                                            <td class="align-middle text-center text-sm">--}}
{{--                                                                <span class="badge badge-sm" >{{ $history['created_at'] }}</span>--}}
{{--                                                            </td>--}}
{{--                                                            <td class="text-start">--}}
{{--                                                                <span class="text-xs font-weight-bolder text-dark">--}}
{{--                                                                    {{ $history['created_at'] }}--}}
{{--                                                                    {{ $history['days_in'] }}--}}
{{--                                                                </span>--}}
{{--                                                            </td>--}}
{{--                                                            <td class="align-middle">--}}
{{--                                                                <span class="text-xs font-weight-bolder">{{ $history['total'] }}</span>--}}
{{--                                                            </td>--}}
{{--                                                        </tr>--}}
{{--                                                    @endforeach--}}
{{--                                                </tbody>--}}
{{--                                            </table>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#profile-table').DataTable({
            "order": [],
        });
        let table2 = $('#invoices-table').DataTable({
            "order": [],
        });
        let table3 = $('#history-table').DataTable({
            "order": [],
        });
    </script>
@endsection
