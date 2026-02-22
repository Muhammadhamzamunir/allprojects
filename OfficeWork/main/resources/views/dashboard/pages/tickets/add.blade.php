@extends('dashboard.main')
@section('page-action', 'Create New')
@section('page-title', 'Ticket')
@section('page-content')
@php $step = "checkedin"; @endphp

<div class="card z-index-0">
    <div class="card-body">
        <div class="tabset px-4">
            <!-- Tab 1 -->
            <input type="radio" name="tabset" id="tab1" aria-controls="work-request" checked>
            <label for="tab1">WORK REQUEST</label>
            <!-- Tab 2 -->
            <input type="radio" name="tabset" id="tab2" aria-controls="checkin">
            <label for="tab2">CHECKIN</label>
            <!-- Tab 3 -->
            <input type="radio" name="tabset" id="tab3" aria-controls="dunkles">
            <label for="tab3">QUOTE</label>

            <div class="tab-panels">
                <section id="work-request" class="tab-panel">
                    <a href="#" class="c-add-request-btn" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u>Add Customer</u></a>
                    <span class="text-end text-danger ms-2 d-none" id="customer-error"><small>* Select Customer </small></span>
                    @if($errors->any())
                    {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                    @endif
                    <form name="checkin" id="checkin-form" onsubmit="event.preventDefault();" method="post" role="form text-left" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <input type="hidden" name="customer_id" id="c-id" value="">
                                <input type="hidden" name="checkin_type" value="walkin">
                                <div class="c-grey-border d-none" id="customer_details">
                                    <div class="m-4">
                                        <div class="mb-3">
                                            <div class="row">
                                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                                    <p class="text-dark font-weight-bolder">Customer Details  </p>
                                                    <p class="text-dark col-form-label-sm" id="c-full-name"></p>
                                                    <p class="text-dark col-form-label-sm" id="c-business-name"></p>
                                                </div>
                                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                                    <p class="text-dark font-weight-bolder">Contact Details</p>
                                                    <p class="text-dark col-form-label-sm" id="c-phone"></p>
                                                    <p class="text-dark col-form-label-sm" id="c-email"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="status" value="created">
                                <br>
                                {{-- Item Details --}}
                                <x-item-details :workRequest="null"></x-item-details>
                                <br>

                                {{-- Diagnostic --}}
                                <x-assessment :workRequest="null" :model="null" :readonly="$readonly"></x-assessment>
                                <br>
                                <x-inventory :showQuote="false"></x-inventory>
                                <br>
                                {{-- Internal Timelines, Notes and Attachments SECTION--}}
                                <x-notes-and-attachment :logs="$logs" :notes="$notes"
                                                        :attachments="$attachments" :ticket="$ticket"></x-notes-and-attachment>
                                <br>
                                <div class="row">
                                    <div class="text-end">
                                        <button type="button" id="cancel-btn" class="btn bg-gradient-faded-dark text-white mb-2 w-lg-10">Cancel</button>
                                        <button type="button" id="submit-btn" class="btn bg-gradient-dark mb-2 w-lg-10">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </section>
                <section id="checkin" class="tab-panel">
                    {{-- Checkin Details --}}
                    <div class="c-grey-border">
                        <div class="m-4">
                            <p class="text-dark font-weight-bolder mt-3 mb-3">Checkin Details</p>
                            <div class="row" id="appointment_details">
                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                    <label id="assign-team-label" class="col-form-label-sm"><a onclick="assignTeam('#assign-team-label', '#admins-list-section')"><u>+ Assign Team</u></a></label>
                                    <div id="users-list-section" class="d-none">
                                        <label class="col-form-label-sm"> Assign Team</label>
                                        <span class="c-users-list"></span>
                                        @php
                                            $users =  \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessUsers();
                                        @endphp
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3 me-lg-5">
                                    <label id="assign-location-label" class="col-form-label-sm"><a onclick="assignTeam('#assign-location-label', '#location-section')"><u>+ Assign Location</u></a></label>
                                    <div id="location-section" class="d-none">
                                        <label for="firstNameInput" class="col-form-label-sm"> Assign Location</label>
                                        <div class="d-flex justify-content-around">
                                            <div class="w-35">
                                                <span class="c-location-list"></span>
                                            </div>
                                            <input type="text" class="form-control form-control-sm w-55" name="location_number" placeholder="Location Number">
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                    <label id="notes-instruction-label" class="col-form-label-sm"><a onclick="assignTeam('#notes-instruction-label', '#notes-instruction-section')"><u>+ Add Notes and Instructions</u></a></label>
                                    <div id="notes-instruction-section" class="d-none">
                                        <label class="col-form-label-sm"> Add Notes and Instructions </label>
                                        <input type="text" id="notes-instruction-input" onkeypress="addNoteKeyCheck(event, '#notes-instruction-input', 'CheckIn')" class="w-100 form-control form-control-sm" value="" placeholder="Write Notes Here" />
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                    <label id="add-accessories-label" class="col-form-label-sm"><a onclick="assignTeam('#add-accessories-label', '#add-accessories-section')"><u>+ Add Accessories Left</u></a></label>
                                    <div id="add-accessories-section" class="d-none">
                                        <label class="col-form-label-sm"> Add Accessories Left </label>
                                        <input type="text" id="accessories-left-input" onkeypress="addNoteKeyCheck(event, '#accessories-left-input', 'Accessories Left')" class="w-100 form-control form-control-sm" value="" placeholder="Write Notes Here" />
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                    <label id="add-customer-parts-label" class="col-form-label-sm"><a onclick="assignTeam('#add-customer-parts-label', '#add-customer-parts-section')"><u>+ Add Customer Parts</u></a></label>
                                    <div id="add-customer-parts-section" class="d-none">
                                        <label class="col-form-label-sm"> Add Customer Parts </label>
                                        <input type="text" id="customer-parts-input" onkeypress="addNoteKeyCheck(event, '#customer-parts-input', 'Customer Parts')" class="w-100 form-control form-control-sm" value="" placeholder="Write Notes Here" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <x-inventory :showQuote="false"></x-inventory>
                    <br>
                    {{-- Internal Timelines, Notes and Attachments SECTION--}}
                    <x-notes-and-attachment :logs="$logs" :notes="$notes"
                                            :attachments="$attachments" :ticket="$ticket"></x-notes-and-attachment>
                    <br>
                    <div class="row">
                        <div class="text-end">
                            <button type="button" id="cancel-btn" class="btn bg-gradient-faded-dark text-white mb-2 w-lg-10">Cancel</button>
                            <button type="button" id="submit-btn" class="btn bg-gradient-dark mb-2 w-lg-10">Submit</button>
                        </div>
                    </div>
                </section>
                <section id="dunkles" class="tab-panel">
                    <h2>6C. Dunkles Bock</h2>
                    <p><strong>Overall Impression:</strong> A dark, strong, malty German lager beer that emphasizes the malty-rich and somewhat toasty qualities of continental malts without being sweet in the finish.</p>
                    <p><strong>History:</strong> Originated in the Northern German city of Einbeck, which was a brewing center and popular exporter in the days of the Hanseatic League (14th to 17th century). Recreated in Munich starting in the 17th century. The name “bock” is based on a corruption of the name “Einbeck” in the Bavarian dialect, and was thus only used after the beer came to Munich. “Bock” also means “Ram” in German, and is often used in logos and advertisements.</p>
                </section>
            </div>

        </div>
    </div>
</div>
{{-- Add Customer Modal --}}
<x-add-customer></x-add-customer>
<x-search-customer></x-search-customer>
<x-search-inventory></x-search-inventory>
<x-add-service-inventory></x-add-service-inventory>

<script>

    function assignTeam(label, section){
        $(section).removeClass('d-none');
        $(label).addClass('d-none');
    }

    var users = new SelectPure(".c-users-list", {
        options: {!! $users->map(function ($user){
        $user->label = $user->full_name;
        $user->value = $user->id;
        return $user;
    })->toJson() !!},
    multiple: true,
        autocomplete: true,
        icon: "fa fa-times", // uses Font Awesome
        inlineIcon: false,
        classNames: dropDownClasses()
    });

    var locations = new SelectPure(".c-location-list", {
        options: [
            {
                label: "Bin",
                value: "bin",
            },
            {
                label: "Shelf",
                value: "shelf",
            },
            {
                label: "Rack",
                value: "rack",
            }
        ],
        classNames: dropDownClasses()
    });

    function dropDownClasses()
    {
        return {
            select: "select-pure__select",
            dropdownShown: "select-pure__select--opened",
            multiselect: "select-pure__select--multiple",
            label: "select-pure__label",
            placeholder: "select-pure__placeholder",
            dropdown: "select-pure__options",
            option: "select-pure__option",
            autocompleteInput: "select-pure__autocomplete",
            selectedLabel: "select-pure__selected-label",
            selectedOption: "select-pure__option--selected",
            placeholderHidden: "select-pure__placeholder--hidden",
            optionHidden: "select-pure__option--hidden",
        }
    }

    $("#submit-btn").on("click", function() {
        var notes = [];
        $("input[class='c-note']").map(function (){
            notes.push($(this).val());
        });

        var link_notes = [];
        $("#link-notes input[type='checkbox']:checked").map(function (){
            link_notes.push($(this).val())
        });

        if($("#checkin-form").valid()){
            var form = document.forms.namedItem("checkin");
            var formData = new FormData(form);
            formData.append('customer_id', $('#c-id').val());
            formData.append('location_type', locations.value());
            formData.append('team', (users.value() === undefined ? [] : [...users.value()]));
            formData.append('item_warranty', $('#item_warranty').is(':checked'));
            formData.append('assessment_required', $('#assessment_required').is(':checked'));
            formData.append('notes', JSON.stringify(notes));
            formData.append('link_notes', link_notes);
            formData.append('quote', JSON.stringify(quoteData()));

            $.ajax({
                type: 'POST',
                url: '{{ route('checkin.store')}}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                beforeSend: function(){
                    // $("#loadProgressSpinner").modal('show');
                },

                complete: function(xhr){
                },
                success: function () {
                    $("#submit-btn").html("Update");
                },

                error: function (xhr){
                    // $("#loadProgressSpinner").modal('hide');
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
    });

    $('.input-images').imageUploader();

    function showDetails(id, name, businessName, email, phone, location){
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
    }

    $('#editCustomerAction').on('click', function (){
        $('#searchCustomerModal').modal('show');
    });

</script>
@endsection
