@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.locations.index') }}';"><b>Locations</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-6 col-xl-6 d-flex align-items-center">
                            <i class="fas fa-map-marked-alt me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Business Locations</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2">
                            <a class="btn bg-gradient-primary w-100" href="{{ route('settings.locations.create') }}"><i class="fa fa-plus text-xs"></i> Add Location</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="locations-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Name</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Email</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Phone</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Address</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($branches as $branch)
                                <tr onclick="showDetails('{{ route('settings.locations.edit', $branch) }}')"  class="cursor-pointer">
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $branch->branch_name }} @if($branch->main) <span class="badge badge-outline border-success text-success text-xxs font-weight-bold ms-2"> Main </span> @endif</span>
                                    </td>
                                    <td class="align-middle text-sm">
                                        <span class="text-xs font-weight-bold"> {{ $branch->branch_email }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $branch->branch_phone }}</span>
                                    </td>

                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $branch->address }}</span>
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
    <script>
        let table = $('#locations-table').DataTable({
            "order": [],
        });
        function showDetails(url){
            window.location  = url;
        }
    </script>
@endsection

