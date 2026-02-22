<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <div class="d-flex flex-wrap align-items-center">
                    <div class="fixed-height-info me-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Ticket#</p>
                        @if(isset($ticket))
                            <span class="text-dark font-weight-bolder text-sm" id="uid_section">{{ $ticket->uid }}</span>
                        @else
                            ----
                        @endif
                    </div>
                    @php
                        $phase = $ticket?->sub_status;
                        $phase_status = $ticket?->$phase->first()?->status;
                        $wait_for_parts = false;
                        if($phase == "work_order"){
                            $quote =  $ticket->quote()->first();
                            $wait_for_parts = isset($quote) && \App\Http\Services\Database\QuoteService::build()->checkIfWaitParts($quote);
                        }
                    @endphp
                    <div class="fixed-height-info mx-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Status</p>
                        <div class="d-flex align-items-center"  style="margin-top: 1px !important;">
                            @if(isset($status))
                                <span class="badge badge-xxs text-xxs bg-gradient-{{ text_color($status) }}" id="process-status">{{ ucfirst($status) }}</span>
                                @if($phase == "work_order" && $wait_for_parts)
                                    <i class="fas fa-exclamation-triangle text-warning ms-2"></i>
                                @endif
                            @else
                                ----
                            @endif
                        </div>
                    </div>
                    <div class="fixed-height-info mx-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Checkin</p>
                        @if(isset($checkin))
                            <span class="text-dark font-weight-bolder text-sm">{{ ucwords($checkin?->checkin_type) }}</span>
                        @else
                            ----
                        @endif
                    </div>
                    <div class="fixed-height-info mx-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">In Service</p>
                        @if(isset($checkin))
                            <div class="d-flex flex-column" style="margin-top: 1px !important;">
                                <span class="text-dark text-sm font-weight-bolder">{{ \Illuminate\Support\Carbon::parse($checkin?->created_at)->diffForHumans() }}</span>
                                @if(!is_null($ticket->due_date))
                                    @php
                                        $due_date = \Illuminate\Support\Carbon::parse($ticket->due_date);
                                        $today = \Illuminate\Support\Carbon::today();
                                        $diff_in_days = $due_date->diffInDays($today);
                                    @endphp
                                    <span class="text-xxs font-weight-bold"> {{ $due_date->isPast() ? 'Overdue' : 'Due In' }}: {{ $diff_in_days == 0 ? 'Today' : $diff_in_days.' Days' }}</span>
                                @endif
                            </div>
                        @else
                            ----
                        @endif
                    </div>
                    @if(!request()->routeIs('quote.edit') && isset($customer_quote))
                        <div class="fixed-height-info mx-3">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Quote</p>
                            <div class="d-flex" style="margin-top: 1px !important;">
                                <span class="badge badge-outline  border-success text-success badge-xxs text-xxs me-2">{{ $customer_quote->status == \App\Enums\CustomerQuoteStatusEnum::CONVERTED->value ? "Approved" : ucwords($customer_quote->status) }}
                                    <a href="{{ route('quote.preview', $customer_quote) }}"  target="_blank" class="text-dark font-weight-bold cursor-pointer text-xxs text-decoration-underline">
                                        {{ ucwords($customer_quote->uid) }} <i class="fas fa-external-link-alt"></i>
                                </a></span>
                            </div>
                        </div>
                    @endif
                    <div class="fixed-height-info mx-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Billing</p>
                        <div id="billing-info" class="d-flex flex-column" style="margin-top: 1px !important;">
                              @if($payments?->count() > 0)
                                <div class="d-flex flex-column">
                                    <small class="text-sm font-weight-bolder text-dark">Paid:  <span id="payment-amount-info">{{ formatCurrency($payment_amount) }}</span></small>
                                    <small class="text-xxs font-weight-bold">Balance: <span  class="{{ $balance_amount < 0 ? 'text-danger' : '' }}" id="payment-balance-info">{{ formatCurrency($balance_amount) }}</span></small>
                                </div>
                              @else
                                  @if(isset($checkin) && !is_null($quote) && !$quote->quoteItems->isEmpty())
                                    <div class="d-flex flex-column" id="billing-info">
                                        <small class="text-sm font-weight-bolder text-dark">Paid: <span id="payment-amount-info">{{ formatCurrency(0.0) }}</span></small>
                                        <small class="text-xxs font-weight-bold">Balance: <span class="{{ isset($quote) && (float)$quote->total < 0 ? 'text-danger' : '' }}" id="payment-balance-info">{{ isset($quote) ?  formatCurrency($balance_amount) : formatCurrency(0.0)}}</span></small>
                                    </div>
                                  @else
                                      ----
                                  @endif
                              @endif
                        </div>
                    </div>
                    <div class="fixed-height-info mx-3">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Delivery</p>
                        @php
                            $delivery_status = delivery_status($ticket)
                        @endphp
                        @if($delivery_status == 'none')
                            ----
                        @else
                            <span class="text-dark font-weight-bolder text-sm"  id="delivery_info">{{ $delivery_status }}</span>
                        @endif
                    </div>
                    @if(!request()->routeIs('invoice.*') && isset($invoice))
                        <div class="fixed-height-info mx-3">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Invoice</p>
                            <div class="d-flex" style="margin-top: 1px !important;">
                                <span class="badge badge-outline  border-secondary text-secondary badge-xxs text-xxs me-2">{{ ucwords($invoice->status) }}
                                    <a href="{{ route('invoice.edit', $invoice) }}" target="_blank" class="text-dark font-weight-bold cursor-pointer text-xxs text-decoration-underline">
                                     {{ ucwords($invoice->uid) }} <i class="fas fa-external-link-alt"></i>
                                </a></span>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="d-flex align-items-center justify-content-end">
                    @if(request()->routeIs('requests.*'))
                        <div class="numbers ms-2">
                            <label class="col-form-label-sm opacity-7">Source</label>
                            <select class="form-control form-control-sm w-100" name="source">
                                <option value="phone" {{ isset($workRequest) && ($workRequest->source == 'phone') ? 'selected': '' }}>Phone</option>
                                <option value="email" {{ isset($workRequest) && ($workRequest->source == 'email') ? 'selected': '' }}>Email</option>
                                <option value="webform" {{ isset($workRequest) && ($workRequest->source == 'webform') ? 'selected': '' }}>WebForm</option>
                                <option value="online" {{ isset($workRequest) && ($workRequest->source == 'online') ? 'selected': '' }}>Online</option>
                            </select>
                        </div>
                    @else
                        <div class="numbers ms-2">
                            <label class="col-form-label-sm"> Employee</label>
                            <select class="form-control form-control-sm border-right-corner" name="technician" id="technician">
                                <option selected value="">None</option>
                                @foreach($users as $user)
                                    <option value="{{$user->id}}" {{ (request()->has('timer_action') ? app('user')->id : $technician?->id) ==  $user->id ? 'selected' : ''}} {{ request()->has('timer_action') }}>{{ ucfirst($user->full_name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
{{--                    <div class="numbers ms-2 w-40 hide-current-phase">--}}
{{--                        <label class="col-form-label-sm"> Assign Location</label>--}}
{{--                        <div class="d-flex">--}}
{{--                            <div class="w-100">--}}
{{--                                <select class="form-control form-control-sm border-right-corner" name="location_type" id="location_type" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">--}}
{{--                                    <option selected value="">None</option>--}}
{{--                                    <option value="bin" {{ $ticket?->location_type == 'bin' ? 'selected' : '' }}>{{ ucfirst('bin') }}</option>--}}
{{--                                    <option value="shelf" {{ $ticket?->location_type == 'shelf' ? 'selected' : '' }}>{{ ucfirst('shelf') }}</option>--}}
{{--                                    <option value="rack" {{ $ticket?->location_type == 'rack' ? 'selected' : '' }}>{{ ucfirst('rack') }}</option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <input type="text" class="form-control form-control-sm w-50 c-input" name="location_number" placeholder="Location Number" value="{{ $ticket?->location_number }}" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>

            </div>
        </div>
    </div>
</div>
<br>
