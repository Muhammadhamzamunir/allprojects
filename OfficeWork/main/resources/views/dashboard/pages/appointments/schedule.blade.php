@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"  onclick="javascript:window.location='{{ route('schedule') }}';"><i class="fas fa-calendar-alt me-1"></i><b>Schedule</b></li>
@endsection
@section('page-content')
    <style>
        .modal-fullscreen-custom {
            width: 33vw;
        }
    </style>
    <div id='calendar'></div>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
    <x-search-customer></x-search-customer>
    <x-item-details :faultItem="null"></x-item-details>
    <!-- Appointment Modal -->
    <div class="modal fade" id="calendarModal" tabindex="-1" role="dialog" aria-labelledby="calendarModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 100% !important; width: 40vw" role="document">
            <div class="modal-content">
                <form id="appointment-form" name="appointment-form" method="post">
                    <input type="hidden" name="status" value="scheduled">

                    <div class="modal-header">
                    <h5 class="modal-title font-weight-bolder" id="exampleModalLabel">Schedule Appointment</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 px-4">
                            <div class="row">
                                <div class="col-6">
                                    <div class="numbers">
                                        <div class="d-flex">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Customer</p>
                                            <i class="fa fa-pencil ms-2 text-xs cursor-pointer d-none" id="editCustomerAction" data-bs-toggle="modal" data-bs-target="#searchCustomerModal"></i>
                                            <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="customer-error">* Select Customer</span>
                                        </div>
                                        <input type="hidden" name="customer_id" id="c-id">
                                        <label class="col-form-label-sm c-add-request-btn">
                                            <a href="#" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add</u></a>
                                        </label>
                                        <div class="m-1 d-none" id="customer_details">
                                            <span class="text-dark font-weight-bolder text-sm"><i class="fa fa-user me-sm-1"></i>
                                            <b id="c-full-name"></b></span>
                                            <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold" id="c-lead">Lead</span>
                                            <u class="cursor-pointer text-xs font-weight-bold ms-2" id="c-history" data-bs-toggle="modal" data-bs-target="#customerHistoryModal"><i class="fas fa-history cursor-pointer"></i> View History</u>
                                            <div class="d-flex justify-content-between mt-1">
                                                <div class="text-xs text-start w-20">
                                                    <span class="text-xs font-weight-bold text-dark lh-2">Company</span><br>
                                                    <span class="text-xs font-weight-bold text-dark lh-2">Email</span><br>
                                                    <span class="text-xs font-weight-bold text-dark lh-2">Phone</span><br>
                                                    <span class="text-xs font-weight-bold text-dark lh-2">Address</span><br>
                                                </div>
                                                <div class="text-xs text-start ps-2">
                                                    <span id="c-business-name" class="text-danger font-italic font-weight-bold lh-2"> {{ (isset($workRequest) && $customer?->business_name) == null ? 'Individual' : $customer?->business_name }}</span><br>
                                                    <span id="c-email" class="text-xs mt-2 lh-2">{{ isset($workRequest) ? $customer?->email : '' }}</span><br>
                                                    <span id="c-phone" class="text-xs lh-2">{{ isset($workRequest) ? $customer?->phone : '' }}</span><br>
                                                    <span id="c-location" class="text-xs lh-2">{{ isset($workRequest) ? $customer?->address1: '' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="numbers">
                                        <div class="d-flex">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold opacity-7">Item</p> <i class="fa fa-pencil ms-2 text-xs cursor-pointer d-none" data-bs-toggle="modal" data-bs-target="#addItemModal" id="editFaultItemAction"></i>
                                            <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="item-error">* Select Item</span>
                                        </div>
                                        <label class="col-form-label-sm addItemModal">
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#addItemModal"><i class="fa fa-plus text-xs"></i> <u class="opacity-7">Add</u></a>
                                        </label>
                                        <div class="m-1 d-none" id="item_details">
                                            <span class="text-dark font-weight-bolder text-sm"><i class="fas fa-wrench me-sm-1"></i><b id="item-text"></b></span> <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold" id="order_type"></span>
                                            <div class="mt-1">
                                                <div class="d-flex flex-wrap lh-2 w-100 mb-1" id="attributes_section">
                                                </div>
                                                <div class="d-flex align-items-start">
                                                    <span class="text-xs font-weight-bold text-dark lh-2 w-15 text-end">Note(s)</span>
                                                    <span class="text-xs lh-2 ps-3 w-85" id="item-problem"></span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <x-item-details :faultItem="null"></x-item-details>
                            <input type="hidden" name="schedule_type" value="appointment">
                            <div class="d-flex justify-content-between mt-4">
                                <label for="firstNameInput" class="col-form-label-sm">Appointment Type</label>
                                <div class="w-70">
                                    <select class="form-control form-control-sm border-right-corner c-input" name="appointment_type" id="appointment_type" required>
                                        <option disabled selected>Choose Type</option>
                                        <option value="instore">{{ ucfirst('instore') }}</option>
                                        <option value="onsite">{{ ucfirst('onsite') }}</option>
                                        <option value="pickup"}>{{ ucfirst('pickup') }}</option>
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="d-flex justify-content-between">
                                <label for="firstNameInput" class="col-form-label-sm">Location</label>
                                <div class="w-70">
                                    <input type="text" id="location" class="form-control form-control-sm location-input" placeholder="Store or Customer Address." name="location">
                                    <select id="location_select" class="form-control form-control-sm border-right-corner c-input d-none location-input" name="location">
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="d-flex justify-content-between">
                                <label for="firstNameInput" class="col-form-label-sm">Start Time</label>
                                <div class="form-group w-70">
                                    <div class='input-group date' id='datetimepicker5'>
                                        <input type='datetime-local' id="scheduled_date" class="form-control form-control-sm" name="scheduled_date" />
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <label for="firstNameInput" class="col-form-label-sm">Duration</label>
                                <div class="form-group w-70">
                                    <select class="form-control form-control-sm border-right-corner c-input" name="duration" id="duration">
                                        <option value="30">30 min</option>
                                        <option value="45">45 min</option>
                                        <option value="60">60 min</option>
                                        <option value="90">90 min</option>
                                        <option value="120">120 min</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-2">
                                @php
                                    $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessUsers();
                                @endphp
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <label class="col-form-label-sm"> Employee</label>
                                        @php
                                            $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
                                        @endphp
                                        <div class="w-70">
                                            <select class="form-control form-control-sm" name="team" id="team">
                                                <option selected value="">Choose Employee</option>
                                                @foreach($users as $user)
                                                    <option value="{{$user->id}}">{{ ucfirst($user->full_name) }}</option>
                                                @endforeach
                                            </select>
                                            <div class="d-flex align-items-center justify-content-end">
                                                <label class="col-form-label-sm">Add to Member Calendar (Coming Soon)</label>
                                                <div class="form-check ms-2">
                                                    <input name="add_to_member_calendar" id="add_to_member_calendar"  class="form-check-input" type="checkbox" {{ isset($workRequest) && ($workRequest->add_to_member_calendar) ? 'checked': '' }}>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mb-3 mt-2">
                                <label class="col-form-label-sm" for="flexSwitchCheckDefault">Add Notes</label>
                                <input type="text" id="appointment-note-input" class="w-70 form-control form-control-sm" value="" placeholder="Write Notes Here" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="submit-btn" onclick="submitForm()" class="btn btn-success btn-sm px-3">Add Appointment</button>
                    <button type="button" id="update-btn" onclick="updateForm()" class="btn btn-success btn-sm px-3 d-none">Update Appointment</button>
                    <div class="dropup show ms-2 d-none" id="more-actions">
                        <button class="btn btn-sm bg-gradient-faded-primary text-white px-3" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-1">Update and </span>
                            <i class="fas fa-caret-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <span class="dropdown-item font-weight-bolder text-xs mb-1 point-event-none">Update and ..</span>
                            <button id="start-checkin-btn" onclick="submitForm('start-checkin')" class="dropdown-item">
                                <i class="fas fa-diagnoses text-xs text-dark"></i>
                                <span class="ms-1 font-weight-bolder text-xs text-secondary">Checkin Now</span>
                            </button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    @php
        $calendar = \App\Http\Services\Database\AppointmentService::build()->getCurrentBranchAppointments();
    @endphp
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                initialDate: '{{ \Carbon\Carbon::today() }}',
                selectable: true,
                selectHelper: true,
                allDay:true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                dateClick: function (info){
                    let mydate = info.dateStr;
                    if(mydate.includes('+')){
                        mydate = mydate.split("+")[0];
                    }
                    if(!info.dateStr.includes('T')){
                        mydate = info.dateStr+'T13:00';
                        $('#scheduled_date').val(mydate);
                    }
                    $('#scheduled_date').val(mydate);
                    emptyEventData();
                    $('#calendarModal').modal('toggle');
                },
                events: [
                    @foreach($calendar['appointments'] as $key => $appointment)
                        {
                        id: '{{ ucwords($appointment['id']) }}',
                        title: '{{ ucwords($appointment['customer']) }}'+'\n'+' - {{ ucwords($appointment['appointment_type']) }}',
                        start: '{{ $appointment['date'] }}',
                        end: '{{ \Carbon\Carbon::parse($appointment['date'])->addMinutes($appointment['duration'])->format('Y-m-d\TH:i:s') }}',
                        },
                    @endforeach

                    @if(isset($calendar['public_holidays']))
                        @foreach($calendar['public_holidays'] as $public_holiday)
                            {
                                title: '{{ $public_holiday['name'] }}'.replace("&#039;", "'"),
                                start: '{{ $public_holiday['date']['iso'] }}',
                                end: '{{ $public_holiday['date']['iso'] }}',
                            },
                        @endforeach
                    @endif
                ],
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: 'short',
                },
                displayEventEnd: {
                    month: true,
                    basicWeek: true,
                    'default': true
                },
                eventLimitText: "More",
                eventLimit: true,
                eventClick: function (info){
                    getEventData(info.event.id);
                }
            });
            calendar.render();
        });
        function emptyEventData(){
            $('.c-member-list').empty();
            $('#customer_details').addClass('d-none');
            $('#assign-team-label').removeClass('d-none');
            $('#customer_details').append(``);
            $('.c-add-request-btn').removeClass('d-none');
            $('.c-add-request-btn').show();
            $('#submit-btn').removeClass('d-none');
            $('#update-btn').addClass('d-none');
            $("#appointment-note-input").val('');
            $('#location').val('');
            $("#appointment_type").val('');
            $("#team").val('');
            $('#more-actions').addClass('d-none');
            $('.addItemModal').removeClass('d-none');
            $('#item_details').addClass('d-none');
            $('#item-text').empty();
            $('#item-problem').empty();
            $('#other-attributes-section').empty()
            $('input[name="ticket_id"]').val('');
            $('input[name="fault_item_id"]').val('');
            $('input[name="appointment_id"]').val('');
            $('input[name="work_request_id"]').val('');
            $('#order_type_input').val('');
            $('#item_description').val('');
            $('#detailed_problem').val('');
        }
        let members = null;
        function getEventData(id){
            $.ajax({
                type: 'GET',
                url: '{{ route('requests.index') }}'+'/'+id,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (xhr) {
                    $('.c-member-list').empty();
                    $('#customer_details').removeClass('d-none');
                    $('#customer_details').append(`<input type="hidden" name="ticket_id" value="${xhr.ticket.id}">`).
                        append(`<input type="hidden" name="fault_item_id" value="${xhr.fault_item_id}">`).
                        append(`<input type="hidden" name="appointment_id" value="${xhr.appointment.id}">`).
                        append(`<input type="hidden" name="work_request_id" value="${xhr.work_request.id}">`);
                    $('.c-add-request-btn').addClass('d-none');
                    $('#submit-btn').addClass('d-none');
                    $('#update-btn').removeClass('d-none');
                    let customer = JSON.stringify(xhr.customer);
                    let fault_item = JSON.parse(JSON.stringify(xhr.fault_item));
                    $('#order_type').text(xhr.ticket.order_type);
                    $('input[name="order_type"]').val(xhr.ticket.order_type);
                    showDetails(customer, fault_item);
                    let _location = xhr.appointment.location;
                    switch (xhr.appointment.type) {
                        case 'instore':
                            $('#location').addClass('d-none');
                            $('#location_select').removeClass('d-none');
                            $("#location_select").empty();
                            $('#location_select').append($('<option>',
                                {
                                    value: _location,
                                    text : _location
                                }));
                                break;
                        case 'onsite': case 'pickup':
                            $('#location_select').addClass('d-none');
                            $('#location').removeClass('d-none');
                            $('#location').val(_location);
                            break;
                    }
                    $("#appointment_type").val(xhr.appointment.type);
                    $("#duration").val(xhr.appointment.duration);
                    if(xhr.appointment.add_to_member_calendar){
                        $('#add_to_member_calendar').prop('checked', true);
                    }
                    mydate = xhr.appointment.appointed_date.replace(" ", "T");
                    $('#scheduled_date').val(mydate);
                    if(xhr.staff != null){
                        $('#team').val(xhr.staff.id);
                    }
                    if(xhr.notes != null){
                        $('#appointment-note-input').val(xhr.notes.metadata);
                    }

                    $('#calendarModal').modal('toggle');
                    $('#more-actions').removeClass('d-none');
                },

                error: function (xhr){
                    showError();
                    if(xhr.status == 422){
                        let keys = Object.keys(xhr.responseJSON['errors']);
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
        function showLabelSection(label, section) {
            $(section).removeClass('d-none');
            $(label).addClass('d-none');
        }

        $("#appointment_type").on('change', function () {
            switch ($(this).val()) {
                case 'instore':
                    $('#location').addClass('d-none');
                    $('#location_select').removeClass('d-none');
                    $("#location_select").empty();
                    var location = '{{ \Illuminate\Support\Facades\Session::get('business_branch')->address }}';
                    @php
                        $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
                    @endphp
                    @foreach($business_branches as $branch)
                    $('#location_select').append($('<option>',
                        {
                            value: '{{ $branch->address }}',
                            text : '{{ $branch->address }}'
                        }));
                    @endforeach
                        break;
                case 'onsite':
                    $('#location_select').addClass('d-none');
                    $('#location').removeClass('d-none');
                    var location = $('#c-location').text();
                    location = location === '----' ? '' : location
                    $('#location').val(location);
                    break;
                case 'pickup':
                    $('#location_select').addClass('d-none');
                    $('#location').removeClass('d-none');
                    $('#location').val("");
            }
        });

        function showDetails(data, fault_item=null){
            let customer = JSON.parse(data);
            $('#c-id').val(customer.id);
            $('#c-full-name').text(customer.full_name);
            customer.lead === 1 ? $('#c-lead').removeClass('d-none') : $('#c-lead').addClass('d-none');
            customer.show_history === true ? $('#c-history').removeClass('d-none') : $('#c-history').addClass('d-none');
            let businessName = customer.business_name;
            $('#c-business-name').text(businessName == null ? 'Individual' : businessName).
            removeClass(businessName == null ? 'text-danger' : 'text-info').
            addClass(businessName == null ? 'text-info' : 'text-danger');
            $('#c-phone').text(customer.phone);
            $('#c-email').text(customer.email);
            $('#editCustomerAction').removeClass('d-none');
            let state = customer.state == null ? '' : ', '+customer.state;
            let country = customer.country == null ? '' : ', '+customer.country;
            let post_code = customer.post_code == null ? '' : ', '+customer.post_code;
            let address = customer.address == null ? '----' : customer.address+state+country+post_code;
            $('#c-location').text(address);
            if(fault_item != null){
                $('.addItemModal').addClass('d-none');
                $('#item_details').removeClass('d-none');
                $('#item-text').text(fault_item.description);
                $('input[name="item_description"]').val(fault_item.description);
                $('#item-problem').text(fault_item.detailed_problem);
                $('textarea[name="detailed_problem"]').val(fault_item.detailed_problem);
                let attributes = JSON.parse(fault_item.attributes);
                $.each(attributes, function (key, value) {
                    $('#attributes_section').append(`
                        <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold me-1 mb-1"> ${key} - ${value}</span>
                    `);
                });
            }

            $('#calendarModal').modal('toggle');
            $("#closeSearchCustomerModal").click();
            $('#customer_details').removeClass('d-none');
            $('.c-add-request-btn').hide();
            $('#customer-error').hide();
        }

        $('#editCustomerAction').on('click', function (){
            $('#calendarModal').modal('toggle');
            $('#searchCustomerModal').modal('show');
        });

        $('#other-action').click(function (){
            let element = $('#other-actions-section');
            if (element.hasClass('d-none')){
                $('#other-actions-section').removeClass('d-none')
                $(this).text('- Other Attributes')
            }else{
                $('#other-actions-section').addClass('d-none')
                $(this).text('+ Other Attributes')
            }
        });

        function submitForm(actionType="none"){
           if ($('#customer_details').hasClass('d-none')) {
               if($('#customer_details').hasClass('d-none')) $('#customer-error').removeClass('d-none');
               showError();
               return;
           }
            if($("#appointment-form").valid()){
                var notes = [];
                if($('#appointment-note-input').val() !== ""){
                    notes.push(`Appointment Note`+`|`+getCurrentUser()+`|`+getCurrentTime()+`|`+$('#appointment-note-input').val()+`|`+false);
                }

                var itemAttributes = {};
                $('.other_attribute').each(function() {
                    var input = $(this);
                    var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                    itemAttributes[label] = input.val(); // Get the value of the input field
                });
                var form = document.forms.namedItem("appointment-form");
                var formData = new FormData(form);
                formData.append('save_next_action', actionType);
                formData.append('notes', JSON.stringify(notes));
                formData.append('item_description', $('#item_description').val());
                formData.append('order_type', $('#order_type_input').val());
                formData.append('detailed_problem', $('#detailed_problem').val());
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('add_to_member_calendar', $('#add_to_member_calendar').is(':checked'));
                formData.append('location', $("#appointment_type").val() === 'instore' ? $('#location_select').val() : $('#location').val());
                if(!$('#team').val()){
                    formData.append('team', $('#team').val() ?? '{{ app('user')->id }}');
                }
                storeAppointment(formData, actionType);
            }
        }

        function updateForm(){
            if($("#appointment-form").valid()){
                var notes = [];
                notes.push(`Appointment Note`+`|`+getCurrentUser()+`|`+getCurrentTime()+`|`+$('#appointment-note-input').val()+`|`+false)
                var itemAttributes = {};
                $('.other_attribute').each(function() {
                    var input = $(this);
                    var label = input.closest('.col-12').find('label').text().trim(); // Find associated label and get its text
                    itemAttributes[label] = input.val(); // Get the value of the input field
                });
                var form = document.forms.namedItem("appointment-form");
                var formData = new FormData(form);
                formData.append('notes', JSON.stringify(notes));
                formData.append('detailed_problem', $('#detailed_problem').val());
                formData.append('item_other_attributes', JSON.stringify(itemAttributes));
                formData.append('add_to_member_calendar',$('#add_to_member_calendar').is(':checked'));
                formData.append('location',$("#appointment_type").val() === 'instore' ? $('#location_select').val() : $('#location').val());
                if(!$('#team').val()){
                    formData.append('team', $('#team').val() ?? '{{ app('user')->id }}');
                }
                storeAppointment(formData);
            }
        }

        function storeAppointment(formData, actionType){
            $.ajax({
                type: 'POST',
                url: '{{ route('requests.store') }}',
                processData: false,
                contentType: false,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (xhr) {
                    showSuccess();
                    $("#submit-btn").html("Update");
                    if(actionType === 'start-checkin'){
                        window.location.href = '{{ route('checkin.index') }}/'+xhr.checkin.id+'/edit';
                        return;
                    }
                    window.location.href = '{{ route('schedule') }}';
                },

                error: function (xhr){
                    showError();
                    if(xhr.status === 422){
                        let errors = xhr.responseJSON['errors'];
                        let inputs = Object.keys(errors);
                        if(jQuery.inArray("customer_id", inputs) !== -1){
                            $('#customer-error').removeClass('d-none');
                            window.scrollTo(0, 0);
                        }else{
                            $('#customer-error').addClass('d-none');
                        }
                    }
                }
            });
        }

        function getCurrentUser(){
            return '{{app('user')->full_name}}';
        }
        function getCurrentTime(){
            return '{{ \Illuminate\Support\Carbon::now()->format('M d Y, g:i A') }}';
        }
    </script>
@endsection

