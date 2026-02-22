@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('brands.index') }}';"><b>Brands</b></li>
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
                            <h4 class="text-dark font-weight-bolder">Brands</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('brands.create') }}"><i class="fa fa-plus text-xs"></i> New Brand</a>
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
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">Name</th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2 text-center">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($brands as $brand)
                                        <tr class="cursor-pointer">
                                            <td class="text-start">
                                                <p class="text-xs font-weight-bold mb-0">{{ $brand->name }}</p>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown show">
                                                    <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v text-xs"></i>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                        <a href="{{ route('brands.edit', $brand) }}" type="submit" class="dropdown-item border-radius-md">
                                                            <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                            <span class="ms-1">Edit</span>
                                                        </a>
                                                        <form action="{{ route('brands.destroy', $brand) }}" method="post">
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

