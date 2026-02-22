@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Checklists</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($discount) ? 'Update' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form action="{{ route('store-checklist.store_type') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-12">
                <div class="card min-height-full-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="firstNameInput" class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" placeholder="Checklist Type" name="name" value="{{ isset($discount) ? $discount->name : '' }}" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-3 d-flex justify-content-end">
                                <a href="{{ route('store-checklist.index') }}" class="btn btn-sm bg-gradient-faded-dark text-white">Close</a>
                                <button type="submit" class="btn btn-sm bg-dark text-white ms-2"> {{ isset($discount) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
