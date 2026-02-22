@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.locations.index') }}';"><b>Locations</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>{{ isset($branch) ? 'Update' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form id="location-form" name="location-form" action="{{ isset($branch) ? route('settings.locations.update', $branch->id) : route('settings.locations.store') }}" method="post">
        @csrf
        @if(isset($branch))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card min-height-full-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <input type="hidden" id="location_id" name="location_id" value="{{ isset($branch) ? $branch->id : '' }}">
                                <div class="mb-2">
                                    <label for="firstNameInput" class="col-form-label-sm">Branch/Store Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Branch Name" name="branch_name" value="{{ isset($branch) ? $branch->branch_name : '' }}">
                                </div>
                                <div class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input rounded-1" name="main" type="checkbox" {{ old('main') || isset($branch) && $branch->main ? 'checked' : ''}}>
                                        <label class="col-form-label-sm">Main Branch</label>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label for="firstNameInput" class="col-form-label-sm">Email (Secondary Email)</label>
                                    <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" placeholder="Branch Email" name="branch_email" value="{{ isset($branch) ? $branch->branch_email : '' }}">
                                    @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                </div>
                                <div class="mb-2">
                                    <label for="firstNameInput" class="col-form-label-sm">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control form-control-sm branch_phone @error('branch_phone') is-invalid @enderror" placeholder="Branch Phone" name="branch_phone" required value="{{ isset($branch) ? $branch->branch_phone : '' }}">
                                    @error('branch_phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                </div>
                                <div class="mb-2">
                                    <label for="firstNameInput" class="col-form-label-sm">Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" required value="{{ isset($branch) ? $branch->address : '' }}">
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-3 col-md-6">
                                        <label for="countryInput" class="col-form-label-sm">Country <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="countries" name="country" required>
                                            <option disabled selected>Select Country</option>
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-6">
                                        <label for="firstNameInput" class="col-form-label-sm">State <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="states" name="state" required>
                                            <option disabled selected>Select State</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-3 col-lg-3 col-md-6">
                                        <label for="firstNameInput" class="col-form-label-sm">City <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" placeholder="City" name="city" required value="{{ isset($branch) ? $branch->city : '' }}">
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-6">
                                        <label for="firstNameInput" class="col-form-label-sm">Postcode <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="postcode" required value="{{ isset($branch) ? $branch->postcode : '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mt-4 d-flex justify-content-end">
                                <a href="{{ route('settings.locations.index') }}" class="btn bg-gradient-faded-dark text-white">Close</a>
                                <button type="submit" class="btn bg-gradient-dark ms-2">{{ isset($branch) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        let branch_phone;
        $(window).on('load', function() {
            $.getJSON( "{{ asset('assets/json/countries.json') }}", function( data ) {
                let country = '{{ isset($branch) ? $branch->country : ''  }}';
                $.each( data, function( key, val ) {
                    let selected = (val.iso2 === country) ? 'selected' : '';
                    $('#countries').append(`<option value="${val.iso2}" ${selected}>${val.emoji} ${val.name}</option>`);
                });
                $('#countries').trigger('change');
            });
            branch_phone = initilizeInputTel(document.querySelector(".branch_phone"), 'branch_phone_number');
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
                    let selected = (data.iso2 === state) ? 'selected' : '';
                    $('#states').append(`<option value="${data.iso2}" ${selected}>${data.name}</option>`);
                });
            });
        });

        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }

            const specialChars = /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");

        $('form[id="location-form"]').validate({
            rules: {
                branch_name: {
                    required: true,
                    special_char: true,
                },
                branch_email: {
                    required: true,
                    email: true,
                }
            },
            messages: {
                email: {
                    email: 'Enter a valid email'
                },
            },
            submitHandler: function(form) {
                $("input[name='branch_phone']").val(branch_phone.getNumber(intlTelInputUtils.numberFormat.E164));
                form.submit();
            }
        });

    </script>
@endsection
