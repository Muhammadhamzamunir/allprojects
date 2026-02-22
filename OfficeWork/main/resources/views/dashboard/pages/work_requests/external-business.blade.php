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
    @endphp
    <x-external-timeline></x-external-timeline>
    <br>
    <div class="row">
        <div class="col-12 ps-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-inbox me-2" style="font-size: 34px"></i>
                <h4 class="text-dark font-weight-bolder">External Request</h4>
            </div>
        </div>
    </div>
    <br>
    @if($errors->any())
        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
    @endif
    <form name="work-request" id="work-request-form" onsubmit="event.preventDefault();" method="post"
          role="form text-left" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="source" value="submitted">
        <input type="hidden" name="status" value="scheduled">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body d-flex">
                        <div class="numbers me-4">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Ticket#</p>
                            <h5 class="font-weight-bolder mb-0" id="uid_section1">
                                {{ isset($ticket) ? $ticket->uid : '----' }}
                            </h5>
                        </div>
                        <div class="numbers ms-4 me-4">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Status</p>
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-success text-sm font-weight-bolder">{{ isset($workRequest) ? ucwords($workRequest->status) : '----' }}</span>
                            </h5>
                        </div>
                        <div class="numbers ms-4 me-4">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Delivery</p>
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-sm font-weight-bolder"
                                      id="shipping_type">{{ isset($checkout) ? $checkout?->type : '----' }}</span>
                            </h5>
                        </div>
                        <div class="numbers ms-4 me-4">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Billing</p>
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-dark text-sm font-weight-bolder">----</span>
                            </h5>
                        </div>
                        <div class="numbers ms-4 me-4">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">In Service</p>
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-success text-sm font-weight-bolder">----</span>
                            </h5>
                        </div>
                    </div>
                </div>
                <br>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-2">
                    <div class="card-body" style="min-height: 178px !important;">
                        <div class="row">
                            <div class="col-lg-4 col-md-4">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Customer</p>
                                    <label class="col-form-label-sm c-add-request-btn {{ isset($workRequest) ? 'd-none' : '' }}">
                                        <a href="#" data-bs-toggle="modal" id="launchModalBtn"
                                           data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u
                                                    class="opacity-7">Add Customer</u></a>
                                    </label>
                                    <input type="hidden" name="customer_id" id="c-id"
                                           value="{{ isset($workRequest) ? $customer->id : '' }}">
                                    <span class="text-end text-danger ms-2 d-none" id="customer-error"><small><b>* Select Customer </b></small></span>
                                    <div class="m-1 {{ isset($workRequest) ? '' : 'd-none' }}" id="customer_details">
                                        <span class="text-dark font-weight-bolder text-sm"><i
                                                    class="fa fa-user me-sm-1"></i><b
                                                    id="c-full-name">{{ $customer?->fullname }}</b></span>
                                        <div class="d-flex justify-content-between mt-2">
                                            <div class="text-xs text-end w-24">
                                                <span class="text-xs font-weight-bold text-dark lh-2">Business</span><br>
                                                <span class="text-xs font-weight-bold text-dark lh-2">Email</span><br>
                                                <span class="text-xs font-weight-bold text-dark lh-2">Phone</span><br>
                                                <span class="text-xs font-weight-bold text-dark lh-2">Address</span><br>
                                            </div>
                                            <div class="text-xs text-start w-70">
                                                <span id="c-business-name"
                                                      class="text-danger lh-2"> {{ $customer?->business_name }}</span><br>
                                                <span id="c-email"
                                                      class="text-xs mt-2 lh-2">{{ $customer?->email }}</span><br>
                                                <span id="c-phone"
                                                      class="text-xs lh-2">{{ $customer?->phone }}</span><br>
                                                <span id="c-location"
                                                      class="text-xs lh-2">{{ $customer?->address1 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5">
                                <div class="numbers me-4">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Item</p>
                                    <label class="col-form-label-sm addItemModal {{ isset($workRequest) ? 'd-none' : '' }}">
                                        <a href="#" data-bs-toggle="modal" id="launchModalBtn"
                                           data-bs-target="#addItemModal"><i class="fa fa-plus text-xs"></i> <u
                                                    class="opacity-7">Add Item</u></a>
                                    </label>
                                    <span class="text-end text-danger ms-2 d-none" id="item-error"><small><b>* Select Item </b></small></span>
                                    <div class="m-1 {{ isset($workRequest) ? '' : 'd-none' }}" id="item_details">
                                        <span class="text-dark font-weight-bolder text-sm"><i
                                                    class="fas fa-wrench me-sm-1"></i><b
                                                    id="item-model">{{ $fault_item?->item()?->item_model }}</b></span>
                                        <div class="d-flex justify-content-between mt-2">
                                            <div class="text-xs text-end w-24">
                                                <span class="text-xs font-weight-bold text-dark lh-2">Serial</span><br>
                                                <span class="text-xs font-weight-bold text-dark lh-2">Problem</span><br>
                                            </div>
                                            <div class="text-xs text-start w-70">
                                                <span class="text-xs mt-2 lh-2"
                                                      id="item-serial">{{ $fault_item?->item_serial }}</span><br>
                                                <span class="text-dark lh-2" id="item-problem">
                                                    {{ $fault_item?->detailed_problem }}
                                                </span><br>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">End User</p>
                                <span class="text-dark font-weight-bolder text-sm">----</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        @php
                            $fault_item = isset($workRequest) ? $ticket->fault_item->firstOrFail() : null;
                            $assessment = isset($workRequest) ? $workRequest->ticket->first()->diagnostics->first() : null;
                            $notes = isset($workRequest) ? $ticket->notes : null;
                            $attachments = isset($workRequest) ? $ticket->attachments : null;
                            $logs = isset($workRequest) ? $ticket->logs : null;
                            $checkout = isset($workRequest) ? $ticket->checkout->first() : null;
                        @endphp
                        {{-- Item Details --}}
                        <x-item-details :faultItem="$fault_item"></x-item-details>
                        <br>
                        {{-- Schedule --}}
                        <div class="card mb-2">
                            <div class="card-header border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="opacity-7 font-weight-bolder text-sm">Schedule - In</span>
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
                                <div class="{{ isset($workRequest) && $workRequest->schedule_type == 'appointment' ? '' : 'd-none' }}"
                                     id="appointment_details">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <label for="firstNameInput" class="col-form-label-sm">Appointment
                                                Type</label>
                                            <select class="form-control form-control-sm border-right-corner c-input"
                                                    name="appointment_type" id="appointment_type">
                                                <option disabled selected>Choose Type</option>
                                                <option value="instore" {{ isset($workRequest) && ($workRequest->appointment_type == 'instore') ? 'selected': '' }}>{{ ucfirst('instore') }}</option>
                                                <option value="onsite" {{ isset($workRequest) && ($workRequest->appointment_type == 'onsite') ? 'selected': '' }}>{{ ucfirst('onsite') }}</option>
                                                <option value="pickup" {{ isset($workRequest) && ($workRequest->appointment_type == 'pickup') ? 'selected': '' }}>{{ ucfirst('pickup') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <label for="firstNameInput" class="col-form-label-sm">Location</label>
                                            <div>
                                                <input type="text" id="location" class="form-control form-control-sm"
                                                       placeholder="Warehouse/Store or Customer Address."
                                                       name="location"
                                                       value=" {{ isset($workRequest) ? $workRequest->location : '' }}">
                                                <select id="location_select"
                                                        class="form-control form-control-sm border-right-corner c-inputc d-none"
                                                        name="location">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <label for="firstNameInput" class="col-form-label-sm">Date Time</label>
                                            <div class="form-group">
                                                <div class='input-group date' id='datetimepicker5'>
                                                    <input type='datetime-local' id="scheduled_date"
                                                           class="form-control form-control-sm" name="scheduled_date"
                                                           value="{{ isset($workRequest) ? $workRequest->scheduled_date : '' }}"/>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessUsers();
                                            $team = collect($users)->map(function ($user){
                                                return ["label" =>   $user->full_name.' ('.ucwords($user->roles->pluck('name')->first()).') - '.$user->business_branch_users()->first()?->postcode, "value" =>  $user->id ];
                                            })->toJson();

                                            $team_values = null;
                                            if (isset($ticket)){
                                                $ticket_teams =\App\Http\Services\Database\TicketTeamService::build()->getTicketTeams($ticket, 'appointment');
                                                $team_values = $ticket_teams->map(function ($team){
                                                    return $team->user_id;
                                                });
                                            }
                                        @endphp
                                        <div class="col-lg-4 col-md-4">
                                            <label class="col-form-label-sm"> Assign Member</label>
                                            <select class="form-control form-control-sm border-right-corner" name="team"
                                                    id="team"
                                                    style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                                <option disabled selected>Choose Member</option>
                                                @foreach($users as $user)
                                                    <option value="{{$user->id}}" {{ $team_values?->first() ==  $user->id ? 'selected' : ''}}>{{ ucfirst($user->full_name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <label id="schedule-note-label" class="col-form-label-sm mt-2 float-end">
                                    <a onclick="schduleNotesSection('#notes-attachment-label', '#notes-attachment-input-section')"><u>+
                                            Schedule Notes</u></a>
                                </label>
                            </div>
                        </div>
                        <br>
                        {{-- Schedule-Out Details --}}
                        <x-schedule-out :checkout="$checkout"></x-schedule-out>
                        <br>
                        <label id="notes-attachment-label" class="col-form-label-sm mt-2 float-end">
                            <a onclick="showNotesSection('#notes-attachment-label', '#notes-attachment-input-section')"><u>+
                                    Request Notes</u></a>
                        </label>
                        {{-- Add Notes --}}
                        <div class="card d-none" id="notes-attachment-input-section">
                            <div class="card-body">
                                @php $type='Request Notes' @endphp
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
                    <a href="{{ route('requests.index') }}" id="cancel-btn"
                       class="btn bg-gradient-faded-dark text-white">Cancel</a>
                    <button type="button" id="submit-btn" class="btn bg-gradient-success ms-2 click-once"
                    > {{ isset($workRequest) ? 'Update' : 'Save' }}</button>
                </div>
            </div>
        </div>
    </form>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
    <x-search-customer></x-search-customer>
    <script>
        $("#group1 input[name='schedule_type']").on('change', function () {
            if ($("#group1 input[name='schedule_type']:checked").val() == 'none') {
                $('#move-to-checkin-btn').addClass('d-none');
                $('#start-checkin-btn').addClass('d-none');
            } else {
                $('#move-to-checkin-btn').removeClass('d-none');
                $('#start-checkin-btn').removeClass('d-none');
            }
        });

        function showNotesSection() {
            $('#notes-attachment-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
        }

        function schduleNotesSection() {
            $('#notes-attachment-label').addClass('d-none');
            $('#schedule-note-label').addClass('d-none');
            $('#notes-attachment-input-section').removeClass('d-none');
            $('#notes-input').text("Schedule Notes: ");
        }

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

        $("#submit-btn").on("click", function (e) {
            e.preventDefault();
            storeRequestAJAX();
        });
        $("#convert-to-checkin-btn").on("click", function (e) {
            e.preventDefault();
            storeRequestAJAX("checkin.convert");
        });

        function storeRequestAJAX(actionType) {
            var notes = [];
            $("input[class='c-note']").map(function () {
                notes.push($(this).val());
            });

            var link_notes = [];
            $("#link-notes input[type='checkbox']:checked").map(function () {
                link_notes.push($(this).val())
            });

            if ($("#work-request-form").valid()) {
                var form = document.forms.namedItem("work-request");
                var formData = new FormData(form);
                formData.append('customer_id', $('#c-id').val());
                formData.append('schedule_type', $("#group1 input[name='schedule_type']:checked").val());
                formData.append('notes', JSON.stringify(notes));
                formData.append('link_notes', link_notes);

                $.ajax({
                    type: 'POST',
                    url: '{{ route('requests.store') }}',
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
                        window.location.href = '{{ route('requests.index') }}';
                    },

                    error: function (xhr, status, error) {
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

        $('.input-images').imageUploader();

        function showDetails(id, name, businessName, email, phone, location) {
            $('#c-id').val(id);
            $('#c-full-name').text(name);
            $('#c-business-name').text(businessName);
            $('#c-phone').text(phone);
            $('#c-email').text(email);
            $('#c-location').text(location);

            $("#closeSearchCustomerModal").click();
            $('#customer_details').removeClass('d-none');
            $('.c-add-request-btn').hide();
            $('#customer-error').addClass('d-none');

            // getUID(id);
        }

        function getUID(customer_id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('model.uid', 'WorkRequest') }}',
                data: {
                    'customer_id': customer_id,
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                beforeSend: function(){
                    setTimeout( $('#loaderModal').modal('show'), 2000);
                },
                success: function (xhr) {
                    id = '{{ isset($workRequest) ? $workRequest->id : '0' }}';
                    if (id == xhr.model_id) {
                        $("#uid_section2").show();
                        $("#uid_section1").hide();
                    } else {
                        $("#uid_section1").html('#' + xhr.id);
                        $("#uid_section2").hide();
                    }
                },
            });
        }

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

                $('#' + section).removeClass('d-none');
                $('#more-action-dropdown').removeClass('d-none');
                appointmentSectionToggle();
                $('#mailin_input').prop('checked', true);

            } else {
                $('#' + section).addClass('d-none');
                $('#more-action-dropdown').addClass('d-none');
                $('#appointment_input').prop('checked', false);
                appointmentSectionToggle();
            }
        }

    </script>
@endsection
