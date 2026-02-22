@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"
        onclick="javascript:window.location='{{ route('diagnostics.index') }}';"><b>Diagnostics</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    @php
        $step = "checkedin";
        $ticket = $diagnostic->ticket->first();
        $customer = $ticket->customer->first();
        $fault_item = $ticket->fault_item->first();
        $diagnostic = $ticket->diagnostics->first();
        $checkin_note = $diagnostic->note;
        $customer_quote = $ticket->customer_quote->first();
        $showQuote = isset($diagnostic) && !!$ticket->quote->first();
        $quote = isset($diagnostic) ? $ticket->quote->first() : null;
        $notes = $ticket->notes;
        $attachments = $ticket->attachments;
        $checklist_images = $attachments->where('type', 'diagnostics_attachment')->toArray();
        $attachments = $attachments->whereNotIn('type', 'diagnostics_attachment');
        $logs = $ticket->logs;
    @endphp
    <x-process-timeline :phase="'diagnostics'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="assessment" id="assessment-form" onsubmit="event.preventDefault();" method="post" role="form text-left"
          enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="fault_item_id" value="{{ $fault_item->id }}">
        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
        <input type="hidden" name="assessment_id" value="{{ $diagnostic?->id }}">
        <input type="hidden" name="customer_quote_id" value="{{ isset($customer_quote) ? $customer_quote->id : '' }}">
        {{-- Ticket Info Section--}}
        <x-ticket-info-section :ticket="$ticket" :phase="'diagnostics'"></x-ticket-info-section>
        <div class="row">
            <div class="col-lg-8">
                {{-- Customer and Item Info Section--}}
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
                        {{-- Diagnostics Details --}}
                        <div class="card">
                            <div class="card-header border-bottom d-flex flex-wrap justify-content-between">
                                <b>Diagnostic Details</b>
                                <div class="d-flex flex-wrap align-items-center">
                                    <x-stopwatch :model="$diagnostic"></x-stopwatch>
                                    <div class="form-check ms-lg-4">
                                        <input class="form-check-input" id="mark-as-completed" type="checkbox"
                                               name="completed" {{ $diagnostic->status == 'completed' ? 'checked disabled' : '' }}>
                                        <span class="text-dark font-weight-bold">Mark as Completed</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row d-flex justify-content-between">
                                    <div class="col-12">
                                        @php
                                            $checklists = empty(json_decode($ticket->pre_checklist)) ? [] : json_decode($ticket->pre_checklist);
                                            $type = $ticket->checklist_type;
                                        @endphp
                                        <div class="accordion" id="accordionExample">
                                            <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                                <label class="col-form-label-sm m-0"> Pre Condition Checklist</label>
                                                <i class="fas fa-chevron-circle-up cursor-pointer pre-checklist-collapse-action" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"></i>
                                            </div>
                                            <div class="px-2 py-0 c-border-dashed">
                                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                                    <x-checklist :checklist="$checklists"  :type="$type"></x-checklist>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <x-checklist-images-form :images="$checklist_images"></x-checklist-images-form>
                                @php $type='Diagnostics Notes' @endphp
                                <x-add-notes :type="$type" :note="$checkin_note"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        @php
                            $showQuote = isset($ticket) && !!$ticket->quote->first();
                            $quote = $ticket->quote->first();
                            $payment = $ticket->payment->last();
                        @endphp
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote" :payment="$payment"></x-inventory>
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
                    <a href="{{ route('diagnostics.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white zoo">Close</a>
                    <button type="button" onclick="submitForm(event, '')" class="btn bg-gradient-dark ms-2 click-once">Save</button>
                    <div id="more-action-dropdown" class="dropup show ms-2">
                        <button class="btn bg-gradient-faded-primary completed-dependent text-dark {{ $diagnostic->status == 'completed' ? 'text-white' : 'text-dark disabled' }}" href="#" role="button"
                                id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">Save And </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <button id="move-to-quote-btn" onclick="submitForm(event, 'create-quote')" class="dropdown-item click-once">
                                <i class="fas fa-file-invoice-dollar text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Generate Quote</span>
                            </button>
                            <button id="move-to-workorder-btn" onclick="submitForm(event, 'move-to-workorder')"
                                    class="dropdown-item click-once">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Move to WorkOrder</span>
                            </button>
                            <button id="start-workorder-btn" onclick="submitForm(event, 'start-workorder')"
                                    class="dropdown-item click-once">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Start WorkOrder</span>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="submitForm(event, 'payment')" class="btn bg-gradient-faded-primary text-dark disabled ms-2 completed-dependent"><i class="fas fa-money-bill-alt text-xs me-1"></i>Billing</button>
                </div>
            </div>
        </div>
    </form>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <x-billing :ticket="$ticket"></x-billing>
    <x-printer></x-printer>
    <script>
        $(document).ready(function () {
            let timer = '{{ request()->has('timer_action') }}';
            if (performance.navigation.type != performance.navigation.TYPE_RELOAD && timer == 1) {
                watchStart('{{ route('diagnostics.update', $diagnostic->id) }}');
            }
        });
        var checklist_images_dropzone;
        var checklistImages = Object.values(@json($checklist_images));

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
                    var dz = this;
                    checklistImages.forEach(function(image) {
                        var file = JSON.parse(image.metadata);
                        var path = '{{ asset('files/') }}/'+ file.file_name;
                        var mockFile = { name: image.id, status: Dropzone.ADDED, accepted: true };
                        dz.files.push(mockFile); // Add the file to the files array
                        dz.emit("addedfile", mockFile);
                        dz.emit("thumbnail", mockFile, path);
                        dz.emit("complete", mockFile);

                        var existingFilePreview = mockFile.previewElement;
                        var imageElement = existingFilePreview.querySelector('.dz-image img');
                        if(imageElement) {
                            imageElement.style.width = '100%';
                            imageElement.style.height = '100%';
                            imageElement.style.objectFit = 'contain';
                        }
                    });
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
        function changePinnedStopwatch() {
            if ($('.assessment-timer-section').hasClass('d-none')) {
                $('.assessment-timer-section').removeClass('d-none');
                localStorage.setItem('pinSection', true);
                $("#pinAssessmentStopwatchAction").addClass('text-danger');
            } else {
                $('.assessment-timer-section').addClass('d-none');
                localStorage.setItem('pinSection', false);
                $("#pinAssessmentStopwatchAction").removeClass('text-danger');
            }
        }

        function submitForm(e, actionType) {
            e.preventDefault();
            var notes = [];
            $("input[class='c-note']").map(function () {
                notes.push($(this).val());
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
            let payment =   $('#payment-value').text().trim().replace('$', '');
            let total = $('#balance-value').text().trim().replace('$', '');
            let balance = total - payment;

            if ($("#assessment-form").valid()) {
                var form = document.forms.namedItem("assessment");
                var formData = new FormData(form);
                formData.append('save_next_action', actionType !== "" ? actionType : 'none');
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('notes', JSON.stringify(notes));
                formData.append('pre_checklist', JSON.stringify(checklist));
                formData.append('checklist_type', $('#device_type').val());
                formData.append('completed', $('#mark-as-completed').is(':checked'));
                formData.append('quote', JSON.stringify(quoteData()));
                formData.append('payment', payment);
                formData.append('balance', balance);
                checklist_images_dropzone.files.forEach(function(file) {
                    if (file instanceof Blob) {
                        formData.append('checklist_files[]', file, file.name);
                    } else {
                        formData.append('prev_checklist_files[]', file.name);
                    }
                });
                attachments_dropzone.files.forEach(function(file) {
                    formData.append('c-attachments[]', file, file.name);
                });
                $.ajax({
                    type: 'POST',
                    url: '{{ route('diagnostics.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    beforeSend: function () {
                        setTimeout($('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        checklist_images_dropzone.removeAllFiles(true);
                        if(actionType === ""){
                            window.location.reload();
                        }else if(actionType === 'payment'){
                            $('#total-value').text(formatCurrency(xhr.total));
                            $('#receipt_subtotal').text(formatCurrency(xhr.subtotal));
                            $('#receipt_discount').text(formatCurrency(xhr.discount));
                            $('#receipt_tax').text(formatCurrency(xhr.tax));
                            let balance = xhr.balance_amount;
                            if(balance < 0){
                                $('#balance-value').addClass('text-danger').removeClass('text-secondary');
                                balance = balance*-1;
                            }else{
                                $('#balance-value').removeClass('text-danger').addClass('text-secondary');
                            }
                            $('#balance-value').text(formatCurrency(balance));
                            $('#payment_type_select').val(xhr.billing_type);
                            openNav();
                            $('#loaderModal').modal('hide');
                        }else{
                            window.location.href = getRedirectLocation(actionType, xhr);
                        }
                    },
                    error: function (xhr, status, error) {
                        if (xhr.status === 422) {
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
                        showError();
                    }
                });
            }
        }

        function getRedirectLocation(actionType, xhr) {
            switch (actionType) {
                case 'move-to-workorder': case 'create-quote':
                    return  '{{ $redirect }}' === 'tickets' ? '{{ route('tickets.index') }}' : '{{ route('diagnostics.index') }}'
                case 'start-workorder':
                    url = '{{ route('work-order.index') }}/'+xhr.workOrder.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'?redirect=tickets' : url;
                default:
                    return '{{ route('diagnostics.index') }}'+'/'+xhr.diagnostic.id+'/edit?';
            }
        }

        $('#mark-as-completed').on('change', function () {
            if ($('#mark-as-completed').is(':checked')) {
                watchStop();
                $('.timer-action-btn ').addClass('point-event-none');
                $('.completed-dependent').removeClass('text-dark disabled').addClass('text-white');
                console.log(checkIfInventoryEmpty());
                if(!checkIfInventoryEmpty()){
                    $('#QuoteMenuLink').removeClass('text-dark disabled').addClass('text-white');
                }
            } else {
                $('.timer-action-btn ').removeClass('point-event-none');
                $('.completed-dependent').removeClass('text-white').addClass('text-dark disabled');
                $('#QuoteMenuLink').removeClass('text-white').addClass('text-dark disabled');
            }
        });

        function checkIfInventoryEmpty(){
            $("#inventory-table-body tr").each(function(){
                if($(this).hasClass('data-row')){
                    return false;
                }else{
                    return true;
                }
            });
        }

        function addAssessmentNote(event, element, type) {
            var keycode = (event.keyCode ? event.keyCode : event.which);
            if (keycode == '13' || keycode == '9') {
                attachNote(type, $(element).val())
                $(element).val("");
            }
        }

        function attachNote(type, text) {
            $('#assessment-notes-section').append($(`<div class="noteBoxes type4 me-1 w-sm-100 w-md-100 w-lg-100">
         <b class="tag ms-1 me-2 bg-gradient-primary">` + type + ` </b>
            <span>` + text + ` | <b>` + getCurrentUser() + `</b> at
                    ` + getCurrentTime() + `</span>
                <input type="hidden" class="c-note" id="notes" value="` + type + `|` + getCurrentUser() + `|` + getCurrentTime() + `|` + text + `">
            </div>`));
        }
    </script>
@endsection
