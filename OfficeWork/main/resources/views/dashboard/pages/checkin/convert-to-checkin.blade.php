@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('checkin.index') }}';"><b>Checkin</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Convert</b></li>
@endsection
@section('page-content')
    @php
        $step = "checkedin";
        $workRequest = $ticket->work_request->first();
        $checkin = $ticket->checkin->first();
        $quote = $ticket->quote->first();
        $customer = $ticket->customer->firstOrFail();
        $fault_item =  $ticket?->fault_item->first();
        $assessment = isset($workRequest) ? $workRequest->ticket->first()->diagnostics->first() : null;
        $notes =  isset($workRequest) ? $ticket->notes : null;
        $attachments =  isset($workRequest) ? $ticket->attachments : null;
        $logs =  isset($workRequest) ? $ticket->logs : null;
        $redirect = isset($redirect) ? $redirect : null;
    @endphp
    <x-process-timeline :phase="'checkin'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="checkin-form" id="checkin-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="status" value="{{ isset($checkin) ? $checkin->status : 'CheckIn' }}">
        <input type="hidden" name="checkin_id" id="checkin_id" value="{{ isset($checkin) ? $checkin->id : '' }}">
        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
        <input type="hidden" name="fault_item_id" value="{{ $fault_item?->id }}">
        {{-- Ticket Info Section--}}
        <x-ticket-info-section :ticket="$ticket" :phase="'checkin'"></x-ticket-info-section>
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
                            <div class="card-header border-bottom">
                                <span class="opacity-7 font-weight-bolder text-sm">Checkin Details</span>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-3">
                                        <label class="col-form-label-sm">Checkin Method</label>
                                        <select class="form-control form-control-sm" name="checkin_type" id="checkin_type">
                                            <option disabled>Choose Type</option>
                                            <option value="walkin" {{ ((isset($workRequest) && ($workRequest->schedule_type == 'walk-in')) || $checkin?->checkin_type == 'walkin') ? 'selected': '' }}>{{ ucfirst('walkin') }}</option>
                                            <option value="mailin" {{ ((isset($workRequest) && ($workRequest->schedule_type == 'mailin')) || $checkin?->checkin_type == 'mailin') ? 'selected': '' }}>{{ ucfirst('mailin') }}</option>
                                            <option value="online" {{  $checkin?->checkin_type == 'online' ? 'selected': '' }}>{{ ucfirst('online') }}</option>
                                            <option value="scheduled"{{ ((isset($workRequest) && ($workRequest->schedule_type == 'appointment')) || $checkin?->checkin_type == 'scheduled') ? 'selected': '' }}>{{ ucfirst('scheduled') }}</option>
                                            <option value="onsite" {{  $checkin?->checkin_type == 'onsite' ? 'selected': '' }}>{{ ucfirst('onsite') }}</option>
                                            <option value="remote" {{  $checkin?->checkin_type == 'remote' ? 'selected': '' }}>{{ ucfirst('remote') }}</option>
                                            <option value="pickup" {{ ((isset($workRequest) && ($workRequest->schedule_type == 'pickup')) || $checkin?->checkin_type == 'pickup') ? 'selected': '' }}>{{ ucfirst('pickup') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-4">
                                        <label class="col-form-label-sm">Priority</label>
                                        <select class="form-control form-control-sm border-right-corner c-input" name="priority" id="priority">
                                            <option value="not set" selected>Not Set</option>
                                            <option value="low">{{ ucfirst('low') }}</option>
                                            <option value="medium">{{ ucfirst('medium') }}</option>
                                            <option value="high">{{ ucfirst('high') }}</option>
                                        </select>
                                    </div>
{{--                                    <div class="col-lg-3 col-md-3">--}}
{{--                                        <br>--}}
{{--                                        <label class="col-form-label-sm mt-1">Pre Approval</label>--}}
{{--                                        <input type="number" min="0" class="c-input form-control form-control-sm" name="pre_approval" placeholder="$" id="pre_approval" value="{{ $quote?->total }}">--}}
{{--                                        <div class="d-flex align-items-center justify-content-end">--}}
{{--                                            <label class="col-form-label-sm">Requires Quote</label>--}}
{{--                                            <div class="form-check ms-2">--}}
{{--                                                <input name="require_quote" class="form-check-input" type="checkbox">--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    <div class="col-lg-3 col-md-3">
                                        <label class="col-form-label-sm mt-2">Due Date</label>
                                        <div class="form-group">
                                            <div class='input-group date' id='datetimepicker5'>
                                                <input type='datetime-local' class="form-control form-control-sm" name="due_date"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                @php
                                    $checklists = null;
                                    $type = null;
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
                                                    <x-checklist :checklist="$checklists" :type="$type"></x-checklist>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <x-checklist-images-form :images="null"></x-checklist-images-form>
                                @php $type='Checkin Notes' @endphp
                                <x-add-notes :type="$type" :note="null"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        @php
                            $showQuote = isset($ticket) && !!$ticket->quote->first();
                            $quote = isset($checkin) ? $ticket->quote->first() : null;
                            $payment = isset($checkin) ? $ticket->payment->last() : null;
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
                    <a href="{{ route('checkin.index') }}" id="cancel-btn" class="btn bg-gradient-faded-dark text-white">Close</a>
                    <button type="button" onclick="submitForm(event, '')" class="btn bg-gradient-dark ms-2 click-once">Save</button>
                    <div class="dropup show ms-2" id="more-action-dropdown">
                        <button class="btn bg-gradient-faded-primary text-dark disabled" href="#" role="button" id="MoreActionMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">Save and </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="MoreActionMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs">Save and </span>
                            <button id="move-to-assessment-btn" onclick="submitForm(event, 'move-to-diagnostic')" class="dropdown-item">
                                <i class="fas fa-diagnoses text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Move to Diagnostics</span>
                            </button>
                            <button id="start-assessment-btn" onclick="submitForm(event, 'start-diagnostic')" class="dropdown-item">
                                <i class="fas fa-diagnoses text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Start Diagnostics</span>
                            </button>
                            <button id="move-to-workorder-btn" onclick="submitForm(event, 'move-to-workorder')" class="dropdown-item">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Move to WorkOrder</span>
                            </button>
                            <button id="start-workorder-btn" onclick="submitForm(event, 'start-workorder')" class="dropdown-item">
                                <i class="fas fa-tools text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Start WorkOrder</span>
                            </button>
                        </div>
                    </div>
                    <div class="dropup show ms-2">
                        <button class="btn bg-gradient-faded-primary inventory-dependent text-dark disabled" href="#" role="button" id="quoteMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-1"><i class="fas fa-file-invoice-dollar text-xs me-1"></i>Quote</span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="quoteMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Send As ..</span>
                            <button onclick="submitForm(event, 'create-quote')" class="dropdown-item checkin-only-dependent click-once">
                                <i class="far fa-envelope text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Email</span>
                            </button>
                            <button onclick="submitForm(event, 'create-quote')" class="dropdown-item checkin-only-dependent click-once">
                                <i class="fas fa-sms text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Text</span>
                            </button>
                            <button onclick="submitForm(event, 'create-quote')" class="dropdown-item checkin-only-dependent click-once">
                                <i class="fab fa-whatsapp text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Whatsapp</span>
                            </button>
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">OR</span>
                            <button class="dropdown-item  checkin-only-dependent click-once">
                                <i class="fa fa-print text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Download PDF</span>
                            </button>
                            <button class="dropdown-item  checkin-only-dependent click-once">
                                <i class="fa fa-print text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Print</span>
                            </button>
                        </div>
                    </div>
                    <div @if(!is_null(app('register')) && app('register')?->status == "close") data-bs-toggle="tooltip" data-bs-placement="top" title="{{ !is_null(app('register')) && app('register')?->status == "close" ? 'Register Closed' : 'No Register' }}" @endif>
                        <button type="button" onclick="submitForm(event, 'payment')" class="btn bg-gradient-faded-primary ms-2 click-once {{ !is_null(app('register')) && app('register')?->status == "close" ? 'text-dark disabled' : 'text-white' }}"><i class="fas fa-money-bill-alt text-xs me-1"></i>Billing</button>
                    </div>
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
        var checklist_images_dropzone;
        $(document).ready(function () {
            (function () {
                $('#checklist_images_form_section').wrap('<form method="post" action="{{ route("attachment.store") }}" enctype="multipart/form-data" id="checklist_images_form" class="dropzone"></form>');
            })();

            Dropzone.autoDiscover = false;
            checklist_images_dropzone = new Dropzone("#checklist_images_form", {
                thumbnailWidth: 200,
                maxFilesize:10,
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
                                console.log(file);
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
        function assignTeam(label, section){
            $(section).removeClass('d-none');
            $(label).addClass('d-none');
        }

        @if(isset($fault_item))
            $('#editFaultItemAction').removeClass('d-none');
        @endif

        function storeRequestAJAX(actionType){
            if ($('#item_details').hasClass('d-none') || (($('#checkin_only').is(':checked') && $('#device_type').val() === null))) {
                if($('#checkin_only').is(':checked')){
                    $('#device_type').val() === null ? $('#device_type_error').removeClass('d-none') : $('#device_type_error').addClass('d-none');
                }
                // if($('#item_details').hasClass('d-none')) $('#item-error').removeClass('d-none');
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

            if ($("#checkin-form").valid()) {
                var form = document.forms.namedItem("checkin-form");
                var formData = new FormData(form);
                formData.append('customer_id', $('#c-id').val());
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('checkin_type', $('#checkin_type').find(":selected").val());
                formData.append('item_warranty', $('#item_warranty').is(':checked'));
                formData.append('checkin_only', !$('#checkin_only').is(':checked'));
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                formData.append('notes', JSON.stringify(notes));
                formData.append('link_notes', link_notes);
                formData.append('pre_checklist', JSON.stringify(checklist));
                formData.append('quote', JSON.stringify(quoteData()));
                checklist_images_dropzone.files.forEach(function(file) {
                    formData.append('checklist_files[]', file, file.name);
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
                            $('#total-value').text('$'+parseFloat(xhr.total).toFixed(2));
                            $('#receipt_subtotal').text('$'+parseFloat(xhr.subtotal).toFixed(2));
                            $('#receipt_discount').text('$'+parseFloat(xhr.discount).toFixed(2));
                            $('#receipt_tax').text('$'+parseFloat(xhr.tax).toFixed(2));
                            $('#payment-value').text('$'+parseFloat(xhr.payment_amount).toFixed(2));
                            $('#balance-value').text('$'+parseFloat(xhr.balance_amount).toFixed(2));
                            $('#payment_type_select').val(xhr.billing_type);
                            $('#ticket_id').val(xhr.ticket_id);
                            $('#checkin_id').val(xhr.checkin_id);
                            openNav();
                        }else{
                            window.location.href = getRedirectLocation(actionType, xhr);
                        }
                    },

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

        function getRedirectLocation(actionType, xhr){
            switch (actionType){
                case 'move-to-diagnostic': case 'move-to-workorder': case 'move-to-quote':
                    return  '{{ $redirect }}' === 'tickets' ? '{{ route('tickets.index') }}' : '{{ route('checkin.index') }}'
                case 'start-diagnostic':
                    url = '{{ route('diagnostics.index') }}/'+xhr.diagnostics.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                case 'start-workorder':
                    url = '{{ route('work-order.index') }}/'+xhr.workOrder.id+'/edit?timer_action=start';
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                case 'create-quote':
                    url = '{{ route('quote.index') }}/'+xhr.quote.id+'/edit?'
                    return '{{ $redirect }}' === 'tickets' ? url+'&redirect=tickets' : url;
                default:
                    return '{{ route('checkin.index') }}/'+xhr.checkin.id+'/edit?';
            }
        }

        function submitForm(e, type){
            e.preventDefault();
            storeRequestAJAX(type);
        }

        $('.input-images').imageUploader();

        $('.checkin_options').on('change', function (){
            if($('#checkin_only').is(':checked')){
                $('#MoreActionMenuLink').removeClass('text-dark disabled').addClass('text-white');
                checkNeedToOrderItem();
            }else{
                $('#MoreActionMenuLink').addClass('text-dark disabled').removeClass('text-white');
            }
        });
    </script>
@endsection
