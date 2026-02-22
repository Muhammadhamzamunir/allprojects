@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('work-order.index') }}';"><b>Work Order</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    @php
        $ticket = $workOrder->ticket->first();
        $checkin = $ticket?->checkin->first();
        $customer = isset($ticket) ? $ticket->customer->first() : $workOrder->customer;
        $fault_item = isset($ticket) ? $ticket->fault_item->first() : $workOrder->fault_item;
        $assessment = $ticket?->diagnostics->first();
        $showQuote = isset($ticket) ? !!$ticket->quote->first() : !!$workOrder->quote;
        $quote = isset($ticket) ? $ticket->quote->first() : $workOrder->quote;
        $customer_quote = isset($ticket) ? $ticket->customer_quote->first() : $workOrder->customer_quote;
        $notes =  $ticket?->notes;
        $work_order_note = $workOrder->note;
        $attachments = $ticket?->attachments;
        $checklist_images = $attachments->where('type', 'work_order_attachment')->toArray();
        $attachments = $attachments->whereNotIn('type', 'work_order_attachment');
        $logs = $ticket?->logs;
        $payment = $ticket?->payment()->first();
        $invoice = $ticket->invoice?->last();
    @endphp
    <x-process-timeline :phase="'work_order'" :ticket="$ticket"></x-process-timeline>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-order-form" id="work-order-form" onsubmit="event.preventDefault();" method="post" role="form" enctype="multipart/form-data">
        @csrf
        @if(isset($workOrder))
            <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
            <input type="hidden" name="fault_item_id" value="{{ $fault_item->id }}">
            <input type="hidden" name="ticket_id" value="{{ isset($ticket) ?  $ticket->id : '' }}">
            <input type="hidden" name="status" value="{{ $workOrder->status ?? 'ready' }}">
        @endif
        {{-- Ticket Info Section--}}
        <x-ticket-info-section :ticket="$ticket" :phase="'work_order'"></x-ticket-info-section>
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
                        @php
                            $showQuote = !is_null($ticket?->quote->first());
                            $quote = $ticket?->quote->first();
                            $payment =  $ticket?->payment->last();
                            $checkout = $ticket?->checkout->last();
                        @endphp

                        {{-- WorkOrder Details --}}
                        <div class="card">
                            <div class="card-header border-bottom">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4"><b>Work Order Details</b></div>
                                    <div class="col-lg-8 col-md-8 d-flex justify-content-end  align-items-center">
                                        <x-stopwatch :model="$workOrder"></x-stopwatch>
                                        <div class="form-check ms-4">
                                            <input class="form-check-input" id="mark-as-completed" type="checkbox" name="completed" {{ $workOrder->status == 'completed' ? 'checked disabled' : '' }}>
                                            <span class="text-dark font-weight-bold">Mark as Completed</span>
                                        </div>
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
                                        <div class="accordion" id="accordionPreCondition">
                                            <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                                <label class="col-form-label-sm m-0"> Pre Checklist</label>
                                                <i class="fas fa-chevron-circle-up cursor-pointer pre-checklist-collapse-action" data-toggle="collapse" data-target="#collapsePreCondition" aria-expanded="true" aria-controls="collapsePreCondition"></i>
                                            </div>

                                            <div class="px-2 py-0 c-border-dashed">
                                            <div id="collapsePreCondition" class="collapse show">
                                                <x-checklist :checklist="$checklists" :type="$type"></x-checklist>
                                            </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="accordion" id="accordionPostCondition">
                                            <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                                <label class="col-form-label-sm m-0"> Post Checklist</label>
                                                <i class="fas fa-chevron-circle-up cursor-pointer post-checklist-collapse-action" data-toggle="collapse" data-target="#collapsePostCondition" aria-expanded="true" aria-controls="collapsePostCondition"></i>
                                            </div>
                                            @php
                                                $post_checklists =  \App\Http\Services\Database\StoreChecklistService::build()->getDeviceTypeChecklist($ticket->checklist_type, 'post_condition')?->checklistItems;
                                                $checklists = empty(json_decode($ticket->post_checklist)) ? $post_checklists : json_decode($ticket->post_checklist);
                                                $services = isset($ticket) ? collect(json_decode($ticket->pre_checklist))->filter(function ($val, $key){
                                                        return in_array($val->status, ["danger", "info"]);
                                                    }) : '';
                                            @endphp
                                            <div class="px-2 c-border-dashed">
                                                <div id="collapsePostCondition" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionPostCondition">
                                                    <x-post-checklist :checklist="$checklists" :services="$services"></x-post-checklist>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <x-checklist-images-form :images="null"></x-checklist-images-form>
                                @php $type='Work Order Notes' @endphp
                                <x-add-notes :type="$type" :note="$work_order_note"></x-add-notes>
                            </div>
                        </div>
                        <br>
                        {{-- Inventory --}}
                        <x-inventory :showQuote="$showQuote"  :quote="$quote" :payment="$payment"></x-inventory>
                        <br>
                        {{-- Schedule-Out Details --}}
                        <x-schedule-out :checkout="$checkout"></x-schedule-out>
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
                    <a href="{{ route('work-order.index') }}" type="button" class="btn bg-gradient-faded-dark text-white">Close</a>
                    <button type="button" onclick="submitForm(event)" class="btn bg-gradient-dark ms-2">Save</button>
                    <div id="more-action-dropdown" class="dropup show ms-2">
                        <button class="btn bg-gradient-faded-primary completed-dependent {{ $workOrder->status =="completed" ? 'text-white' : 'text-dark disabled' }}" href="#" role="button" id="MoreActionMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-1">Save And </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="MoreActionMenuLink">
                            <a id="checkout-btn" onclick="submitForm(event, 'create-invoice')" class="dropdown-item checkout click-once">
                                <i class="fas fa-share-square text-xs text-primary"></i>
                                <span class="ms-1 font-weight-bolder text-secondary text-xs">Generate Invoice</span>
                            </a>
                        </div>
                    </div>
                    <div @if(app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value) data-bs-toggle="tooltip" data-bs-placement="top" title="{{ is_null(app('register')) ? 'No Register' :  (app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'Register Closed' : '') }}" @endif>
                        <button type="button" onclick="submitForm(event, 'payment')" class="btn bg-gradient-faded-primary {{ app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'text-dark disabled' : 'text-white' }} ms-2"><i class="fas fa-money-bill-alt text-xs me-1"></i>Billing</button>
                    </div>
                    <button type="button" onclick="submitForm(event, 'checkout')" data-bs-toggle="modal" data-bs-target="#checkoutModal" class="btn bg-gradient-faded-primary {{ isset($invoice) || $workOrder->status =="completed"  ? 'text-white' : 'text-dark disabled' }} ms-2 completed-dependent"><i class="fas fa-money-bill-alt text-xs me-1"></i>Checkout</button>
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
                watchStart('{{ route('work-order.update', $workOrder->id) }}');
            }

            $('#collapsePreCondition').on('shown.bs.collapse', function (event) {
                $(event.target).prev('.d-flex').find('.fa').removeClass('fa-chevron-circle-down').addClass('fa-chevron-circle-up');
            }).on('hidden.bs.collapse', function (event) {
                $(event.target).prev('.d-flex').find('.fa').removeClass('fa-chevron-circle-up').addClass('fa-chevron-circle-down');
            });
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

        function createReceipt(e){
            e.preventDefault();
            $('.fixed-plugin').addClass('show');
        }

        function submitForm(e, actionType="none"){
            e.preventDefault();
            if($('#mark-as-completed').is(':checked')){
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }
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

            var post_checklist = [];
            $(".post-checklist-row").map(function (){
                let id = $(this).attr('id');
                let checklist_issue =  $('#post-checklist-input-'+id.split('-')[3]).val();
                let checklist_data = $('#'+id+'-text').text();
                let checklist_type = $('#'+id+'-type').val();
                let checklist_users = [];
                $('#post-checklist-actions-'+id.split('-')[3]).children('div').children().each(function (el){
                    let label = $(this).attr('aria-label');
                    if(label !== undefined){
                        checklist_users.push(label)
                    }
                });
                // let checklist_user_prefix = (checklist_user !== undefined) ? checklist_user.split('@')[0].split(" ")[0][0]+checklist_user.split('@')[0].split(" ")[1][0] : '';
                let checklist_status =  $('#post-checklist-status-'+id.split('-')[3]).val();
                let _checklist  = {
                    'name' : checklist_data,
                    'user' : (checklist_users === undefined) ? null : checklist_users,
                    'status' : (checklist_status === undefined) ? null : checklist_status,
                    'issue' : (checklist_issue === undefined) ? null : checklist_issue,
                    'type' : (checklist_type === undefined) ? null : checklist_type,
                }
                post_checklist.push(_checklist);
            });

            var itemAttributes = {};
            $('.other_attribute').each(function() {
                var input = $(this);
                var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                itemAttributes[label] = input.val(); // Get the value of the input field
            });


            if($("#work-order-form").valid()){
                let timer = getCurrentTimer();
                var form = document.forms.namedItem("work-order-form");
                var formData = new FormData(form);
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('notes', JSON.stringify(notes));
                formData.append('quote', JSON.stringify(quoteData()));
                formData.append('completed', $('#mark-as-completed').is(':checked'));
                formData.append('pre_checklist', JSON.stringify(checklist));
                formData.append('post_checklist', JSON.stringify(post_checklist));
                formData.append('checklist_type', $('#device_type').val());
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                formData.append('timer_status', timer.status);
                formData.append('timer', timer.time);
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
                    url: '{{ route('work-order.store')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        $('#loaderModal').modal('hide');
                        if(actionType === 'payment'){
                            appendPaymentInfo(xhr);
                            openNav();
                            return;
                        }
                        if(actionType === 'checkout'){
                            let balance = xhr.balance_amount;
                            setDueBalance(balance);
                            $('#balance-value').text(formatCurrency(balance));
                            return;
                        }
                        if (actionType === 'create-invoice') {
                            window.location.href = '{{ route('invoice.index') }}'+'/'+xhr.invoice.id+'/edit?';
                        }else{
                            window.location.reload();
                        }
                    },

                    error: function (){
                        showError();
                    }
                });
            }
        }

        $('#mark-as-completed').on('change', function (){
            if ($('#mark-as-completed').is(':checked')) {
                watchStop();
                $('.timer-action-btn ').addClass('point-event-none');
                $('.completed-dependent').removeClass('text-dark disabled').addClass('text-white');
            } else {
                $('.timer-action-btn ').removeClass('point-event-none');
                $('.completed-dependent').addClass('text-dark disabled').removeClass('text-white');
            }
        });
    </script>
@endsection
