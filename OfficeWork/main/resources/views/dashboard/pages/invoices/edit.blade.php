@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('invoice.index') }}';"><b>Invoice</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    @php
        $step = "unscheduled";
       $ticket = $invoice?->ticket->first();
       $customer = isset($ticket) ? $ticket?->customer->first() : null;
       $fault_item =  isset($ticket) ? $ticket?->fault_item->first() : null;
       $showQuote = isset($ticket) ? !!$ticket?->quote->first() : false;
       $quote_item = isset($ticket) ? $ticket?->quote->first() : null;
       $notes =  isset($ticket) ? $ticket?->notes : null;
       $invoice_note = $invoice?->note;
       $attachments =  isset($ticket) ? $ticket?->attachments : null;
       $logs = isset($ticket) ? $ticket?->logs : null;
       $wait_for_parts = isset($quote) ? \App\Http\Services\Database\QuoteService::build()->checkIfWaitParts($quote) : false;
       $checkout = $ticket?->checkout->last();
    @endphp
    <x-process-timeline :phase="'invoice'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="quote-request-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
        <input type="hidden" name="status" value="{{ $invoice->status }}">
        <x-ticket-info-section :ticket="$ticket" :phase="'invoice'"></x-ticket-info-section>
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-12">
                        <x-ticket-customer-info-section :ticket="$ticket"></x-ticket-customer-info-section>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-12">
                        {{-- Item Details --}}
                        <x-item-details :faultItem="$fault_item"></x-item-details>
                        <div class="card">
                            <div class="card-header border-bottom">
                                <span class="opacity-7 font-weight-bolder text-sm">Invoice Details</span>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-3 col-md-3">
                                        <label class="col-form-label-sm">Net</label>
                                        <select class="form-control form-control-sm" name="net_payment" id="net_payment">
                                            <option value="" selected>None</option>
                                            <option value="Net 7" {{ $invoice->net_payment == 'Net 7' ? 'selected' : '' }}>Net 7</option>
                                            <option value="Net 15" {{ $invoice->net_payment == 'Net 15' ? 'selected' : '' }}>Net 15</option>
                                            <option value="Net 23" {{ $invoice->net_payment == 'Net 23' ? 'selected' : '' }}>Net 23</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group m-0">
                                            <label class="col-form-label-sm">Due Date</label>
                                            <div class='input-group date' id='datetimepicker5'>
                                                <input type='datetime-local' class="form-control form-control-sm" name="due_date" value="{{ $invoice->due_date }}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $type='Invoice Notes' @endphp
                                <x-add-notes :type="$type"  :note="$invoice_note"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote_item"></x-inventory>
                        <br>
                        {{-- Schedule-Out Details --}}
                        <x-schedule-out :checkout="$checkout"></x-schedule-out>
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
                    <a href="{{ route('invoice.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white me-2">Close</a>
                    <button type="submit" onclick="submitForm(event, '')" class="btn bg-gradient-dark me-2 click-once">Save</button>
                    <div id="more-action-dropdown" class="dropup show">
                        <button class="btn bg-gradient-faded-primary text-white" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">SAVE and... </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Save and..</span>
                            <button onclick="submitForm(event, 'send-to-customer')" id="send-to-customer-btn" class="dropdown-item">
                                <i class="fas fa-paper-plane text-xs text-primary"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Send to Customer</span>
                            </button>
                            <button onclick="javascript:window.open('{{ route('invoice.preview_pdf', $invoice) }}', '_blank');" id="send-to-customer-btn" class="dropdown-item">
                                <i class="fas fa-paper-plane text-xs text-primary"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Preview</span>
                            </button>
                        </div>
                    </div>
                    <div @if(app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value) data-bs-toggle="tooltip" data-bs-placement="top" title="{{ is_null(app('register')) ? 'No Register' :  (app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'Register Closed' : '') }}" @endif>
                        <button type="button" onclick="submitForm(event, 'payment')" class="btn bg-gradient-faded-primary {{ app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'text-dark disabled' : 'text-white' }} ms-2"><i class="fas fa-money-bill-alt text-xs me-1"></i>Billing</button>
                    </div>
                    <button type="button" onclick="submitForm(event, 'checkout')" data-bs-toggle="modal" data-bs-target="#checkoutModal" class="btn bg-gradient-faded-primary ms-2 text-white"><i class="fas fa-money-bill-alt text-xs me-1"></i>Checkout</button>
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
    <x-checkout :ticket="$ticket"></x-checkout>
    <x-billing :ticket="$ticket"></x-billing>
    <x-printer></x-printer>
    <script>
        $('#net_payment').change(function() {
            var netValue = $(this).val();
            if (netValue) {
                // Extract the number of days from the selected option
                var daysToAdd = parseInt(netValue.split(' ')[1], 10);

                // Calculate the new due date
                var currentDate = new Date();
                currentDate.setDate(currentDate.getDate() + daysToAdd);

                // Format the date in "YYYY-MM-DD" format for the datetime-local input
                var formattedDate = currentDate.toISOString().substring(0, 10);

                // Format the current time in "HH:MM" format
                var hours = currentDate.getHours();
                var minutes = currentDate.getMinutes();
                var formattedTime = (hours < 10 ? '0' + hours : hours) + ':' + (minutes < 10 ? '0' + minutes : minutes);

                // Set the due date input value with the same current time
                $("input[name='due_date']").val(formattedDate + "T" + formattedTime);
            } else {
                // If "None" is selected, clear the due date input
                $("input[name='due_date']").val('');
            }
        });

        @if(isset($customer))
        getCustomerHistory('{{ $customer->id }}');
        $('#editCustomerAction').removeClass('d-none');
        @endif
        @if(isset($fault_item))
        $('#editFaultItemAction').removeClass('d-none');
        @endif

        $("#submit-btn").on("click", function(e) {
            e.preventDefault();
            storeRequestAJAX();
        });

        function submitForm(e, actionType){
            e.preventDefault();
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

            var itemAttributes = {};
            $('.other_attribute').each(function() {
                var input = $(this);
                var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                itemAttributes[label] = input.val(); // Get the value of the input field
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
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('notes', JSON.stringify(notes));
                formData.append('link_notes', link_notes);
                formData.append('quote', JSON.stringify(quoteData()));
                attachments_dropzone.files.forEach(function(file) {
                    formData.append('c-attachments[]', file, file.name);
                });
                $.ajax({
                    type: 'POST',
                    url: '{{ route('invoice.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function (xhr) {
                        showSuccess();
                        $("#submit-btn").html("Update");
                        if('payment' === actionType){
                            appendPaymentInfo(xhr);
                            openNav();
                            return;
                        }
                        if(actionType === 'checkout'){
                            let balance = xhr.balance_amount;
                            if(parseFloat(balance) > 0){
                                $('#due-payments-alert').removeClass('d-none').html(`
                                       <h3 class="text-danger font-weight-bold">Due Payment $${balance}</h3>
                                                <p class="text-dark text-sm">Clear the payment through the billing and then close this ticket.</p>
                               `);
                                $('#close-ticket').addClass('disabled text-dark').removeClass('text-white');
                            }else{
                                $('#due-payments-alert').empty().addClass('d-none');
                                $('#close-ticket').removeClass('disabled text-dark').addClass('text-white');
                            }
                            return;
                        }
                        window.location.reload();
                    },

                    error: function (xhr, status, error) {
                        showError();
                        // $("#loadProgressSpinner").modal('hide');
                        if (xhr.status === 422) {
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
