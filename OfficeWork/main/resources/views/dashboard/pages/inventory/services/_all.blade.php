@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('services.index') }}';"><b>Services</b></li>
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
                            <h4 class="text-dark font-weight-bolder">Services</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('services.create') }}"><i class="fa fa-plus text-xs"></i> New Service</a>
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
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Name</th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Charges</th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Tax</th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Discounts Allowed</th>
                                        <th class="text-uppercase text-end text-xxs font-weight-bolder ps-2">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($services as $service)
                                        <tr class="cursor-pointer">
                                            <td class="align-middle">
                                                <span class="text-xs font-weight-bold"> {{ $service->name }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-xs font-weight-bold"> ${{ $service->charges }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-xs font-weight-bold"> {{ $service->taxable ? ucwords($service->tax_class?->name) : 'No' }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-xs font-weight-bold"> {{ $service->discounts_allowed ? 'Yes' : 'No' }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown show">
                                                    <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v text-xs"></i>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                        <a href="{{ route('services.edit', $service) }}" type="submit" class="dropdown-item border-radius-md">
                                                            <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                            <span class="ms-1">Edit</span>
                                                        </a>
                                                        <form action="{{ route('services.destroy', $service) }}" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash text-xs"></i>
                                                                <span class="ms-1">Archive</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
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

