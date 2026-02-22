@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('vendor.index') }}';"><b>Vendors</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-6 col-xl-6 d-flex align-items-center">
                            <i class="fas fa-users me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Vendors</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('vendor.create') }}"><i class="fa fa-plus text-xs"></i> New Vendor</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive h-100 p-0">
                                <table class="table align-items-center justify-content-center mb-0" id="vendors-table">
                                    <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">ID</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start">Email</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start">Phone No.</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start">Rep. Name</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vendors as $vendor)
                                        <tr class="cursor-pointer" onclick="javascript:window.location='{{ route('vendor.edit', $vendor) }}'">
                                            <td class="text-start">
                                                <p class="text-xs font-weight-bold mb-0">{{ $vendor->uid }}</p>
                                            </td>
                                            <td class="text-start">
                                                <p class="text-xs font-weight-bold mb-0">{{ $vendor->name }}</p>
                                            </td>
                                            <td class="text-start">
                                                <p class="text-xs font-weight-bold mb-0">{{ $vendor->email }}</p>
                                            </td>
                                            <td class="text-start">
                                                <p class="text-xs font-weight-bold mb-0">{{ $vendor->phone }}</p>
                                            </td>
                                            <td class="align-middle text-start">
                                                <span class="text-xs font-weight-bold">{{ $vendor->representative_full_name }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#vendors-table').DataTable({
            "order": [],
        });
    </script>
@endsection

