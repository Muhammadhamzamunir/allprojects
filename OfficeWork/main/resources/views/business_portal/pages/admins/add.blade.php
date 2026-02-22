@extends('business_portal.main')
@section('page-action', 'Create New')
@section('page-title', 'User')
@section('page-content')
    <form action="{{ isset($user) ? route('business-portal.admins.update', $user->id) : route('business-portal.admins.store') }}" method="post">
        @csrf
        @if(isset($user))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-sm-12 col-xs-12 col-lg-8 col-md-8 col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="First Name" name="first_name" value="{{ isset($user) ? $user->first_name : '' }}" required>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Last Name" name="last_name" value="{{ isset($user) ? $user->last_name : '' }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                <input type="email" class="form-control form-control-sm" placeholder="Email" name="email" value="{{ isset($user) ? $user->email : '' }}" required>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                <input type="tel" class="form-control form-control-sm phonecode" placeholder="Phone" name="phone" value="{{ isset($user) ? $user->phone : '' }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                <label for="firstNameInput" class="col-form-label-sm">Username</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Username" name="username" value="{{ isset($user) ? $user->username : '' }}">
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3"></div>
                        </div>admins
                        <div class="mb-3">
                            <label for="firstNameInput" class="col-form-label-sm">Joining Date</label>
                            <input type="date" class="form-control form-control-sm" placeholder="Joining Date" name="joining_date" value="{{ isset($user) ? $user->joining_date : '' }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-xs-12 col-lg-4 col-md-4 col-xl-4">
                <div class="card z-index-0">
                    <div class="card-header border-bottom">
                        <b>Assign Role</b>
                    </div>
                    <div class="card-body">
                        <label for="firstNameInput" class="col-form-label-sm">Designation</label>
                        @php
                                $roles = \Spatie\Permission\Models\Role::whereIn('name', ['support'])->pluck('name');
                        @endphp
                        <select class="form-control form-control-sm border-right-corner" name="role">
                            <option disabled selected>Choose Role</option>
                            @foreach($roles as $role)
                                <option value="{{$role}}">{{ ucwords($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 mt-4 d-flex justify-content-end">
                <a class="btn bg-gradient-faded-dark text-white">Cancel</a>
                <button type="submit" class="btn bg-gradient-success ms-2"> {{ isset($checkin) ? 'Update' : 'Save' }} User</button>
            </div>
        </div>
    </form>
    <script>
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
@endsection
