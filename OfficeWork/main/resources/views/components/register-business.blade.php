@php
    $business = app('branch')
@endphp
<div class="modal fade" id="business_info_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark font-weight-bolder">Business Information</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="business_form" name="business_form" method="post" action="{{ route('business.store')}}">
                    @csrf
                    <div class="p-3">
                        <div class="row mb-2">
                            <div class="col-xl-4 col-lg-48 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                                <input list="businesses" class="form-control form-control-sm" placeholder="New Business Name"  name="business_name" value="{{ isset($customer) ? $customer->business_name : '' }}" required>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Business Email</label>
                                <input type="email" class="form-control form-control-sm" placeholder="Business Email" name="business_email" value="{{ isset($customer) ? $customer->email : '' }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Business Phone</label>
                                <input type="tel" class="form-control form-control-sm phonecode" placeholder="Business Phone" name="business_phone" value="{{ isset($customer) ? $customer->phone : '' }}">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Address1</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Address1" name="address" value="{{ isset($customer) ? $customer->address1 : '' }}" required>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Address2</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Address2" name="address2" value="{{ isset($customer) ? $customer->address2 : '' }}" required>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="countryInput" class="col-form-label-sm">Country</label>
                                <select class="form-control form-control-sm" id="countries" name="country">
                                    <option disabled selected>Select Country</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">State</label>
                                <select class="form-control form-control-sm" id="states" name="state">
                                    <option disabled selected>Select State</option>
                                </select>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">City</label>
                                <select class="form-control form-control-sm" id="cities" name="city">
                                    <option disabled selected>Select City</option>
                                </select>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                <select class="form-control form-control-sm" id="postcode" name="postcode">
                                    <option disabled selected>Select Postcode</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mt-4 d-flex justify-content-end">
                                <a class="btn bg-gradient-faded-dark text-white">Cancel</a>
                                <button type="submit" id="submit-btn" class="btn bg-gradient-success ms-2"> {{ isset($checkin) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(window).on('load', function() {
        if(!'{{ isset($business) }}'){
            $('#business_info_modal').modal('show');
        }

        $.getJSON( "{{ asset('assets/json/countries.json') }}", function( data ) {
            $.each( data, function( key, val ) {
                $('#countries').append(`<option value="${val.iso2}">${val.emoji} ${val.name}</option>`);
            });
        });

    });

    $('#countries').on('change', function (){
        $('#states').empty();
        $('#cities').empty();
        $('#postcode').empty();

        var settings = {
            "url": `https://api.countrystatecity.in/v1/countries/${this.value}/states`,
            "method": "GET",
            "headers": {
                "X-CSCAPI-KEY": "UDhINEh1SVpyU1dxN085bmZkSHR0UzgzalQ1Qk9ZSG5NellQUThsQg=="
            },
        };

        $.ajax(settings).done(function (response) {
            $('#states').empty();
            response.forEach(function(data){
                $('#states').append(`<option value="${data.iso2}">${data.name}</option>`);
            });
        });
    });

    $('#states').on('change', function (){
        var settings = {
            "url": `https://api.countrystatecity.in/v1/countries/${$('#countries').val()}/states/${this.value}/cities`,
            "method": "GET",
            "headers": {
                "X-CSCAPI-KEY": "UDhINEh1SVpyU1dxN085bmZkSHR0UzgzalQ1Qk9ZSG5NellQUThsQg=="
            },
        };

        $.ajax(settings).done(function (response) {
            $('#cities').empty();
            response.forEach(function(data){
                $('#cities').append(`<option value="${data.name}">${data.name}</option>`);
            });
        });
    });

    $('#cities').on('change', function (){
        var settings = {
            "url": `http://api.geonames.org/postalCodeSearchJSON?placename=${$('#cities').val().toLowerCase()}&country=${$('#countries').val()}&username=zeeali992`,
            "method": "GET",
        };

        $.ajax(settings).done(function (response) {
            $('#postcode').empty();
            response.postalCodes.forEach(function(data){
                $('#postcode').append(`<option value="${data.postalCode}">${data.postalCode}</option>`);
            });
        });
    });

    var phone_number = window.intlTelInput(document.querySelector(".phonecode"), {
        separateDialCode: true,
        preferredCountries:["au"],
        hiddenInput: "phone",
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/utils.js"
    });

    $("form").submit(function() {
        var full_number = phone_number.getNumber(intlTelInputUtils.numberFormat.E164);
        $("input[name='Phone']").val(full_number);
    });
</script>
