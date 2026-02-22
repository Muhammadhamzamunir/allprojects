@php
    $customer = $ticket?->customer->first();
    $fault_item =  $ticket?->fault_item->first();
    $attributes = !is_null($fault_item) ? json_decode($fault_item->attributes) : null;
    $checkin =  $ticket?->checkin->first();
    $checklists = isset($ticket) ? collect(json_decode($ticket->pre_checklist))->filter(function ($val, $key){
        return in_array($val->status, ["danger", "info"]);
    }) : collect([]);
@endphp
<div class="card">
    <div class="card-body" style="min-height: 178px !important;">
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
                            @if(request()->routeIs('checkin.create'))
                                <u class="cursor-pointer text-xs font-weight-bold ms-2 {{ isset($customer) && $customer->show_history ? '' : 'd-none' }}" id="c-history" data-bs-toggle="modal" data-bs-target="#customerHistoryModal"><i class="fas fa-history cursor-pointer"></i> View History</u>
                            @endif
                        <div class="mt-2">
                            <div class="d-flex align-items-start">
                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Company</span>
                                <span class="text-xs lh-2 ps-3 w-85 font-italic font-weight-bold {{ $customer?->business_name ? ($customer?->type == 'individual' ? 'text-info' : 'text-danger') : 'text-secondary'}}" id="c-business-name">{{ $customer?->business_name ?? '----'}}</span>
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
            <div class="col-6">
                <div class="numbers">
                    <div class="d-flex">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Item</p> <i class="fa fa-pencil ms-2 text-xs cursor-pointer {{ !is_null($fault_item)  ? '' : 'd-none' }}" data-bs-toggle="modal" data-bs-target="#addItemModal" id="editFaultItemAction"></i>
                        <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="item-error">* Select Item</span>
                    </div>
                    <label class="col-form-label-sm addItemModal {{ isset($fault_item)  ? 'd-none' : '' }}">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#addItemModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add</u></a>
                    </label>
                    <div class="m-1 {{ !isset($fault_item)  ? 'd-none' : '' }}" id="item_details">
                        <span class="text-dark font-weight-bolder text-sm"><i class="fas fa-wrench me-sm-1"></i><b id="item-text">{{ $fault_item?->description }}</b></span> <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold {{ isset($ticket) ? '' : 'd-none' }}" id="order_type">{{ $ticket?->order_type }}</span>
                        <div class="mt-1">
                            <div class="d-flex flex-wrap lh-2 w-100 mb-1" id="attributes_section">
                                @if(!is_null($attributes))
                                    @foreach($attributes as $key => $attribute)
                                        <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold me-1 mb-1"> {{$key}} - {{ $attribute }}</span>
                                    @endforeach
                                @endif
                            </div>
                            <div class="d-flex align-items-start">
                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Note(s)</span>
                                <span class="text-xs lh-2 ps-3 w-85" id="item-problem">{{ $fault_item?->detailed_problem }}</span>
                            </div>
                            <div class="d-flex align-items-start">
                                <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Services</span>
                                <span class="text-xs lh-2 ps-3 w-85" id="item-issues">
                                @if($checklists->isEmpty())
                                    ----
                                @else
                                    @foreach($checklists as $key => $checklist )
                                        {{ $checklist->name}}{{isset($checklist->service) ?  ' ('.$checklist->service.')' : '' }}@if(!$loop->last), @endif
                                    @endforeach
                                @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
