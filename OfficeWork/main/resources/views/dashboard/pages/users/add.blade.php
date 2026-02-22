@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.users.index') }}';"><b>Users</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($user) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form id="users-form"
          action="{{ isset($user) ? route('settings.users.update', $user->id) : route('settings.users.store') }}"
          method="post">
        @csrf
        @if(isset($user))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card min-height-full-body">
                    <div class="card-body">
                        <input type="hidden" name="user_id" value="{{ isset($user) ? $user->id : ''}}">
                        <input type="hidden" name="redirect" value="{{ $redirect ?? '' }}">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" placeholder="First Name"
                                       name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" required>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Last Name"
                                       name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-sm 0 @error('email') is-invalid @enderror" placeholder="Email"
                                       name="email" value="{{ old('email', $user->email ?? '') }}" required>
                                @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm phonecode @error('phone') is-invalid @enderror" name="phone"
                                       value="{{ old('phone', $user->phone ?? '') }}" required>
                                @error('phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Joining Date</label>
                                <input type="date" class="form-control form-control-sm" placeholder="Joining Date"
                                       name="joining_date"
                                       value="{{ old('joining_date', (isset($user) ? $user?->created_at->format('Y-m-d') : '')) }}">
                            </div>
                        </div>
                        @if(app('user')->hasRole('business owner') && !isset($redirect))
                            <div class="row">
                                <div class="col-xl-3 col-lg-3 col-md-6 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">Role</label>
                                    @php
                                        $roles = \Spatie\Permission\Models\Role::whereNotIn('name', ['super admin', 'business owner', 'support'])->pluck('name');
                                        if(app('user')->hasRole('business owner')){
                                            $roles = \Spatie\Permission\Models\Role::whereNotIn('name', ['super admin', 'business owner', 'support'])->pluck('name');
                                        }elseif(app('user')->hasRole('store manager')){
                                            $roles = \Spatie\Permission\Models\Role::whereNotIn('name', ['super admin', 'business owner', 'support', 'store manager'])->pluck('name');
                                        }
                                    @endphp
                                    <select class="form-control form-control-sm border-right-corner" name="role"
                                            required>
                                        <option selected disabled>Choose Role</option>
                                        @foreach($roles as $role)
                                            <option
                                                value="{{$role}}" {{  old('role') == $role  ?? isset($user) && $user->roles->first()->name == $role ? 'selected' :'' }}>{{ ucwords($role) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-6 mt-4 d-flex justify-content-end">
                                <a href="{{ route('settings.users.index') }}"
                                   class="btn bg-gradient-faded-dark text-white">Close</a>
                                <button type="submit"
                                        class="btn bg-dark text-white ms-2"> {{ isset($user) ? 'Update' : 'Save' }}
                                    User
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script>
        let phone_number;
        $(window).on('load', function () {
            phone_number = initilizeInputTel(document.querySelector(".phonecode"), 'phone_number');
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
