@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('work-order.index') }}';"><b>Work Order</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Create</b></li>
@endsection
@section('page-content')
    @php
        $step = "checkedin";
       $ticket = null;
       $fault_item =  null;
       $quote = null;
       $notes = null;
       $attachments = null;
       $logs = null;
       $showQuote = false;
    if (isset($workOrder)){
       $ticket = $workOrder->ticket->first();
       $customer = isset($ticket) ? $ticket->customer->first() : $workOrder->customer;
       $fault_item =  isset($ticket) ? $ticket->fault_item->first() : $workOrder->fault_item;
       $showQuote = isset($ticket) ? !!$ticket->quote->first() : isset($workOrder->quote);
       $quote = isset($ticket) ? $ticket->quote->first() : $workOrder->quote;
       $notes =  isset($ticket) ? $ticket->notes : null;
       $attachments =  isset($ticket) ? $ticket->attachments : null;
       $logs = isset($ticket) ? $ticket->logs : null;
    }
    @endphp
    <x-process-timeline :phase="'work_order'" :ticket="null"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-order-form" id="work-order-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
        @csrf
        @if(isset($workOrder))
            <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
            <input type="hidden" name="fault_item_id" value="{{ $fault_item->id }}">
            <input type="hidden" name="ticket_id" value="{{ isset($ticket) ?  $ticket->id : '' }}">
        @endif
        <input type="hidden" name="status" value="ready">
        <x-ticket-info-section :ticket="$ticket" :phase="'work_order'"></x-ticket-info-section>
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-12">
                        <x-ticket-customer-info-section :ticket="$ticket"></x-ticket-customer-info-section>
                    </div>
                </div>
                <br>
                {{-- Item Details --}}
                <x-item-details :faultItem="$fault_item"></x-item-details>
                <div class="row">
                    <div class="col-12">
                        @php
                            $showQuote = isset($ticket) && !!$ticket->quote->first();
                            $quote = isset($ticket) ? $ticket->quote->first() : null;
                            $payment = isset($ticket) ? $ticket->payment->last() : null;
                        @endphp
                        {{-- WorkOrder Details --}}
                        <div class="card">
                            <div class="card-header border-bottom d-flex justify-content-between">
                                <b>Post Work Details</b>
                                <div class="d-flex">
                                    <x-stopwatch :model="null"></x-stopwatch>
                                    <div class="form-check ms-4">
                                        <input class="form-check-input" id="mark-as-completed" type="checkbox"
                                               name="completed">
                                        <span class="text-dark font-weight-bold">Mark as Completed</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <label class="col-form-label-sm"> Condition Checklist</label><br>
                                <x-checklist :checklist="null" :type="null"></x-checklist>
                                <br>
                                <x-checklist-images-form :images="null"></x-checklist-images-form>
                                <label id="notes-attachment-label" class="col-form-label-sm mt-2 float-end">
                                    <a onclick="showNotesSection('#notes-attachment-label', '#notes-attachment-input-section')"><u>+
                                            WorkOrder Notes</u></a>
                                </label>
                            </div>
                        </div>
                        {{-- Add Notes --}}
                        <div class="card d-none mt-4" id="notes-attachment-input-section">
                            <div class="card-body">
                                @php $type='WorkOrder Notes' @endphp
                                <x-add-notes :type="$type" :note="null"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote" :quote="$quote" :payment="$payment"></x-inventory>
                        <br>
                        {{-- Schedule-Out Details --}}
                        <x-schedule-out :checkout="null"></x-schedule-out>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                {{-- Internal Timelines, Notes and Attachments SECTION--}}
                <x-notes-and-attachment :logs="$logs" :notes="$notes"
                                        :attachments="$attachments" :ticket="$ticket"></x-notes-and-attachment>
            </div>
        </div>
        <br>
        <div class="row w-100 m-0">
            <div class="col-lg-8 col-sm-12">
                <div class="text-end d-flex justify-content-end">
                    <a href="{{ route('work-order.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white">Cancel</a>
                    <button type="button" onclick="submitForm(event, '')" id="submit-btn" class="btn bg-gradient-dark ms-2 click-once">Save</button>
                    <div id="more-action-dropdown" class="dropup show ms-2">
                        <button class="btn bg-gradient-faded-primary text-dark disabled" href="#" role="button" id="MoreActionMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-1">Save And </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="MoreActionMenuLink">
                            <a id="checkout-btn" onclick="submitForm(event, 'move-to-checkout')" class="dropdown-item checkout click-once">
                                <i class="fas fa-share-square text-xs text-primary"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Move to Checkout</span>
                            </a>
                            <a id="checkout-btn" onclick="submitForm(event, 'start-checkout')" class="dropdown-item checkout click-once">
                                <i class="fas fa-share-square text-xs text-primary"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Checkout Now</span>
                            </a>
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
    <x-billing :ticket="$ticket"></x-billing>
    <x-printer></x-printer>
    <script>
        var checklist_images_dropzone;
        $(document).ready(function () {
            (function () {
                $('#checklist_images_form_section').wrap('<form method="post" action="{{ route("attachment.store") }}" enctype="multipart/form-data" id="checklist_images_form" class="dropzone"></form>');
            })();

            Dropzone.autoDiscover = false;
            checklist_images_dropzone = new Dropzone("#checklist_images_form", {
                thumbnailWidth: 200,
                maxFilesize:5,
                parallelUploads: 25,
                maxFiles: 25,
                autoProcessQueue: false,
                uploadMultiple: true,
                addRemoveLinks: true,
                acceptedFiles:".jpeg, .jpg, .png, .pdf, .docx",
                previewTemplate: document.getElementById('custom-preview').innerHTML,
                init: function() {
                    this.on("addedfile", function(file) {
                        // Check if the file is an image and has a preview element.
                        if (file.type.startsWith('image/') && file.previewElement) {
                            file.previewElement.addEventListener("click", function(e) {
                                e.preventDefault();
                                var assetPath = "{{ asset('files/') }}"; // Get the asset path from Laravel
                                var fileUrl = assetPath + '/' + file.name
                                // Set the src of the image in the modal and show the modal
                                $('#main-image').attr('src', fileUrl);
                                $('#imagePreviewModal').modal('show');
                            });
                        }
                    });
                }
            });
            checklist_images_dropzone.on("thumbnail", function(file, dataUrl) {
                file.dataURL = dataUrl;
            });
        });

        function assignTeam(label, section) {
            $(section).removeClass('d-none');
            $(label).addClass('d-none');
        }
        function showNotesSection(){
            $('#notes-attachment-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
        }

        function submitForm(e, actionType) {
            e.preventDefault();
            if($('#mark-as-completed').is(':checked')){
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }
            }
            if ($('#item_details').hasClass('d-none') || $('#customer_details').hasClass('d-none')) {
                if($('#item_details').hasClass('d-none')) $('#item-error').removeClass('d-none');
                if($('#customer_details').hasClass('d-none')) $('#customer-error').removeClass('d-none');
                showError();
                window.scroll(0,0);
                return;
            }
            var notes = [];
            $("input[class='c-note']").map(function (){
                notes.push($(this).val());
            });

            var link_notes = [];
            $("#link-notes input[type='checkbox']:checked").map(function (){
                link_notes.push($(this).val())
            });

            var checklist = [];
            $(".checklist-row").map(function (){
                let id = $(this).attr('id');
                let checklist_data = $('#'+id+'-text').text();
                let checklist_users = [];
                $('#checklist-actions-'+id.split('-')[2]).children('div').children().each(function (el){
                    let label = $(this).attr('aria-label');
                    if(label !== undefined){
                        checklist_users.push(label)
                    }
                });
                // let checklist_user_prefix = (checklist_user !== undefined) ? checklist_user.split('@')[0].split(" ")[0][0]+checklist_user.split('@')[0].split(" ")[1][0] : '';
                let checklist_status =  $('#checklist-status-'+id.split('-')[2]).val();
                let checklist_issue =  $('#checklist-input-'+id.split('-')[2]).val();
                let checklist_service =  $('#checklist-service-'+id.split('-')[2]).val();
                let _checklist  = {
                    'name' : checklist_data,
                    'user' : (checklist_users === undefined) ? null : checklist_users,
                    'status' : (checklist_status === undefined) ? null : checklist_status,
                    'issue' : (checklist_issue === undefined) ? null : checklist_issue,
                    'service' : (checklist_service === undefined) ? null : checklist_service,
                }
                checklist.push(_checklist);
            });

            var itemAttributes = {};
            $('.other_attribute').each(function() {
                var input = $(this);
                var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                itemAttributes[label] = input.val(); // Get the value of the input field
            });

            if ($("#work-order-form").valid()) {
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }

                let timer = getCurrentTimer();

                var form = document.forms.namedItem("work-order-form");
                var formData = new FormData(form);
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('notes', JSON.stringify(notes));
                formData.append('quote', JSON.stringify(quoteData()));
                formData.append('completed', $('#mark-as-completed').is(':checked'));
                formData.append('pre_checklist', JSON.stringify(checklist));
                formData.append('timer_status', timer.status);
                formData.append('timer', timer.time);
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                checklist_images_dropzone.files.forEach(function(file, index) {
                    formData.append('checklist_files[]', file, file.name);
                });
                attachments_dropzone.files.forEach(function(file) {
                    formData.append('c-attachments[]', file, file.name);
                });
                $.ajax({
                    type: 'POST',
                    url: '{{ route('work-order.store') }}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        showSuccess();
                        if (actionType === 'start-checkout') {
                            window.location.href = '/admin/start/checkout/'+xhr.ticket.id;
                        }else if (actionType === 'move-to-checkout') {
                            window.location.href = '{{ route('work-order.index') }}';
                        }else {
                            window.location.href = '{{ route('work-order.index') }}'+'/'+xhr.data.id+'/edit?';
                        }                    },
                    error: function (xhr) {
                        showError();
                        // $("#loadProgressSpinner").modal('hide');
                        if (xhr.status == 422) {
                            let keys = Object.keys(xhr.responseJSON['errors']);
                            if (jQuery.inArray("category_id", keys) !== -1) {
                                $('#category-error').removeClass('d-none');
                                window.scrollTo(0, 0);
                            } else {
                                $('#category-error').addClass('d-none');
                            }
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

        $('#mark-as-completed').on('change', function (){
            if ($('#mark-as-completed').is(':checked')) {
                watchStop();
                $('.timer-action-btn ').addClass('point-event-none');
                $('#MoreActionMenuLink').removeClass('text-dark disabled').addClass('text-white');
            } else {
                $('.timer-action-btn ').removeClass('point-event-none');
                $('#MoreActionMenuLink').addClass('text-dark disabled').removeClass('text-white');
            }
        });
    </script>
@endsection
