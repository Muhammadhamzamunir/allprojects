@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('checkin.index') }}';"><b>Checkin</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    @php
        $step = "checkedin";
       $ticket = $checkin?->ticket->first();
       $customer = $ticket?->customer->first();
       $fault_item =  $ticket?->fault_item->first();
       $assessment = $ticket?->diagnostics->first();
       $checkin = $ticket?->checkin->first();
       $notes = $ticket?->notes;
       $checkin_note = $checkin->note;
       $attachments = $ticket?->attachments;
       $checklist_images = $attachments->where('type', 'checkin_attachment')->toArray();
       $attachments = $attachments->whereNotIn('type', 'checkin_attachment');
       $logs = $ticket?->logs;
       $payment = $ticket?->payment()->first();
       $redirect = isset($redirect) ? $redirect : null;
    @endphp
    <x-process-timeline :phase="'checkin'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="checkin" id="checkin-form" onsubmit="event.preventDefault();" method="post" role="form" enctype="multipart/form-data">
        @csrf
        @if(isset($checkin))
            <input type="hidden" name="checkin_id" value="{{ $checkin->id }}">
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
        @endif
        <input type="hidden" name="status" value="{{ isset($checkin) ? $checkin->status : 'Checked-In' }}">
        <input type="hidden" name="fault_item_id" value="{{ $fault_item?->id }}">
        {{-- Ticket Info Section--}}
        <x-ticket-info-section :ticket="$ticket" :phase="'checkin'"></x-ticket-info-section>
        {{-- Main Body--}}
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
                        {{-- Checkin Details --}}
                        <div class="card">
                            <div class="card-header border-bottom d-flex flex-wrap justify-content-between">
                                <span class="opacity-7 font-weight-bolder text-sm mb-1">Checkin Details</span>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-3">
                                        <label class="col-form-label-sm">Checkin Method</label>
                                        <select class="form-control form-control-sm" name="checkin_type" id="checkin_type" autocomplete="off">
                                            <option disabled>Choose Type</option>
                                            <option value="walkin" {{ $checkin?->checkin_type == 'walkin' ? 'selected': '' }}>{{ ucfirst('walkin') }}</option>
                                            <option value="mailin" {{  $checkin?->checkin_type == 'mailin' ? 'selected': '' }}>{{ ucfirst('mailin') }}</option>
                                            <option value="online" {{  $checkin?->checkin_type == 'online' ? 'selected': '' }}>{{ ucfirst('online') }}</option>
                                            <option value="scheduled" {{ $checkin?->checkin_type == 'scheduled' ? 'selected': '' }}>{{ ucfirst('scheduled') }}</option>
                                            <option value="onsite" {{  $checkin?->checkin_type == 'onsite' ? 'selected': '' }}>{{ ucfirst('onsite') }}</option>
                                            <option value="remote" {{  $checkin?->checkin_type == 'remote' ? 'selected': '' }}>{{ ucfirst('remote') }}</option>
                                            <option value="pickup" {{ $checkin?->checkin_type == 'pickup' ? 'selected': '' }}>{{ ucfirst('pickup') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <label class="col-form-label-sm">Priority</label>
                                        <select class="form-control form-control-sm border-right-corner c-input" name="priority" id="priority"  autocomplete="off">
                                            <option value="not set" selected>Not Set</option>
                                            <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>{{ ucfirst('low') }}</option>
                                            <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>{{ ucfirst('medium') }}</option>
                                            <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>{{ ucfirst('high') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group m-0">
                                            <label class="col-form-label-sm">Due Date</label>
                                            <div class="input-group date" id='datetimepicker5'>
                                                <input type="datetime-local" class="form-control form-control-sm" name="due_date" value="{{ $ticket->due_date }}"  autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                    <x-search-customer></x-search-customer>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="require_diagnostics" {{ isset($checkin) && $checkin->status  == \App\Enums\CheckinStatusEnum::REQUIRE_DIAGNOSTICS->value ? 'checked disabled' : '' }} >
                                            <label class="col-form-label-sm">Require Diagnostics</label>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                @php
                                  $checklists = json_decode($ticket->pre_checklist);
                                  $type = $ticket->checklist_type;
                                @endphp
                                <div class="row">
                                    <div class="col-12">
                                        <div class="accordion" id="accordionExample">
                                            <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                                <label class="col-form-label-sm m-0"> Pre Checklist</label>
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
                                @php $type='Checkin Notes' @endphp
                                <x-add-notes :type="$type" :note="$checkin_note"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        @php
                            $showQuote = !is_null($ticket->quote->first());
                            $quote =  $ticket->quote->first();
                            $payment = $ticket->payment->last();
                            $checkout = $ticket->checkout->last();
                        @endphp
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote" :payment="$payment"></x-inventory>
                        <br>
                        {{-- Schedule-Out Details --}}
                        <x-schedule-out :checkout="$checkout"></x-schedule-out>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                {{-- Internal Timelines, Notes and Attachments SECTION --}}
                <x-notes-and-attachment :logs="$logs" :notes="$notes" :attachments="$attachments" :ticket="$ticket"></x-notes-and-attachment>
            </div>
        </div>
        <br>
        <div class="row w-100 m-0">
            <div class="col-lg-8 col-sm-12">
                <div class="text-end d-flex justify-content-end">
                    <a data-bs-toggle="modal" data-bs-target="#paymentModal" class="btn bg-gradient-faded-dark text-white">Close</a>
                    <button type="button" onclick="submitForm(event)" class="btn bg-gradient-dark ms-2 click-once">Save</button>
                    <div class="dropup show ms-2">
                        <button class="btn bg-gradient-faded-primary completed-dependent text-white" role="button" id="MoreActionMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-1">Save And</span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="MoreActionMenuLink">
                            <button id="move-to-quote-btn" onclick="submitForm(event, 'start-diagnostics')" class="dropdown-item click-once">
                                <i class="fas fa-file-invoice-dollar text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Start Diagnostics</span>
                            </button>
                            <button id="move-to-quote-btn" onclick="submitForm(event, 'create-quote')" class="dropdown-item click-once">
                                <i class="fas fa-file-invoice-dollar text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Generate Quote</span>
                            </button>
                            <button id="move-to-workorder-btn" onclick="submitForm(event, 'move-to-workorder')" class="dropdown-item click-once">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Move to WorkOrder</span>
                            </button>
                            <button id="start-workorder-btn" onclick="submitForm(event, 'start-workorder')" class="dropdown-item click-once ">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Start WorkOrder</span>
                            </button>
                        </div>
                    </div>
                    <div @if(app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value) data-bs-toggle="tooltip" data-bs-placement="top" title="{{ is_null(app('register')) ? 'No Register' :  (app('register')?->status == "close" ? 'Register Closed' : '') }}" @endif>
                        <button type="button" onclick="submitForm(event, 'payment')" class="btn bg-gradient-faded-primary ms-2 click-once {{ app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'text-dark disabled' : 'text-white' }}"><i class="fas fa-money-bill-alt text-xs me-1"></i>Billing</button>
                    </div>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#checkoutModal" class="btn bg-gradient-faded-primary ms-2 click-once text-white"><i class="fas fa-money-bill-alt text-xs me-1"></i>Checkout</button>
                </div>
            </div>
        </div>
    </form>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <x-checkout :ticket="$ticket"></x-checkout>
    <x-billing :ticket="$ticket"></x-billing>
    <x-printer></x-printer>
    <script>
        $(document).ready(function(){
            let timer = '{{ request()->has('timer_action') }}';
            if (performance.navigation.type != performance.navigation.TYPE_RELOAD && timer == 1) {
                watchStart('{{ route('checkin.update', $checkin->id) }}');
            }
            calculateTotal();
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
        @if(isset($customer))
            getCustomerHistory('{{ $customer->id }}');
        @endif

        // checkNeedToOrderItem();
        function createReceipt(e){
            e.preventDefault();
            $('.fixed-plugin').addClass('show');
        }
        function submitForm(e, actionType){
            e.preventDefault();
            if ($('#customer_details').hasClass('d-none')) {
                if($('#customer_details').hasClass('d-none')) $('#customer-error').removeClass('d-none');
                showError();
                window.scroll(0,0);
                return;
            }

            var notes = [];
            $("input[class='c-note']").map(function () {
                console.log($(this).val());
                notes.push($(this).val());
            });

            var link_notes = [];
            $("#link-notes input[type='checkbox']:checked").map(function () {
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
                    'user' : (checklist_users == undefined) ? null : checklist_users,
                    'status' : (checklist_status == undefined) ? null : checklist_status,
                    'issue' : (checklist_issue == undefined) ? null : checklist_issue,
                    'service' : (checklist_service == undefined) ? null : checklist_service,
                }
                checklist.push(_checklist);
            });

            var itemAttributes = {};
            $('.other_attribute').each(function() {
                var input = $(this);
                var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                itemAttributes[label] = input.val(); // Get the value of the input field
            });

            if ($("#checkin-form").valid()) {
                var form = document.forms.namedItem("checkin");
                var formData = new FormData(form);
                formData.append('customer_id', $('#c-id').val());
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('completed', $('#mark-as-completed').is(':checked'));
                formData.append('checkin_type', $('#checkin_type').find(":selected").val());
                formData.append('checklist_type', $('#device_type').val());
                formData.append('item_warranty', $('#item_warranty').is(':checked'));
                formData.append('assessment_required', $('#advanced_diagnostics_input').is(':checked'));
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                formData.append('notes', JSON.stringify(notes));
                formData.append('pre_checklist', JSON.stringify(checklist));
                formData.append('quote', JSON.stringify(quoteData()));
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
                    url: '{{ route('checkin.store') }}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        showSuccess();
                        checklist_images_dropzone.removeAllFiles(true);
                        $("#submit-btn").html("Update");
                        if('payment' === actionType){
                            $('#ticket_id').val(xhr.ticket_id);
                            $('#checkin_id').val(xhr.checkin_id);
                            appendPaymentInfo(xhr);
                            openNav();
                        }else{
                            if(actionType === undefined){
                                window.location.reload();
                            }else{
                                window.location.href = getRedirectLocation(actionType, xhr);
                            }
                        }
                       },
                    error: function (xhr) {
                        showError();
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
                            if (jQuery.inArray("item_description", keys) !== -1) {
                                $('#item-error').removeClass('d-none');
                                window.scrollTo(0, 0);
                            } else {
                                $('#item-error').addClass('d-none');
                            }
                        }
                    }
                });
            }
        }
        function getRedirectLocation(actionType, xhr){
            switch (actionType){
                case 'move-to-workorder':
                    return  '{{ $redirect }}' === 'tickets' ? '{{ route('tickets.index') }}' : '{{ route('checkin.index') }}'
                case 'start-workorder':
                    url = '{{ route('work-order.index') }}/'+xhr.workOrder.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                case 'create-quote':
                    url = '{{ route('quote.index') }}/'+xhr.quote.id+'/edit?'
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                case 'start-diagnostics':
                    url = '{{ route('diagnostics.index') }}/'+xhr.diagnostics.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                {{--case 'start-diagnostics':--}}
                {{--    return '{{ route('checkin.index') }}/'+xhr.checkin.id+'/edit?timer_action=start';--}}
            }
        }

        $('#mark-as-completed').on('change', function () {
            if ($('#mark-as-completed').is(':checked')) {
                watchStop();
                $('.timer-action-btn ').addClass('point-event-none');
                $('.completed-dependent').removeClass('text-dark disabled').addClass('text-white');
            } else {
                $('.timer-action-btn ').removeClass('point-event-none');
                $('.completed-dependent').removeClass('text-white').addClass('text-dark disabled');
                $('#QuoteMenuLink').removeClass('text-white').addClass('text-dark disabled');
            }
        });

    </script>
@endsection
