@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('vendor.index') }}';"><b>Vendor</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($vendor) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <div class="card min-height-full-body">
        <div class="card-body">
            <form id="vendor_form" action="{{ isset($vendor) ? route('vendor.update', $vendor) : route('vendor.store')}}"  method="post" class="text-left" name="vendor_form" role="form">
                @csrf
                @if( isset($vendor))
                    @method('PUT')
                @endif
                <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Vendor Details</p>
                <div class="row mb-2">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                        <input list="businesses" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Name" name="name" value="{{ old('name', $vendor->name ?? '') }}" required>
                        @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                    <div class="col-3">
                        <div class="form-check form-switch mt-4 d-flex align-items-center">
                            <input class="form-check-input" type="checkbox" name="allow_net_payments" {{ isset($vendor) && $vendor->receive_text ? 'checked' : '' }}>
                            <label class="col-form-label-sm ms-2">Allow Net Payments (Coming Soon)</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        <label class="col-form-label-sm">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email', $vendor->email ?? '') }}" required>
                        @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                    <div class="col-3">
                        <label class="col-form-label-sm">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm business_phone @error('phone') is-invalid @enderror" placeholder="Phone" name="phone" value="{{ old('phone', $vendor->phone ?? '') }}" required>
                        @error('phone') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                    <div class="col-3">
                        <label class="col-form-label-sm">Secondary Phone</label>
                        <input type="text" class="form-control form-control-sm secondary_phone_business  @error('secondary_phone') is-invalid @enderror" placeholder="Secondary Phone" name="secondary_phone" value="{{ old('phone', $vendor->secondary_phone ?? '') }}">
                        @error('secondary_phone') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                    <div class="col-3">
                        <label class="col-form-label-sm">Website</label>
                        <input type="text" class="form-control form-control-sm secondary_phone_business" placeholder="Website" name="website" value="{{ old('website', $vendor->website ?? '') }}">
                    </div>
                </div>
                <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Address Details</p>
                <div class="row mt-2">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Address</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" value="{{ old('address', $vendor->address ?? '') }}">
                    </div>
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">State</label>
                        <input type="text" class="form-control form-control-sm" placeholder="State" name="state" value="{{ old('state', $vendor->state ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">City</label>
                        <input type="text" class="form-control form-control-sm" placeholder="City" name="city" value="{{ old('city', $vendor->city ?? '') }}">
                    </div>
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="post_code" value="{{ old('post_code', $vendor->post_code ?? '') }}">
                    </div>
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Country</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Country" name="country" value="{{ old('country', $vendor->country ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Representative Details</p>
                        <div class="row">
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="First Name" name="representative_first_name" value="{{ old('representative_first_name', $vendor->representative_first_name ?? '') }}">
                            </div>
                            <div class="col-3">
                                <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Last Name" name="representative_last_name" value="{{ old('representative_last_name', $vendor->representative_last_name ?? '') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                    <input type="email" class="form-control form-control-sm @error('representative_email') is-invalid @enderror" placeholder="Email" name="representative_email" value="{{ old('representative_email', $vendor->representative_email ?? '') }}">
                                    @error('representative_email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                </div>
                            </div>
                            <div class="col-3">
                                <div>
                                    <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                    <input type="text" class="form-control form-control-sm representative_phone @error('representative_phone') is-invalid @enderror" placeholder="Phone"  name="representative_phone" value="{{ old('representative_phone', $vendor->representative_phone ?? '') }}">
                                    @error('representative_phone') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 d-flex justify-content-end">
                                <a href="{{ route('vendor.index') }}" class="btn bg-gradient-faded-dark text-white">Cancel</a>
                                <button type="submit" class="btn bg-gradient-success ms-2 click-once"> {{ isset($vendor) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
