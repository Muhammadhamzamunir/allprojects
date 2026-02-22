@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('services.index') }}';"><b>Services</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($service) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <div class="card min-height-full-body">
        <div class="card-body">
            <form id="vendor_form" action="{{ isset($service) ? route('services.update', $service) : route('services.store')}}"  method="post" class="text-left" name="vendor_form" role="form">
                @csrf
                @if(isset($service))
                    @method('PUT')
                @endif
                <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Service Details</p>
                <div class="row mb-2">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Service Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" name="name" placeholder="Name" value="{{ old('name', $service->name ?? '') }}" required>
                        @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-3">
                        <label for="firstNameInput" class="col-form-label-sm">Charges <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control form-control-sm" name="charges" placeholder="$"  value="{{ old('charges', $service->charges ?? '') }}" required>
                    </div>
                </div>
                <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Discounts & Tax</p>
                <div class="row mb-2 mt-0">
                    <div class="col-3">
                        <div class="d-flex justify-content-between">
                            <label class="col-form-label-sm">Taxclass</label>
                            <div class="form-check">
                                <input class="form-check-input rounded-1" id="taxable" name="taxable" type="checkbox" {{ old('taxable') || (isset($service) && $service->taxable) ? 'checked' : '' }}>
                                <label class="col-form-label-sm">Taxable</label>
                            </div>
                        </div>
                        @php
                            $taxes = \App\Http\Services\Database\TaxService::query()->getTaxClasses();
                        @endphp
                        <select class="form-control form-control-sm border-right-corner" name="tax_class_id" id="taxclass" {{ old('taxable') || (isset($service) && $service->taxable) ? '' : 'disabled' }}>
                            <option value="">None</option>
                            @foreach($taxes as $tax)
                                <option value="{{ $tax->id }}" {{ (old('tax_class_id') == $tax->id) ? 'selected' : (isset($service) && $service->tax_class?->id  == $tax->id ? 'selected' : '') }}> {{ $tax->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-3">
                        <label class="col-form-label-sm"></label>
                        <div class="form-check">
                            <input class="form-check-input rounded-1" name="discounts_allowed" type="checkbox" {{ old('discounts_allowed') || (isset($service) && $service->discounts_allowed) ? 'checked' : '' }}>
                            <label class="col-form-label-sm">Discounts Allowed</label>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('services.index') }}" class="btn bg-gradient-faded-dark text-white">Close</a>
                        <button type="submit" class="btn bg-gradient-dark ms-2 click-once"> {{ isset($vendor) ? 'Update' : 'Save' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        $('#taxable').on('change', function () {
            if ($('#taxable').is(':checked')) {
                $('#taxclass').prop('disabled', false);
            }else {
                $('#taxclass').prop('disabled', true);
            }
        });

    </script>
@endsection
