@extends('layouts.app')

@section('content')
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg blur blur-rounded top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
                    <div class="container-fluid pe-0">
                        <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{ route('login') }}">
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
                                    <a class="nav-link d-flex align-items-center me-2 active" aria-current="page" {{ route('login') }}>
                                    </a>
                                </li>
                            </ul>
                            <li class="nav-item d-flex align-items-center">
                                <a class="btn btn-round btn-sm mb-0 btn-outline-primary me-2" target="_blank" href="{{ route('login') }}">Beta Version</a>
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
                                    <h3 class="font-weight-bolder text-info text-gradient">Welcome</h3>
                                    <p class="mb-0 text-sm text-secondary">Fixitize, Gadget Repair Shop Software</p>
                                </div>
                                <div id="form-section" class="card-body">
                                    @if($errors->any())
                                        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                                    @endif
                                        <form method="post" id="demo-form" name="demo-form" role="form text-left">
                                            @csrf
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-md-6 mb-2">
                                                    <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                                    <input type="text" class="form-control form-control-sm" placeholder="First Name" name="first_name">
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 mb-2">
                                                    <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                                    <input type="text" class="form-control form-control-sm" placeholder="Last Name" name="last_name">
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                                <input type="email" class="form-control form-control-sm" placeholder="Email" name="email">
                                            </div>
                                            <p class="text-dark font-weight-bolder mt-3 mb-3">Business Details</p>
                                            <div>
                                                <div class="row mb-2">
                                                    <div class="col-12">
                                                        <label for="detailed_problem" class="col-form-label-sm">What Items do you Repair?</label><br>
                                                        <div class="d-flex flex-wrap">
                                                            <div class="form-check float-end me-2">
                                                                <input name="phones" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-mobile-alt me-1"></i>Phones</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="computers" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-laptop me-1"></i>Computers</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="tablets" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-tablet-alt me-1"></i>Tablets</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="drones" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-camera me-1"></i>Cameras</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="jewelry" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-gem me-1"></i>Jewelry</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="watches" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-stopwatch me-1"></i>Watches</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input name="consoles" class="item form-check-input" type="checkbox">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-dumpster me-1"></i>Consoles</span>
                                                            </div>
                                                            <div class="form-check float-end me-2">
                                                                <input class="form-check-input" type="checkbox" id="other">
                                                                <span class="text-xs font-weight-bold"><i class="fas fa-ellipsis-h me-1"></i>Other</span>
                                                            </div>
                                                        </div>
                                                        <input type="text" id="other_item" class="form-control form-control-sm d-none mt-2" placeholder="Other Items" name="other_item">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <label for="detailed_problem" class="col-form-label-sm">Anything else you would like us to know?</label><br>
                                                        <textarea id="detailed_problem" name="additional" class="w-100" rows="2"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center">
                                                <button type="button" id="submit-btn" class="btn bg-gradient-dark w-100 my-4 mb-2">Request Demo</button>
                                            </div>
                                            <p class="text-sm mt-3 mb-0">Already have an account? <a href="{{ route('login') }}" class="text-dark font-weight-bolder">Login</a></p>
                                        </form>
                                </div>

                                <div id="success-section" class="d-none mt-2">
                                    <div class="card">
                                        <div class="card-body p-3">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="d-flex flex-column h-100">
                                                        <h5 class="font-weight-bolder">Thank you for your interest.</h5>
                                                        <p class="mb-5 text-secondary text-sm">Your request for a demo has been successfully received. Our team is excited and will get in touch with you shortly.</p>
                                                        <a class="text-body text-sm font-weight-bold mb-0 icon-move-right mt-auto" href="https://fixitize.com/">
                                                            Back to Website
                                                            <i class="fas fa-arrow-right text-sm ms-1" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                        Copyright © {{ \Illuminate\Support\Carbon::now()->year }} <span class="font-weight-bold">Fixitize</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <x-loader></x-loader>
    <script>


        $('#other').on('change', function (){
            if($('#other').is(':checked')){
                $('#other_item').removeClass('d-none');
            }else{
                $('#other_item').addClass('d-none');
            }
        });
        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }

            const specialChars = /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~\s]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");

        $('form[id="demo-form"]').validate({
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
            },
            messages: {
                email: {
                    email: 'Enter a valid email'
                },
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
        $("#submit-btn").on("click", function() {
            let items = [];
            $(".item").each(function (){
                if($(this).is(':checked')){
                    items.push($(this).attr('name'));
                }
            });
            items.push($('#other_item').val());

            if($("#demo-form").valid()){
                var form = document.forms.namedItem("demo-form");
                var formData = new FormData(form);
                formData.append('items', items);
                $.ajax({
                    type:  '{{ 'POST' }}',
                    url: '{{ route('demo.create') }}',
                    processData: true,
                    data: Object.fromEntries(formData),
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},

                    beforeSend: function(){
                        setTimeout( $('#loaderModal').modal('show'), 2000);
                    },
                    success: function () {
                        $('#loaderModal').modal('hide');
                        $("#submit-btn").html("Update");
                        $('#success-section').removeClass('d-none');
                        $('#form-section').addClass('d-none');
                        showSuccess();
                    },

                    error: function (xhr,status,error){
                        $('#loaderModal').modal('hide');
                        if(xhr.status == 422){
                            let keys = Object.keys(xhr.responseJSON['errors']);
                        }
                        showError();
                    }
                });
            }
        });
        function showSuccess(){
            let myAlert = document.querySelector('.toast-success');
            let bsAlert = new bootstrap.Toast(myAlert);
            bsAlert.show();
        }

        function showError(){
            let myAlert = document.querySelector('.toast-error');
            let bsAlert = new bootstrap.Toast(myAlert);
            bsAlert.show();
        }
    </script>
    <!-- -------- END FOOTER ------- -->
@endsection
