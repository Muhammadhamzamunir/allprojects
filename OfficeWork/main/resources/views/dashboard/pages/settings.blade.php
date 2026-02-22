@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Settings</b></li>
@endsection
@section('page-content')
    @php
        $business_branch = app('user')->business_branch_users->first();
        $business = $business_branch->business;
    @endphp
    <div class="row">
        <div class="col-12 min-height-full-body">
            <div class="card card-body">
                <div class="row gx-4">
                    <div class="col-auto">
                        <div class="avatar avatar-xl position-relative">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="fa fa-building text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto my-auto">
                        <div class="h-100">
                            <h5 class="mb-1">
                                {{ $business->name }}
                            </h5>
                            <p class="mb-0 font-weight-bold text-sm text-dark mt-1">
                                {{ $business_branch->branch_name}}
                                | <i class="fas fa-map-marked-alt"></i>  {{ $business->address }}
                            </p>
                            <p class="mb-0 font-weight-normal text-sm text-dark mt-1">
                                <i class="far fa-envelope"></i> {{ $business->email }}
                                <i class="fas fa-mobile-alt ms-3"></i> {{ $business->phone }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
            <br>
            <p class="text-sm ms-2 mb-2 mb-0 text-capitalize font-weight-bold">Business</p>
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('business.show', app('branch')->business->id) }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Business Setup
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fa fa-wrench text-lg opacity-10" ariaSettings-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('settings.locations.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Business Locations
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-map-marked-alt text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('settings.users.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Business Users
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fa fa-users text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <p class="text-sm ms-2 mb-2 mb-0 text-capitalize font-weight-bold">Inventory</p>
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('inventory.manage') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Inventory Settings
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-boxes text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-sm ms-2 mb-2 mb-0 text-capitalize font-weight-bold">Sales</p>
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('transaction-register.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Registers Setup
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-boxes text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('settings.discounts.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Discounts
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-boxes text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('settings.taxes.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Taxes
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-boxes text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <p class="text-sm ms-2 mb-2 mb-0 text-capitalize font-weight-bold">Miscellaneous</p>
            <div class="row">
                <div class="col-xl-3 col-sm-6">
                    <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('store-checklist.index') }}';">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8 d-flex align-items-center">
                                    <div class="numbers">
                                        <h6 class="font-weight-bolder mb-0">
                                            Checklists
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                        <i class="fas fa-tasks text-lg opacity-10" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
