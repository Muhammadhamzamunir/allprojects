@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"
        onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> Business Setup</b></li>
@endsection
@section('page-content')
    @php
        $business_branch = app('user')->business_branch_users->first();
        $business = $business_branch->business;
        $business_settings = app('branch')->business->business_settings;
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body card-body">
                <div class="container">
                    <div class="row gx-4 border-dotted pb-2">
                        <div class="col-auto d-flex flex-column align-items-center">
                            <div class="avatar avatar-xl position-relative">
                                <i class="fas fa-building text-dark" style="font-size: 50px;"></i>
                            </div>
                            <a href="{{ route('business.edit', ['business' => app('branch')->business->id]) }}"
                               id="importInventoryAction" class="text-xs"><u class="opacity-7">Edit Business
                                    Info</u></a>
                        </div>
                        <div class="col-auto my-auto">
                            <div class="h-100">
                                <h5 class="mb-1">
                                    {{ $business->name }}
                                </h5>
                                <p class="mb-0 font-weight-bold text-sm text-dark mt-1">
                                    {{ $business_branch->branch_name}}
                                    | <i class="fas fa-map-marked-alt"></i> {{ $business->address }}
                                </p>
                                <p class="mb-0 font-weight-normal text-sm text-dark mt-1">
                                    <i class="far fa-envelope"></i> {{ $business_branch->branch_email }}
                                    <i class="fas fa-mobile-alt ms-3"></i> {{ $business_branch->branch_phone }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <br>
                    <form action="{{ route('business-settings.update', $business_settings->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row border-dotted pb-2">
                            <div class="col-3">
                                <h6>General</h6>
                            </div>
                            <div class="col-9">
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Time Format</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="time_format">
                                                <option value="h:i A" {{ $business_settings->time_format === "h:i A" ? 'selected' : '' }}>
                                                    12-Hour (hh:mm A)
                                                </option>
                                                <option value="H:i" {{ $business_settings->time_format === "H:i" ? 'selected' : '' }}>
                                                    24-Hour (HH:mm)
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $timezones = DateTimeZone::listIdentifiers();
                                @endphp
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Time Zone</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="time_zone">
                                                @foreach ($timezones as $timezone)
                                                    <option value="{{ $timezone }}" {{ $business_settings->time_zone === $timezone ? 'selected' : '' }}>{{ $timezone }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Date Format</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="date_format">
                                                <option value="Y-m-d" {{ $business_settings->date_format === "Y-m-d" ? 'selected' : '' }}>
                                                    ISO (YYYY-MM-DD)
                                                </option>
                                                <option value="m/d/Y" {{ $business_settings->date_format === "m/d/Y" ? 'selected' : '' }}>
                                                    US (MM/DD/YYYY)
                                                </option>
                                                <option value="d/m/Y" {{ $business_settings->date_format === "d/m/Y" ? 'selected' : '' }}>
                                                    European (DD/MM/YYYY)
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Language</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="language">
                                                <option value="english">English (Default)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
{{--                        <br>--}}
{{--                        <div class="row border-dotted pb-2">--}}
{{--                            <div class="col-3">--}}
{{--                                <h6>Notifications</h6>--}}
{{--                            </div>--}}
{{--                            <div class="col-9">--}}
{{--                                <h6 class="text-uppercase text-body text-xs font-weight-bolder">Account</h6>--}}
{{--                                <ul class="list-group">--}}
{{--                                    <li class="list-group-item border-0 px-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault" checked>--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault">Email me when someone follows me</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                    <li class="list-group-item border-0 px-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault1">--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault1">Email me when someone answers on my--}}
{{--                                                post</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                    <li class="list-group-item border-0 px-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault2" checked>--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault2">Email me when someone mentions--}}
{{--                                                me</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                                <h6 class="text-uppercase text-body text-xs font-weight-bolder mt-4">Application</h6>--}}
{{--                                <ul class="list-group">--}}
{{--                                    <li class="list-group-item border-0 px-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault3">--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault3">New launches and projects</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                    <li class="list-group-item border-0 px-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault4" checked>--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault4">Monthly product updates</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                    <li class="list-group-item border-0 px-0 pb-0">--}}
{{--                                        <div class="form-check form-switch ps-0">--}}
{{--                                            <input class="form-check-input ms-auto" type="checkbox"--}}
{{--                                                   id="flexSwitchCheckDefault5">--}}
{{--                                            <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0"--}}
{{--                                                   for="flexSwitchCheckDefault5">Subscribe to newsletter</label>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <br>
                        <div class="row border-dotted pb-2">
                            <div class="col-3">
                                <h6>Pricing</h6>
                            </div>
                            <div class="col-9">
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Default Currency</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="currency">
                                                <option value="USD" {{ $business_settings->currency === "USD" ? 'selected' : '' }}>
                                                    US Dollar (USD) - $
                                                </option>
                                                <option value="AUD" {{ $business_settings->currency === "AUD" ? 'selected' : '' }}>
                                                    Australian Dollar (AUD) - $
                                                </option>
                                                <option value="EUR" {{ $business_settings->currency === "EUR" ? 'selected' : '' }}>
                                                    Euro (EUR) - €
                                                </option>
                                                <option value="GBP" {{ $business_settings->currency === "GBP" ? 'selected' : '' }}>
                                                    British Pound (GBP) - £
                                                </option>
                                                <option value="AED" {{ $business_settings->currency === "AED" ? 'selected' : '' }}>
                                                    Arabic Emirates Dirham (AED) - د.إ
                                                </option>
                                                <option value="JPY" {{ $business_settings->currency === "JPY" ? 'selected' : '' }}>
                                                    Japanese Yen (JPY) - ¥
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Price Format</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="price_format">
                                                <option value="2" {{ $business_settings->price_format === "2" ? 'selected' : '' }}>
                                                    Decimal (Two Places) - e.g., 123.45
                                                </option>
                                                <option value="1" {{ $business_settings->price_format === "1" ? 'selected' : '' }}>
                                                    Decimal (One Place) - e.g., 123.4
                                                </option>
                                                <option value="0" {{ $business_settings->price_format === "0" ? 'selected' : '' }}>
                                                    Integer (No Decimal) - e.g., 123
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Price Rounding</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="price_rounding">
                                                <option value="normal" {{ $business_settings->price_rounding === "normal" ? 'selected' : '' }}>
                                                    Normal - e.g., 23.374 will be 23.37
                                                </option>
                                                <option value="floor" {{ $business_settings->price_rounding === "floor" ? 'selected' : '' }}>
                                                    Floor - e.g., 23.374 will be 23.37
                                                </option>
                                                <option value="ceil" {{ $business_settings->price_rounding === "ceil" ? 'selected' : '' }}>
                                                    Ceil - e.g., 23.374 will be  23.38
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pb-2">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Tax in prices</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="tax_in_price">
                                                <option value="inclusive" {{ $business_settings->tax_in_price === "inclusive" ? 'selected' : '' }}>
                                                    Inclusive
                                                </option>
                                                <option value="exclusive" {{ $business_settings->tax_in_price === "exclusive" ? 'selected' : '' }}>
                                                    Exclusive
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row border-dotted pb-2">
                            <div class="col-3">
                                <h6>Inventory Costing</h6>
                            </div>
                            <div class="col-9">
                                <div class="row pb-2">
                                    <div class="col-3">
                                        <label class="col-form-label-sm">Cost Method</label>
                                        <div class="d-flex justify-content-between">
                                            <select class="form-control form-control-sm border-right-corner" autocomplete="false"
                                                    name="costing_method">
                                                <option value="{{ \App\Enums\CostingTypesEnum::AVERAGE->value }}"
                                                    {{ $business_settings->costing_method ===  \App\Enums\CostingTypesEnum::AVERAGE->value ? 'selected' : '' }}>
                                                    Average Cost (Default)
                                                </option>
                                                <option value="{{ \App\Enums\CostingTypesEnum::FIFO->value }}"
                                                    {{ $business_settings->costing_method ===  \App\Enums\CostingTypesEnum::FIFO->value ? 'selected' : '' }}>
                                                    First In First Out Cost (Coming Soon)
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row pb-2">
                            <div class="col-3">
                                <h6>Receipt Note</h6>
                                <p class="text-sm">Message to be printed on Receipt</p>
                            </div>
                            <div class="col-9">
                                <div class="row">
                                    <div class="col-12">
                                        <label for="receipt_note" class="col-form-label-sm">Note(s)</label><br>
                                        <textarea name="receipt_note" class="w-100 text-xs" rows="4" autocomplete="false"> {{ $business_settings->receipt_note ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-12 mt-4 d-flex justify-content-end">
                                <a href="{{ route('settings.index') }}" class="btn bg-gradient-faded-dark text-white">Close</a>
                                <button type="submit" class="btn bg-dark text-white ms-2">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
