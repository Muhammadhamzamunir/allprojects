@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.taxes.index') }}';"><b>Tax</b></li>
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
                            <h4 class="text-dark font-weight-bolder">Taxes</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('settings.taxes.create') }}"><i class="fa fa-plus text-xs"></i> New Tax</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Tax Name</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Tax Rate</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Default</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Tax Class & Rate</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Active</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2 text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($taxes as $tax)
                                <tr>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $tax->name }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $tax->type == '$' ? $tax->type.''.$tax->amount :  $tax->amount.''.$tax->type}}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $tax->default ? 'Yes' :  'No' }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold">
                                            @foreach($tax->tax_class as $tax_class)
                                                {{ $tax_class->name }} {{ $tax_class->pivot->rate }}% @if(!$loop->last), @endif
                                            @endforeach
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $tax->active ? 'Yes' :  'No' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown show">
                                            <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v text-xs"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                <a href="{{ route('settings.taxes.edit', $tax->id) }}" type="submit" class="dropdown-item border-radius-md">
                                                    <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                    <span class="ms-1">Edit</span>
                                                </a>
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
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });
    </script>
@endsection

