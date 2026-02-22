@extends('b2b.main')
@section('page-action', 'Create New')
@section('page-title', 'External Request')
@section('page-content')
    @php
        $step = "unscheduled";
        $ticket = isset($workRequest) ? $workRequest->ticket->firstOrFail() : null;
        $customer = isset($workRequest) ? $ticket->customer->firstOrFail() : null;
        $customer = isset($workRequest) ? $ticket->customer->firstOrFail() : null;
        $fault_item =  $ticket?->fault_item->firstOrFail();
        $checkout =  $ticket?->checkout->firstOrFail();
        $request_note = isset($workRequest) ? $workRequest?->note :null;
    @endphp
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="work-request-form" onsubmit="event.preventDefault();" method="post"
          role="form" enctype="multipart/form-data">
        @if(isset($workRequest))
            <input type="hidden" name="work_request_id" value="{{ $workRequest->id }}">
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
            <input type="hidden" name="status" value="{{ $workRequest->status }}">
        @endif
        <input type="hidden" name="status" value="scheduled">
        @csrf
        <div class="row">
            <div class="col-lg-8">

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-2">
                            <div class="card-body" style="min-height: 178px !important;">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="d-flex">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Customer</p>
                                            <i class="fa fa-pencil ms-2 text-xs cursor-pointer d-none"></i>
                                            <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="customer-error">* Select Customer</span>
                                        </div>
                                        <input type="hidden" name="end_user_id" id="c-id" value="{{ isset($customer) ? $customer->id : '' }}">
                                        <label class="col-form-label-sm c-add-request-btn {{ isset($customer) ? 'd-none' : '' }}">
                                            <a href="#" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#addCustomerModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add</u></a>
                                        </label>
                                        <div class="m-1 {{ isset($customer) ? '' : 'd-none' }} customer_details">
                                        <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1"></i>
                                            <b class="c-full-name">{{ $customer?->fullname }}</b></span>
                                            <div class="mt-2">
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
                                    <div class="col-6">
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
                                                </div>
                                                <div class="d-flex align-items-start">
                                                    <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Note(s)</span>
                                                    <span class="text-xs lh-2 ps-3 w-85" id="item-problem">{{ $fault_item?->detailed_problem }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-12">
                        @php
                            $fault_item = isset($workRequest) ? $ticket->fault_item->first() : null;
                            $assessment = isset($workRequest) ? $workRequest->ticket->first()->diagnostics->first() : null;
                            $notes = isset($workRequest) ? $ticket->notes : null;
                            $attachments = isset($workRequest) ? $ticket->attachments : null;
                            $logs = isset($workRequest) ? $ticket->logs : null;
                            $checkout = isset($workRequest) ? $ticket->checkout->first() : null;
                        @endphp
                        {{-- Item Details --}}
                        <x-item-details :faultItem="$fault_item"></x-item-details>
                        {{-- Schedule --}}
                        <div class="card">
                            <div class="card-header border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="opacity-7 font-weight-bolder text-sm">Schedule</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <fieldset id="group1">
                                            <input type="radio" name="schedule_type"
                                                   class="c-radio-input ms-2 cursor-pointer" value="none" checked>
                                            <label class="col-form-label-sm">None</label></input>
                                            <input type="radio" name="schedule_type"
                                                   class="c-radio-input ms-2 cursor-pointer" value="mailin"
                                                   id="mailin_input" {{ isset($workRequest) && ($workRequest->schedule_type == 'mailin') ? 'checked': '' }}>
                                            <label class="col-form-label-sm">Mail-In</label></input>
                                            <input type="radio" name="schedule_type"
                                                   class="c-radio-input ms-2 cursor-pointer" value="appointment"
                                                   id="appointment_input" {{ isset($workRequest) && ($workRequest->schedule_type == 'appointment') ? 'checked': '' }}>
                                            <label class="col-form-label-sm">Appointment</label></input>
                                            <input type="radio" name="schedule_type"
                                                   class="c-radio-input ms-2 cursor-pointer"
                                                   value="curb side" {{ isset($workRequest) && ($workRequest->schedule_type == 'curb side') ? 'checked': '' }}>
                                            <label class="col-form-label-sm">Curb Side</label></input>
                                            <input type="radio" name="schedule_type"
                                                   class="c-radio-input ms-2 cursor-pointer"
                                                   value="walk-in" {{ isset($workRequest) && ($workRequest->schedule_type == 'walk-in') ? 'checked': '' }}>
                                            <label class="col-form-label-sm">Walk-In</label></input>
                                        </fieldset>
                                    </div>
                                </div>
                                <div
                                    class="{{ isset($workRequest) && $workRequest->schedule_type == 'appointment' ? '' : 'd-none' }}"
                                    id="appointment_details">
                                    @php
                                        $appointment=null;
                                        if(isset($workRequest)){
                                            $appointment = $workRequest?->appointment;
                                        }
                                    @endphp
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4">
                                            <label for="firstNameInput" class="col-form-label-sm">Appointment
                                                Type</label>
                                            <select class="form-control form-control-sm border-right-corner c-input"
                                                    name="appointment_type" id="appointment_type">
                                                <option disabled selected>Choose Type</option>
                                                <option
                                                    value="instore" {{ isset($appointment) && ($appointment->type == 'instore') ? 'selected': '' }}>{{ ucfirst('instore') }}</option>
                                                <option
                                                    value="onsite" {{ isset($appointment) && ($appointment->type == 'onsite') ? 'selected': '' }}>{{ ucfirst('onsite') }}</option>
                                                <option
                                                    value="pickup" {{ isset($appointment) && ($appointment->type == 'pickup') ? 'selected': '' }}>{{ ucfirst('pickup') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <label for="firstNameInput" class="col-form-label-sm">Location</label>
                                            <div>
                                                <select id="location_select"
                                                        class="form-control form-control-sm border-right-corner c-input d-none"
                                                        name="location">
                                                </select>
                                                <input type="text" id="location" class="form-control form-control-sm"
                                                       placeholder="Warehouse/Store or Customer Address."
                                                       name="location"
                                                       value=" {{ isset($appointment) ? $appointment->location : '' }}">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4">
                                            <label for="firstNameInput" class="col-form-label-sm">Date Time</label>
                                            <div class="form-group">
                                                <div class='input-group date' id='datetimepicker5'>
                                                    <input type='datetime-local' id="scheduled_date"
                                                           class="form-control form-control-sm" name="scheduled_date"
                                                           value="{{ isset($appointment) ? $appointment->appointed_date : '' }}"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <label for="firstNameInput" class="col-form-label-sm">Duration</label>
                                            <div class="form-group">
                                                <select class="form-control form-control-sm border-right-corner c-input" name="duration" id="duration">
                                                    <option value="30" {{ isset($appointment) && $appointment->duration == 30 ? 'selected' : '' }}>30 min</option>
                                                    <option value="45" {{ isset($appointment) && $appointment->duration == 45 ? 'selected' : '' }}>45 min</option>
                                                    <option value="60" {{ isset($appointment) && $appointment->duration == 60 ? 'selected' : '' }}>60 min</option>
                                                    <option value="90" {{ isset($appointment) && $appointment->duration == 90 ? 'selected' : '' }}>90 min</option>
                                                    <option value="120" {{ isset($appointment) && $appointment->duration == 120 ? 'selected' : '' }}>120 min</option>
                                                </select>
                                            </div>
                                        </div>
                                        @php
                                            $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessUsers();
                                        @endphp
                                        <div class="col-lg-4 col-md-4">
                                            <label class="col-form-label-sm"> Assign Member</label>
                                            <select class="form-control form-control-sm border-right-corner" name="team" id="team" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                                <option value="" {{  !$appointment?->user ? 'selected' : ''}}>None</option>
                                                @foreach($users as $user)
                                                    <option
                                                        value="{{$user->id}}" {{ $appointment?->user?->id ==  $user->id ? 'selected' : ''}}>{{ ucfirst($user->full_name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                @php $type='Request Note' @endphp
                                <x-add-notes :type="$type" :note="$request_note"></x-add-notes>
                            </div>
                        </div>
                        <div class="card d-none mt-4" id="schedule-note-section">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <label class="col-form-label-sm">Notes</label>
                                    <a onclick="hideScheduleNotesSection()"  data-toggle="tooltip" data-placement="top" title="Minimize">
                                        <i id="checklist-action-warning-0" class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <br>
                                <textarea class="w-100 text-sm" id="schedule-notes-input" style="height: 75px"></textarea>
                                <div class="d-flex justify-content-between inline-flex">
                                    <div class="form-check ms-2" style="width: fit-content">
                                        <input class="form-check-input rounded-0" type="checkbox" id="note_type">
                                        <label class="col-form-label-sm"> Show on Receipt</label>
                                    </div>
                                    <button type="button" onclick="addScheduleNote('Request Note')" class="btn btn-sm bg-primary text-white p-2 text-end"><span class="text-xxs">Add Note</span></button>
                                </div>

                            </div>

                        </div>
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
                    <a href="{{ route('requests.index') }}" id="cancel-btn"
                       class="btn bg-gradient-faded-dark text-white">Close</a>
                    <button type="button" onclick="submitForm(event)" class="btn bg-gradient-dark ms-2 click-once">Save</button>
                    <div class="dropup show ms-2" id="more-action-dropdown">
                        <button class="btn bg-gradient-faded-primary text-white" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">Save and </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs point-event-none">Save and </span>
                            <a onclick="submitForm(event, 'start-checkin')" id="start-checkin-btn" class="dropdown-item {{ isset($workRequest) && ($workRequest->schedule_type != 'none') ? '': 'disabled' }}  click-once">
                                <i class="fas fa-clipboard-list text-xs"></i>
                                <span class="ms-1 text-xs font-weight-bolder text-secondary">Checkin Now</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    {{-- Add Customer Modal --}}
    <x-end-user></x-end-user>
    <script>
        $('.hide-current-phase').addClass('d-none');
        @if(isset($customer))
        getCustomerHistory('{{ $customer->id }}');
        $('#editCustomerAction').removeClass('d-none');
        @endif
        @if(isset($fault_item))
        $('#editFaultItemAction').removeClass('d-none');
        @endif

        let table3 = new DataTable('#customer-history-table');

        function hideScheduleNotesSection(){
            $('#schedule-note-label').removeClass('d-none');
            $('#schedule-note-section').addClass('d-none');
        }
        function addScheduleNote(type){
            if($('#schedule-notes-input').val() != ""){
                if($('#notes-section').hasClass('d-none')){
                    $('#notes-section').removeClass('d-none').append(`
                    <div class="timeline-block text-center mb-2">
                        <span class="font-weight-bolder text-xs">{{ 'Today' }}</span>
                    </div>
                `);
                }
                if(!$('#no-activity-section').hasClass('d-none')){
                    $('#no-activity-section').addClass('d-none')
                }

                let notes = $('#schedule-notes-input').val();
                if(notes.search(':') != -1){
                    type = notes.split(':')[0];
                    notes = notes.split(':')[1];
                }
                $('#schedule-notes-input').val("");

                let receipt_note = $('#note_type').is(':checked');


                $('#notes-section .timeline-block:first').after(`
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <i class="fas fa-sticky-note"></i>
                        </span>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between">
                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">${type}</h6>
                                <span class="text-xs">`+getCurrentTime()+`</span>
                            </div>
                            <p class="text-dark text-sm mb-0">
                                ${notes}
                            </p>
                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                            <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                            <span class="text-secondary text-xs  me-1">`+getCurrentUser()+`</span>
                            </small>
                        </div>
                    </div>
                <input type="hidden" class="c-note" value="`+type+`|`+getCurrentUser()+`|`+`{{ \Illuminate\Support\Carbon::now()->format('M d Y, g:i A') }}`+`|`+notes+`|`+receipt_note+`">
            `);
            }
        }

        $('#primary_address_input').on('change', function () {
            if ($('#primary_address_input').is(':checked')) {
                $('#secondary_address_details').addClass('d-none');
            } else {
                $('#secondary_address_details').removeClass('d-none');
            }
        });

        $("#group1 input[name='schedule_type']").on('change', function () {
            if ($("#group1 input[name='schedule_type']:checked").val() == 'none') {
                $('#start-checkin-btn').addClass('disabled');
            } else {
                $('#start-checkin-btn').removeClass('disabled');
            }
        });

        function showNotesSection() {
            $('#notes-attachment-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
        }

        function schduleNotesSection() {
            $('#schedule-note-label').addClass('d-none');
            $('#schedule-note-section').removeClass('d-none');
            $('#schedule-notes-input').val("Schedule Note: ");
        }

        $("#appointment_type").on('change', function () {
            switch ($(this).val()) {
                case 'instore':
                    $('#location').addClass('d-none').prop('disabled', true);
                    $('#location_select').removeClass('d-none').prop('disabled', false);
                    $("#location_select").empty();
                    var location = '{{ \Illuminate\Support\Facades\Session::get('business_branch')->address }}';
                    @php
                        $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
                    @endphp
                    @foreach($business_branches as $branch)
                    $('#location_select').append($('<option>',
                        {
                            value: '{{ $branch->address }}',
                            text: `{{ $branch->address }}{{isset($branch->postcode)?', '.$branch->postcode : '' }}`
                        }));
                    @endforeach
                        break;
                case 'onsite':
                case 'pickup':
                    $('#location_select').addClass('d-none').prop('disabled', true);
                    $('#location').removeClass('d-none').prop('disabled', false);
                    if ($(this).val() === 'onsite') {
                        var location = $('#c-location').text().trim();
                        $('#location').val(location);
                    } else {
                        $('#location').val("");
                    }
                    break;
            }
        });


        function submitForm(e, actionType) {
            e.preventDefault();
            if ($('#customer_details').hasClass('d-none')) {
                if($('#customer_details').hasClass('d-none')) $('#customer-error').removeClass('d-none');
                showError();
                window.scroll(0,0);
                return;
            }
            var notes = [];
            $("input[class='c-note']").map(function () {
                notes.push($(this).val());
            });

            var itemAttributes = {};
            $('.other_attribute').each(function() {
                var input = $(this);
                var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                itemAttributes[label] = input.val(); // Get the value of the input field
            });
            if ($("#work-request-form").valid()) {
                var form = document.forms.namedItem("work-request");
                var formData = new FormData(form);
                formData.append('customer_id', '{{ \Illuminate\Support\Facades\Auth::guard('customer')->user()->id }}');
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('source', $("select[name='source']").val());
                formData.append('notes', JSON.stringify(notes));
                formData.append('item_warranty', $('#item_warranty').is(':checked'));
                formData.append('assessment_required', $('#assessment_required').is(':checked'));
                formData.append('schedule_type', $("#group1 input[name='schedule_type']:checked").val());
                formData.append('add_to_member_calendar', $('#add_to_member_calendar').is(':checked'));
                formData.append('save_next_action', actionType !== undefined ? actionType : 'none');
                attachments_dropzone.files.forEach(function(file) {
                    formData.append('c-attachments[]', file, file.name);
                });

                $.ajax({
                    type: 'POST',
                    url: '{{ route('b2b.request.store') }}',
                    processData: false,
                    contentType: false,
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function (xhr) {
                        showSuccess();
                        $("#submit-btn").html("Update");
                        window.location.href = '{{ route('b2b.tracker') }}';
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
                        }
                    }
                });
            }
        }

        $('.input-images').imageUploader();

        $('#editCustomerAction').on('click', function () {
            $('#searchCustomerModal').modal('show');
        });

        $('#customerHistory').on('click', function () {
            $('#customerHistoryModal').modal('show');
        });

        $('#editFaultItemAction').on('click', function (){
            $('#addItemModal').modal('show');
        });

        $('.c-add-notes-check').on('change', function () {
            if ($('.c-add-notes-check').is(':checked')) {
                $('#appointment-note-input').removeClass('d-none');
            } else {
                $('#appointment-note-input').addClass('d-none');
            }
        });

        $('#group1 .c-radio-input').on('change', function () {
            appointmentSectionToggle();
        });

        function appointmentSectionToggle() {
            if ($('#appointment_input').is(':checked')) {
                $('#appointment_details').removeClass('d-none');
            } else {
                $('#appointment_details').addClass('d-none');
            }
        }

        function switchSection(action, section) {
            if ($('#' + action).is(':checked')) {
                if (action == 'scheduleAction') {
                    $('#convert-to-checkin-btn').removeClass('disabled');
                    $('#scheduleActionText').text('Required');
                }
                $('#' + section).removeClass('d-none');
                appointmentSectionToggle();
                $('#mailin_input').prop('checked', true);

            } else {
                if (action == 'scheduleAction') {
                    $('#convert-to-checkin-btn').addClass('disabled');
                    $('#scheduleActionText').text('Not Required');
                }
                $('#' + section).addClass('d-none');
                $('#appointment_input').prop('checked', false);
                appointmentSectionToggle();
            }
        }

    </script>
@endsection
