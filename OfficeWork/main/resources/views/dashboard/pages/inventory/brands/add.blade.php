@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('brands.index') }}';"><b>Brands</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($brand) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <div class="card min-height-full-body">
        <div class="card-body">
            <form id="vendor_form" action="{{ isset($brand) ? route('brands.update', $brand) : route('brands.store')}}"  method="post" class="text-left" role="form">
                @csrf
                @if( isset($brand))
                    @method('PUT')
                @endif
                <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Vendor Details</p>
                <div class="row mb-2">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                        <input list="businesses" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Name" name="name" value="{{ old('name', $brand->name ?? '') }}" required>
                        @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a class="btn bg-gradient-faded-dark text-white" onclick="javascript:window.location='{{ route('brands.index') }}'">Close</a>
                        <button type="submit" class="btn bg-gradient-dark ms-2 click-once"> {{ isset($brand) ? 'Update' : 'Save' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
