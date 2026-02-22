@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"  onclick="javascript:window.location='{{ route('customers.index') }}';"><i class="fas fa-users me-1"></i><b>Customers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($customer) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="individual_form" name="individual_form" action="{{ isset($customer) ? route('customers.update', $customer->id) : route('customers.store')  }}" method="post" role="form">
                        @csrf
                        @if(isset($customer))
                            @method('PUT')
                        @endif
                        <div class="row mb-2">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Customer Type</label>
                                <select class="form-control form-control-sm" name="type" id="customer_type">
                                    <option value="individual" {{ isset($customer) && $customer->type == "individual" ? 'selected' : '' }}>Individual</option>
                                    <option value="business" {{ isset($customer) && $customer->type == "business" ? 'selected' : 'd-none' }}>Business</option>
                                </select>
                            </div>
                        </div>
                        <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Customer Details</p>
                        <div class="row mb-2">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="first_name" placeholder="First Name" name="first_name" value="{{ old('first_name', $customer->first_name ?? '') }}">
                            </div>
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="last_name" placeholder="Last Name" name="last_name" value="{{ old('last_name', $customer->last_name ?? '') }}">
                            </div>
                            <div class="col-3">
                                <div class="form-check form-switch mt-4 d-flex align-items-center">
                                    <input class="form-check-input" type="checkbox" name="store_credits" {{ isset($customer) && $customer->store_credits ? 'checked' : '' }}>
                                    <label class="col-form-label-sm ms-2">Allow Store Credits</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                                <input list="businesses" class="form-control form-control-sm @error('business_name') is-invalid @enderror" placeholder="New Business Name"  name="business_name" value="{{ old('business_name', $customer->business_name ?? '') }}">
                                @error('business_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                            </div>
                        </div>
                        <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Contact Details</p>
                        <div class="row">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-sm w-100 @error('email') is-invalid @enderror" id="email" placeholder="Email" name="email" value="{{ old('email', $customer->email ?? '') }}" required>
                                @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                            </div>
                            <div class="col-3">
                                <div>
                                    <label for="firstNameInput" class="col-form-label-sm">Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm w-100  @error('phone') is-invalid @enderror individual_phone" placeholder="Phone" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" required>
                                    @error('phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                </div>
                                <div class="d-flex align-items-center justify-content-end">
                                    <label class="col-form-label-sm">Receive Texts Alerts</label>
                                    <div class="form-check ms-2">
                                        <input name="receive_texts" class="form-check-input" type="checkbox" {{ isset($customer) && $customer->receive_texts ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <label class="col-form-label-sm">Secondary Phone</label>
                                <input type="text" class="form-control form-control-sm  @error('secondary_phone') is-invalid @enderror individual_secondary_phone" placeholder="Secondary Phone" name="secondary_phone" value="{{ old('secondary_phone', $customer->secondary_phone ?? '') }}">
                                @error('secondary_phone') <span class="text-red-warning" role="alert"><strong>{{ $message }}</strong></span> @enderror

                            </div>
                        </div>
                        <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Address Details</p>
                        <div class="row">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Address</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" value="{{ old('address', $customer->address ?? '') }}">
                            </div>
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">State</label>
                                <input type="text" class="form-control form-control-sm" placeholder="State" name="state" value="{{ old('state', $customer->state ?? '') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">City</label>
                                <input type="text" class="form-control form-control-sm" placeholder="City" name="city" value="{{ old('city', $customer->city ?? '') }}">
                            </div>
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="post_code" value="{{ old('post_code', $customer->post_code ?? '') }}">
                            </div>
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Country</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Country" name="country" value="{{ old('country', $customer->country ?? '') }}">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-12 d-flex justify-content-end">
                                <button type="button" onclick="javascript:window.location='{{ isset($customer) ? route('customers.profile', $customer) : route('customers.index') }}'" class="btn bg-gradient-faded-dark text-white">Close</button>
                                <button type="submit" class="btn bg-gradient-dark ms-2">Save</button>
                            </div>
                        </div>
                    </form></div>
            </div>
        </div>
    </div>
<script type="text/javascript">
    let individual_phone, individual_secondary_phone, business_phone, business_secondary_phone;
    $(window).on('load', function() {
        individual_phone = initilizeInputTel(document.querySelector(".individual_phone"), 'individual_phone_number');
        individual_secondary_phone = initilizeInputTel(document.querySelector(".individual_secondary_phone"), 'individual_secondary_phone_number');
    });

    $('form[id="individual_form"]').validate({
        rules: {
            first_name: { required: true, special_char: true },
            last_name: { special_char: true },
            email: {required: true, email: true },
            individual_phone: {required: true },
            business_name: {special_char: true },
            representative_email: {email: true },
        },
        submitHandler: function(form) {
            $("input[name='phone']").val(individual_phone.getNumber(intlTelInputUtils.numberFormat.E164));
            $("input[name='secondary_phone']").val(individual_secondary_phone.getNumber(intlTelInputUtils.numberFormat.E164));
            form.submit();
        }
    });
</script>
@endsection
