@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('quote.index') }}';"><b>Quote</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Create</b></li>
@endsection
@section('page-content')
    @php
        $step = "unscheduled";
           $customerQuote = isset($customerQuote) ? $customerQuote : null;
           $ticket = $customerQuote?->ticket->first();
           $customer = isset($ticket) ? $ticket?->customer->first() : $customerQuote?->customer;
           $fault_item =  isset($ticket) ? $ticket?->fault_item->first() : $customerQuote?->fault_item;
           $showQuote = isset($ticket) ? !!$ticket?->quote->first() : isset($customerQuote?->quote);
           $quote_item = isset($ticket) ? $ticket?->quote->first() : $customerQuote?->quote;
           $notes =  isset($ticket) ? $ticket?->notes : null;
           $attachments =  isset($ticket) ? $ticket?->attachments : null;
           $logs = isset($ticket) ? $ticket?->logs : null;
           $wait_for_parts = isset($quote) ? \App\Http\Services\Database\QuoteService::build()->checkIfWaitParts($quote) : false;
    @endphp
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="quote-request-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="customer_quote_id" value="{{ isset($customerQuote) ? $customerQuote->id : '' }}">
        <input type="hidden" name="status" value="{{ isset($customerQuote) ?  $customerQuote->status : 'ready to send' }}">

        <x-ticket-info-section :ticket="$ticket" :phase="'checkin'"></x-ticket-info-section>

        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-12">
                        @if(isset($customerQuote))
                            @php
                                $customer =  $customerQuote?->customer->first();
                                $fault_item =  $customerQuote?->fault_item->firstOrFail();
                            @endphp
                            <div class="card rounded-0">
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
                                                    <a href="#" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add Customer</u></a>
                                                </label>
                                                <div class="m-1 {{ isset($customer) ? '' : 'd-none' }}" id="customer_details">
                                                <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1"></i>
                                                    <b id="c-full-name">{{ $customer?->fullname }}</b></span>
                                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold {{ $customer?->lead ? '' : 'd-none' }}" id="c-lead">Lead</span>
                                                    <u class="cursor-pointer text-xs font-weight-bold ms-2" data-bs-toggle="modal" data-bs-target="#customerHistoryModal"><i class="fas fa-history cursor-pointer"></i> View History</u>
                                                    <div class="mt-2">
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Company</span>
                                                            <span class="text-xs lh-2 ps-3 w-85 font-italic font-weight-bold {{ $customer?->business_name ? 'text-danger' : 'text-secondary'}}" id="c-business-name">{{ $customer?->business_name ?? '----'}}</span>
                                                        </div>
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Email</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="c-email">{{ $customer?->email }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Phone</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="c-phone">{{ $customer?->phone }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Address</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="c-location">{{ $customer?->address1 }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="numbers me-4">
                                                <div class="d-flex">
                                                    <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Item</p> <i class="fa fa-pencil ms-2 text-xs cursor-pointer d-none" data-bs-toggle="modal" data-bs-target="#addItemModal" id="editFaultItemAction"></i>
                                                    <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="item-error">* Select Item</span>
                                                </div>
                                                <label class="col-form-label-sm addItemModal {{ $fault_item?->item() ? 'd-none' : '' }}">
                                                    <a href="#" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#addItemModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add Item</u></a>
                                                </label>
                                                <div class="m-1 {{ $fault_item?->item() ? '' : 'd-none' }}" id="item_details">
                                                    <span class="text-dark font-weight-bolder text-sm"><i class="fas fa-wrench me-sm-1"></i><b id="item-model">{{ $fault_item?->item()?->manufacturer }} {{ $fault_item?->item()?->item_model != null ? $fault_item?->item()?->item_model : 'Other' }}</b></span>
                                                    <div class="mt-2">
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Serial</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="item-serial">{{ $fault_item?->item_serial }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Notes</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="item-problem">{{ $fault_item?->detailed_problem }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-start">
                                                            <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Services</span>
                                                            <span class="text-xs lh-2 ps-3 w-85" id="item-issues">
                                    @if(!empty($problems))
                                                                    @foreach($problems as $key => $problem )
                                                                        {{ $problem->item.' ('.$problem->service.')' }}@if($key < count($problems) -1), @endif
                                                                    @endforeach
                                                                @else
                                                                    ----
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
                        @else
                            <x-ticket-customer-info-section :ticket="$ticket"></x-ticket-customer-info-section>
                        @endif
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-12">
                        {{-- Item Details --}}
                        <x-item-details :faultItem="$fault_item"></x-item-details>
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote_item"></x-inventory>
                        <br>
                        {{-- Add Notes --}}
                        <div class="card">
                            <div class="card-body">
                                @php $type='Quote Notes' @endphp
                                <x-add-notes :type="$type" :note="null"></x-add-notes>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                {{-- Internal Timelines, Notes and Attachments SECTION--}}
                <x-notes-and-attachment :logs="$logs" :notes="$notes"
                                        :attachments="$attachments" :ticket="null"></x-notes-and-attachment>
            </div>
        </div>
        <br>
        <div class="row w-100 m-0">
            <div class="col-lg-8 col-sm-12">
                <div class="text-end d-flex justify-content-end">
                    <a href="{{ route('quote.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white me-2">Close</a>
                    <button type="submit" id="submit-btn" class="btn bg-gradient-dark me-2 click-once">Save</button>
                    <div id="more-action-dropdown" class="dropup show">
                        <button class="btn bg-gradient-faded-primary text-white" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">SAVE and... </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Save and..</span>
                            <button onclick="submitForm(event, 'send-to-customer')" id="send-to-customer-btn" class="dropdown-item click-once">
                                <i class="fas fa-paper-plane text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Send to Customer</span>
                            </button>
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Mark as Approved and..</span>
                            <button id="move-to-checkin-btn"  onclick="submitForm(event, 'move-to-checkin')"  class="dropdown-item click-once {{ $wait_for_parts ? 'disabled' : '' }} {{ isset($customerQuote) && $customerQuote->status == 'waiting for approval' ? '' : 'disabled'}}">
                                <i class="fas fa-clipboard-list text-xs text-success"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Move to Checkin</span>
                            </button>
                            <button id="reject-btn" onclick="submitForm(event, 'reject')" class="dropdown-item click-once {{isset($customerQuote) &&  $customerQuote->status == 'waiting for approval' ? '' : 'disabled'}}">
                                <i class="fas fa-exclamation-circle text-xs text-danger"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Mark as Rejected</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
    <x-search-customer></x-search-customer>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <script>

        $("#appointment_type").on('change', function () {
            switch ($(this).val()) {
                case 'instore':
                    var location = '{{ \Illuminate\Support\Facades\Session::get('business_branch')->address }}';
                    $('#location').val(location);
                    break;
                case 'onsite':
                    var location = $('#c-location').text();
                    $('#location').val(location);
                    break;
                case 'pickup':
                    $('#location').val("");
            }
        });

        @if(isset($customer))
            getCustomerHistory('{{ $customer->id }}');
            $('#editCustomerAction').removeClass('d-none');
            $('#editCustomerAction').removeClass('d-none');
        @endif
        @if(isset($fault_item))
            $('#editFaultItemAction').removeClass('d-none');
        @endif

        $("#submit-btn").on("click", function(e) {
            e.preventDefault();
            storeRequestAJAX();
        });
        function submitForm(e, type){
            e.preventDefault();
            storeRequestAJAX(type);
        }

        function storeRequestAJAX(actionType){
            if ($('#item_details').hasClass('d-none') || $('#customer_details').hasClass('d-none')) {
                if($('#item_details').hasClass('d-none')) $('#item-error').removeClass('d-none');
                if($('#customer_details').hasClass('d-none')) $('#customer-error').removeClass('d-none');
                showError();
                window.scroll(0,0);
                return;
            }
            var notes = [];
            $("input[class='c-note']").map(function () {
                notes.push($(this).val());
            });

            var link_notes = [];
            $("#link-notes input[type='checkbox']:checked").map(function () {
                link_notes.push($(this).val())
            });

            if ($("#quote-request-form").valid()) {
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }
                var form = document.forms.namedItem("work-request");
                var formData = new FormData(form);
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                formData.append('customer_id', $('#c-id').val());
                formData.append('notes', JSON.stringify(notes));
                formData.append('link_notes', link_notes);
                formData.append('quote', JSON.stringify(quoteData()));
                attachments_dropzone.files.forEach(function(file) {
                    formData.append('c-attachments[]', file, file.name);
                });
                $.ajax({
                    type: 'POST',
                    url: '{{ route('quote.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function (xhr) {
                        showSuccess();
                        if(actionType === 'move-to-checkin'){
                            window.location.href = '/admin/convert-to/checkin/' + xhr.data.id
                        }else{
                            window.location = '{{ route('quote.index') }}'
                        }
                    },

                    error: function (xhr, status, error) {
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

        $('.input-images').imageUploader();

        $('#editCustomerAction').on('click', function () {
            $('#searchCustomerModal').modal('show');
        });

        $('.assessmentInput').on('change', function () {
            if ($('.assessmentInput').is(':checked')) {
                $('#assessmentContent').removeClass('d-none');
            } else {
                $('#assessmentContent').addClass('d-none');
                $('#quotes').val("");
                $('#charge_type').val("");
                $('#charges').val("");
                $('#pre_approval').val("");
            }
        });

        $('.c-add-notes-check').on('change', function () {
            if ($('.c-add-notes-check').is(':checked')) {
                $('#appointment-note-input').removeClass('d-none');
            } else {
                $('#appointment-note-input').addClass('d-none');
            }
        });

        $('#group1 .c-radio-input').on('change', function () {
            if ($('#appointment_input').is(':checked')) {
                $('#appointment_details').removeClass('d-none');
            } else {
                $('#appointment_details').addClass('d-none');
            }
        });

        function showNotesSection(){
            $('#notes-attachment-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
        }

    </script>
@endsection
