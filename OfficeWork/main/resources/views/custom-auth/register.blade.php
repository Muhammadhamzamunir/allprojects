@extends('layouts.app')

@section('content')
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg blur blur-rounded top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
                    <div class="container-fluid pe-0">
                        <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 ">
                            Fixitize
                        </a>
                        <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
                          <span class="navbar-toggler-icon mt-2">
                            <span class="navbar-toggler-bar bar1"></span>
                            <span class="navbar-toggler-bar bar2"></span>
                            <span class="navbar-toggler-bar bar3"></span>
                          </span>
                        </button>
                        <div class="collapse navbar-collapse" id="navigation">
                            <ul class="navbar-nav mx-auto ms-xl-auto me-xl-7">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center me-2 active" aria-current="page"></a>
                                </li>
                            </ul>
                            <li class="nav-item d-flex align-items-center">
                                <a class="btn btn-round btn-sm mb-0 btn-outline-primary me-2" target="_blank">Beta Version</a>
                            </li>
                        </div>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>
        </div>
    </div>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-90">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-6">
                                <div class="card-header pb-0 text-left bg-transparent">
                                    <h3 class="font-weight-bolder text-info text-gradient">Welcome!</h3>
                                    <p class="mb-0 text-sm">Fixitize, a Software for Repair Businesses</p>
                                </div>
                                <div class="card-body">
                                    <form id="register-form" action="{{ route('register') }}" method="post" role="form">
                                        @csrf
                                        <p class="text-dark font-weight-bolder mt-3 mb-3">Business Owner Details</p>
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 mb-2">
                                                <label for="first_name" class="col-form-label-sm">First Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" placeholder="First Name" name="first_name" value="{{ old('first_name') }}" required>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 mb-2">
                                                <label for="last_name" class="col-form-label-sm">Last Name</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Last Name" name="last_name" value="{{ old('last_name') }}">
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <label for="email" class="col-form-label-sm">Email <span class="text-danger">*</span>
                                                    <i class="fas fa-info-circle" data-toggle="tooltip" data-placement="right" title="This will be the login email."></i>
                                                </label>
                                                <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email') }}" required>
                                                @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <label for="phone" class="col-form-label-sm">Phone<span class="text-danger">*</span></label>
                                                <input type="tel" class="form-control form-control-sm phone @error('phone')is-invalid @enderror" placeholder="Business Phone" name="phone" value="{{ old('phone') }}">
                                                @error('phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label for="password" class="col-form-label-sm">Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control form-control-sm" placeholder="Password" name="password" value="{{ old('password') }}" required>
                                        </div>
                                        <div class="mb-2">
                                            <label for="password_confirmation" class="col-form-label-sm">Confirm Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control form-control-sm" placeholder="Confirm Password" name="password_confirmation" value="{{ old('password_confirmation') }}" required>
                                        </div>
                                        <br>
                                        <p class="text-dark font-weight-bolder mt-3 mb-3">Business Details</p>
                                        <div>
                                            <div class="row mb-2">
                                                <div class="col-xl-6 col-lg-6 col-md-6">
                                                    <label for="business_name" class="col-form-label-sm">Business Name <span class="text-danger">*</span></label>
                                                    <input list="businesses" class="form-control form-control-sm" placeholder="New Business Name" name="business_name" value="{{ old('business_name') }}" required>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6">

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-md-6">
                                                    <label for="business_email" class="col-form-label-sm">Business Email <span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control form-control-sm @error('business_email') is-invalid @enderror" placeholder="Business Email" name="business_email" value="{{ old('business_email') }}" required>
                                                    @error('business_email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6">
                                                    <label for="business_phone" class="col-form-label-sm">Business Phone<span class="text-danger">*</span></label>
                                                    <input type="tel" class="form-control form-control-sm business_phone @error('business_phone') is-invalid @enderror" placeholder="Business Phone" name="business_phone" value="{{ old('business_phone') }}" required>
                                                    @error('business_phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <label for="address" class="col-form-label-sm">Address <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" value="{{ old('address') }}" required>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <label for="business_email" class="col-form-label-sm">Branch Name</label>
                                                    <input type="text" class="form-control form-control-sm" placeholder="Branch Name" name="branch_name" value="{{ old('branch_name') }}">
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                    <label for="country" class="col-form-label-sm">Country <span class="text-danger">*</span></label>
                                                    <select class="form-control form-control-sm" id="countries" name="country" required>
                                                        <option disabled selected>Select Country</option>
                                                    </select>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                    <label for="state" class="col-form-label-sm">State <span class="text-danger">*</span></label>
                                                    <select class="form-control form-control-sm" id="states" name="state" required>
                                                        <option disabled selected>Select State</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                    <label for="city" class="col-form-label-sm">City <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm" name="city" placeholder="e.g Sydney" value="{{ old('city') }}" required>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                    <label for="postcode" class="col-form-label-sm">Postcode <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm" name="postcode" placeholder="e.g 40100" value="{{ old('postcode') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-check form-check-info text-left">
                                            <input class="form-check-input" type="checkbox" id="terms_conditon">
                                            <label class="form-check-label" for="terms_conditon">
                                                I agree the <a href="javascript:;" class="text-dark font-weight-bolder">Terms and Conditions</a>
                                            </label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="submit" class="btn bg-gradient-dark w-100 my-4 mb-2 disabled">Register</button>
                                        </div>
                                        <p class="text-sm mt-3 mb-0">Already have an account? <a href="#" class="text-dark font-weight-bolder">Sign in</a></p>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="position-absolute top-0 h-100 d-md-block d-none">
                                <div class="bg-cover position-absolute fixed-top ms-auto h-100 z-index-0"
                                     style="background-image:url('../assets/img/curved-images/19198999.jpg')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- -------- START FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
    <footer class="footer py-1">
        <div class="container">

            <div class="row">
                <div class="col-8 mx-auto text-center">
                    <p class="mb-0 text-secondary text-sm">
                        Copyright © <script>
                            document.write(new Date().getFullYear())
                        </script> <span class="font-weight-bold">Fixitize</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <script>
        let business_phone, phone;
        $(window).on('load', function() {
            $.getJSON( "{{ asset('assets/json/countries.json') }}", function( data ) {
                $.each( data, function( key, val ) {
                    $('#countries').append(`<option value="${val.iso2}">${val.emoji} ${val.name}</option>`);
                });
            });
            business_phone = initilizeInputTel(document.querySelector(".business_phone"), 'business_phone_number');
            phone = initilizeInputTel(document.querySelector(".phone"), 'phone_number');
        });

        $('#terms_conditon').on('change', function (){
            $('#terms_conditon').is(":checked") ? $('#submit').removeClass('disabled') : $('#submit').addClass('disabled');
        });


        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");

        $('form[id="register-form"]').validate({
            rules: {
                first_name: {
                    required: true,
                    special_char: true,
                },
                last_name: {
                    special_char: true,
                },
                branch_name: {
                    special_char: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                password: {
                    minlength: 8,
                },
                password_confirmation: {
                    minlength: 8,
                }
            },
            messages: {
                email: {
                    email: 'Enter a valid email'
                },
            },
            submitHandler: function(event) {
                $("input[name='business_phone']").val(business_phone.getNumber(intlTelInputUtils.numberFormat.E164));
                $("input[name='phone']").val(phone.getNumber(intlTelInputUtils.numberFormat.E164));
                $('#loaderModal').modal('show')
                event.preventDefault();
                form.submit();
            }
        });

        // $("form").submit(function() {
        //     $("input[name='business_phone']").val(business_phone.getNumber(intlTelInputUtils.numberFormat.E164));
        // });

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
    </script>
@endsection
