@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('business.create') }}';"><b>Business Setup</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Edit</b></li>
@endsection
@section('page-content')
    <form id="register-form" action="{{ route('business.update', $business) }}" method="post" role="form" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card min-height-full-body card-body">
            <div class="row">
                <div class="col-8">
                    <p class="text-dark font-weight-bolder mt-3 mb-3">Business Details</p>
                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="business_name" class="col-form-label-sm">Business Name <span class="text-danger">*</span></label>
                            <input list="businesses" class="form-control form-control-sm" placeholder="New Business Name"  name="business_name" value="{{ $business->name }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label for="business_email" class="col-form-label-sm">Business Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-sm" placeholder="Business Email" name="business_email" value="{{ $business->email }}" required>
                        </div>
                        <div class="col-4">
                            <label for="business_phone" class="col-form-label-sm">Business Phone<span class="text-danger">*</span></label>
                            <input type="tel" class="form-control form-control-sm phone" placeholder="Business Phone" name="business_phone" value="{{ $business->phone }}" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-8">
                            <label for="address" class="col-form-label-sm">Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" value="{{ $business->address }}" required>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="country" class="col-form-label-sm">Country <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" id="countries" name="country" required>
                                <option disabled selected>Select Country</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label for="state" class="col-form-label-sm">State <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" id="states" name="state" required>
                                <option disabled selected>Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label for="city" class="col-form-label-sm">City <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="city" placeholder="e.g Sydney" value="{{ $business->city }}" required>
                        </div>
                        <div class="col-4">
                            <label for="postcode" class="col-form-label-sm">Postcode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="postcode" placeholder="e.g 40100" value="{{ $business->postcode }}" required>
                        </div>
                    </div>
                    <br>
                    <p class="text-sm text-capitalize font-weight-bolder">Others</p>
                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="business_name" class="col-form-label-sm">Business Registration Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" placeholder="i.e ABN XX XXX XXX XXX"  name="registration_number" value="{{ $business->registration_number }}" required>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    @error('image') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    @php
                        $image =  $business?->logo ?? null;
                    @endphp
                    <x-business-logo :image="$image"></x-business-logo>
                </div>
            </div>

            <div class="row">
                <div class="col-6 mt-4 d-flex justify-content-end">
                    <a href="{{ route('business.create') }}"
                       class="btn bg-gradient-faded-dark text-white">Close</a>
                    <button type="submit" class="btn bg-dark text-white ms-2">Update Info</button>
                </div>
            </div>
        </div>
    </form>
    <script>
        let phone;
        $(window).on('load', function() {
            $.getJSON( "{{ asset('assets/json/countries.json') }}", function( data ) {
                $.each( data, function( key, val ) {
                    $('#countries').append(`<option value="${val.iso2}" ${val.iso2 === '{{ $business->country }}' ? 'selected' : ''}>${val.emoji} ${val.name}</option>`);
                });
                $('#countries').trigger('change');
            });
            phone = initilizeInputTel(document.querySelector(".phone"), 'phone_number');

            if('{{ session()->has('success') }}' == 1){
                showSuccess();
            }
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
                let state = '{{ isset($branch) ? $branch->state : ''  }}';
                response.forEach(function(data){
                    $('#states').append(`<option value="${data.iso2}"  ${data.iso2 === '{{ $business->state }}' ? 'selected' : ''}>${data.name}</option>`);
                });
            });
        });

        jQuery.validator.addMethod("special_char", function (value, element, param) {
            if (this.optional(element)) {//This is not a 'required' element and the input is empty
                return true;
            }

            const specialChars = /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        }, "Special Characters not allowed");
        $('form[id="users-form"]').validate({
            rules: {
                first_name: {
                    required: true,
                    special_char: true,
                },
                last_name: {
                    special_char: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                },
                joining_date: {
                    required: true
                },
                role: {
                    required: true
                },
            },
            messages: {
                email: {
                    email: 'Enter a valid email'
                },
            },
            submitHandler: function (form) {
                $("input[name='phone']").val(phone_number.getNumber(intlTelInputUtils.numberFormat.E164));
                form.submit();
            }
        });
    </script>
@endsection
