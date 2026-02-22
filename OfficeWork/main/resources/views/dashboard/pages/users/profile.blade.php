@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Profile</b></li>
@endsection
@section('page-content')
    @php
        $business_branch = app('user')->business_branch_users->first();
        $business = $business_branch->business;
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body card-body">
                <div class="row gx-4 align-items-center">
                    <div class="col-auto d-flex flex-column align-items-center">
                        <div class="avatar avatar-xl position-relative">
                            <div class="icon icon-shape bg-gradient-dark shadow text-center border-radius-md">
                                <i class="fa fa-user text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                        <a href="{{ route('settings.users.edit', ['user' => app('user')->id, 'redirect'=> 'profile']) }}" id="importInventoryAction" class="text-xs"><u class="opacity-7">Edit Profile</u></a>
                    </div>
                    <div class="col-auto my-auto">
                        <div class="h-100">
                            <h5 class="mb-1">
                                {{ app('user')->fullname }}
                            </h5>
                            <p class="mb-0 font-weight-normal text-sm mt-1">
                                <i class="far fa-envelope"></i> {{ app('user')->email }}
                                <br>
                                <i class="fas fa-mobile-alt"></i> {{ app('user')->phone }}
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                        <div class="col-auto my-auto">
                            <div class="h-100">
                                {!! QrCode::size(100)->generate(app('user')->email.' | '.app('user')->password); !!}
                                <br>
                                <a href="{{ route('settings.qr.download') }}" class="text-xs"><i class="fas fa-download"></i> <u class="opacity-7">Download QR</u></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row px-4">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <form id="pin-form" action="{{ route('settings.pin.change') }}" method="post">
                            @csrf
                            <div class="numbers">
                                <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Change your Pin Code</p>
                                <br>
                                @if (session('success'))
                                    <small class="text-success text-xs p-0" role="alert"><strong>{{ session('success') }}</strong></small>
                                    <br>
                                @endif
                                <small>Please provide only 4-digits pincode</small>
                                <div class="form-group">
                                    <label for="firstNameInput" class="col-form-label-sm">Old Pin Code</label>
                                    <input id="old-pin-field" type="password" placeholder="e.g 3455" value="{{ app('user')->pin }}" class="form-control form-control-sm @error('old_pin') is-invalid @enderror" name="old_pin">
                                    <span class="fa fa-fw fa-eye field-icon old-toggle-password cursor-pointer"></span>
                                    @if($errors->any())
                                        <small class="text-danger text-xs p-0" role="alert"><strong>{{ $errors->first() }}</strong></small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="firstNameInput" class="col-form-label-sm">New Pin Code</label>
                                    <input id="new-pin-field" type="password" placeholder="e.g 3455" class="form-control form-control-sm" name="new_pin">
                                    <span class="fa fa-fw fa-eye field-icon new-toggle-password cursor-pointer"></span>
                                </div>
                                <div class="mb-2 d-flex justify-content-end">
                                    <a class="btn btn-sm bg-gradient-faded-dark text-white">Cancel</a>
                                    <button type="submit" class="btn btn-sm bg-dark text-white ms-2">Change</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <br>
        </div>
    </div>
    <div class="row">
{{--        <div class="col-lg-4">--}}
{{--            <div class="card h-100">--}}
{{--                <div class="card-header pb-0 p-3">--}}
{{--                    <h6 class="mb-0">Platform Settings</h6>--}}
{{--                </div>--}}
{{--                <div class="card-body p-3">--}}
{{--                    <h6 class="text-uppercase text-body text-xs font-weight-bolder">Account</h6>--}}
{{--                    <ul class="list-group">--}}
{{--                        <li class="list-group-item border-0 px-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault" checked>--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Email me when someone follows me</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                        <li class="list-group-item border-0 px-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault1">--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault1">Email me when someone answers on my post</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                        <li class="list-group-item border-0 px-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault2" checked>--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault2">Email me when someone mentions me</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                    <h6 class="text-uppercase text-body text-xs font-weight-bolder mt-4">Application</h6>--}}
{{--                    <ul class="list-group">--}}
{{--                        <li class="list-group-item border-0 px-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault3">--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault3">New launches and projects</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                        <li class="list-group-item border-0 px-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault4" checked>--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault4">Monthly product updates</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                        <li class="list-group-item border-0 px-0 pb-0">--}}
{{--                            <div class="form-check form-switch ps-0">--}}
{{--                                <input class="form-check-input ms-auto" type="checkbox" id="flexSwitchCheckDefault5">--}}
{{--                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault5">Subscribe to newsletter</label>--}}
{{--                            </div>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
    <script type="text/javascript">
        $(".old-toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $('#old-pin-field');
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });

        $(".new-toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $('#new-pin-field');
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });

        $('form[id="pin-form"]').validate({
            rules: {
                old_pin: {
                    required: true,
                    maxlength: 4,
                    minlength: 4,
                    digits: true
                },
                new_pin: {
                    required: true,
                    maxlength: 4,
                    minlength: 4,
                    digits: true
                }
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    </script>
@endsection
