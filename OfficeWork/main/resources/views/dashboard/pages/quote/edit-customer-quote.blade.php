@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('quote.index') }}';"><b>Quote</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    @php
        $step = "checkedin";
        $ticket = $customerQuote->ticket->first();
        $checkin = $ticket->checkin->first();
        $customer = $ticket->customer->first();
        $fault_item = $ticket->fault_item->first();
        $assessment = $ticket->diagnostics->first();
        $customer_quote = $ticket->customer_quote->first();
        $showQuote = isset($assessment) && !!$ticket->quote->first();
        $quote = $ticket->quote->first();
        $notes =  $ticket->notes;
        $attachments =  $ticket->attachments;
        $logs =  $ticket->logs;
        $checkout = $ticket->checkout?->first();
        $payment = $ticket?->payment()->first();
        $wait_for_parts = isset($quote) ? \App\Http\Services\Database\QuoteService::build()->checkIfWaitParts($quote) : false;
        $customer_quote_note = $customer_quote->note;
    @endphp
    <x-process-timeline :phase="'quote'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="assessment-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
        @csrf
        @if($wait_for_parts)
            <input type="hidden" name="waiting_for_parts" value="true">
        @endif
        <input type="hidden" name="fault_item_id" value="{{ $fault_item->id }}">
        <input type="hidden" name="status" value="{{ isset($customer_quote) ? $customer_quote->status : 'ready to send' }}">
        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
        <input type="hidden" name="customer_quote_id" value="{{ isset($customer_quote) ? $customer_quote->id : '' }}">
        {{-- Ticket Info Section--}}
        <x-ticket-info-section :ticket="$ticket" :phase="'customer_quote'"></x-ticket-info-section>

        <div class="row">
            <div class="col-lg-8">
                {{-- Customer and Item Info Section--}}
                <div class="row">
                    <div class="col-12">
                        <x-ticket-customer-info-section :ticket="$ticket"></x-ticket-customer-info-section>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-12">

                        @php
                            $showQuote = isset($ticket) && !!$ticket->quote->first();
                            $quote = isset($checkin) ? $ticket->quote->first() : null;
                        @endphp
                        <div class="card">
                            <div class="card-header border-bottom">
                                <span class="opacity-7 font-weight-bolder text-sm">Quote Details</span>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group m-0">
                                            <label class="col-form-label-sm">Due Date</label>
                                            <div class='input-group date' id='datetimepicker5'>
                                                <input type='datetime-local' class="form-control form-control-sm" name="due_date" value=""/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        {{-- Add Notes --}}
                        <div class="card">
                            <div class="card-body">
                                @php $type='Quote Notes' @endphp
                                <x-add-notes :type="$type" :note="$customer_quote_note"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote"></x-inventory>
                    </div>
                </div>
                <br>
                <div class="text-end d-flex justify-content-end">
                    <a href="{{ route('quote.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white me-2">Close</a>
                    <button type="button" onclick="submitForm(event, 'none')" class="btn bg-gradient-dark me-2">Save</button>
                    <div id="more-action-dropdown" class="dropup show">
                        <button class="btn bg-gradient-faded-primary text-white" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">SAVE and... </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <button onclick="javascript:window.open('/quote/'+ '{{ isset($customer_quote) ? $customer_quote->id : '' }}', '_blank');" class="dropdown-item click-once">
                                <i class="fas fa-paper-plane text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Preview</span>
                            </button>
                            <button onclick="submitForm(event, 'send-to-customer')" class="dropdown-item click-once">
                                <i class="fas fa-paper-plane text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Send to Customer</span>
                            </button>
                            <button onclick="submitForm(event, 'mark-as-approved')" class="dropdown-item click-once">
                                <i class="fas fa-paper-plane text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Mark as Approved</span>
                            </button>
                            <button onclick="submitForm(event, 'mark-as-rejected')" class="dropdown-item click-once">
                                <i class="fas fa-paper-plane text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Mark as Rejected</span>
                            </button>
                            <span class="dropdown-item font-weight-bolder my-1 point-event-none text-xs">Mark as Approved &</span>
                            <button id="move-to-workorder-btn"  onclick="submitForm(event, 'move-to-workorder')"  class="dropdown-item click-once">
                                <i class="fas fa-tools text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Move to WorkOrder</span>
                            </button>
                            <button id="start-workorder-btn" onclick="submitForm(event, 'start-workorder')" class="dropdown-item mb-2 click-once">
                                <i class="fas fa-tools  text-xs"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Start WorkOrder</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                {{-- Internal Timelines, Notes and Attachments SECTION--}}
                <x-notes-and-attachment :logs="$logs" :notes="$notes"
                                        :attachments="$attachments" :ticket="$ticket"></x-notes-and-attachment>
            </div>
        </div>
    </form>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <script>
        function submitForm(e, actionType){
            e.preventDefault();
            var notes = [];
            $("input[class='assessment-note']").map(function (){
                notes.push($(this).val());
            });

            var checklist = [];
            $("input[class='checklist']").map(function (){
                checklist.push($(this).val());
            });

            var link_notes = [];
            $("#link-notes input[type='checkbox']:checked").map(function (){
                link_notes.push($(this).val())
            });

            if($("#assessment-form").valid()){
                var form = document.forms.namedItem("work-request");
                var formData = new FormData(form);
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                formData.append('notes', JSON.stringify(notes));
                formData.append('checklist', checklist);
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
                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        window.location.href  = getRedirectLocation(actionType, xhr);
                    },
                    error: function (xhr,status,error){
                        if(xhr.status == 422){
                            let keys = Object.keys(xhr.responseJSON['errors']);
                            if(jQuery.inArray("category_id", keys) !== -1){
                                $('#category-error').removeClass('d-none');
                                window.scrollTo(0, 0);
                            }else{
                                $('#category-error').addClass('d-none');
                            }
                            if(jQuery.inArray("customer_id", keys) !== -1){
                                $('#customer-error').removeClass('d-none');
                                window.scrollTo(0, 0);
                            }else{
                                $('#customer-error').addClass('d-none');
                            }
                        }
                    }
                });
            }
        }
        function getRedirectLocation(actionType, xhr){
            switch (actionType){
                case 'preview' :
                    return '/quote/'+ '{{ isset($customer_quote) ? $customer_quote->id : '' }}';
                case 'move-to-workorder':
                    return '{{ $redirect }}' === 'tickets' ? '{{ route('tickets.index') }}' : '{{ route('quote.index') }}';
                case 'start-workorder':
                    url = '{{ route('work-order.index') }}/'+xhr.work_order.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                default:
                    return '{{ route('quote.edit', $customer_quote) }}'
            }
        }

        function assignTeam(label, section){
            $(section).removeClass('d-none');
            $(label).addClass('d-none');
        }

        function showNotesSection(){
            $('#notes-attachment-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
        }

        function addAssessmentNote(event, element, type){
            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13' || keycode == '9'){
                attachNote(type, $(element).val())
                $(element).val("");
            }
        }

        function addChecklistNote(type){
            let value = $("#checklist-input").val();
            $('#checklist-section').append(`
                <span class="badge badge-pill ${type} me-1 mt-1">${value}</span>
                <input type="hidden" class="checklist" value="${value}|${type}">
            `);
            $("#checklist-input").val("");
        }

        function attachNote(type, text){
            $('#assessment-notes-section').append($(`<div class="noteBoxes type4 me-1 w-sm-100 w-md-100 w-lg-100">
        <b class="tag ms-1 me-2 bg-gradient-primary">`+type+` </b>
            <span>`+text+` | <b>`+getCurrentUser()+`</b> at
                    `+getCurrentTime()+`</span>
                <input type="hidden" class="assessment-note" id="notes" value="`+type+`|`+getCurrentUser()+`|`+getCurrentTime()+`|`+text+`">
            </div>`));
        }
    </script>
@endsection
