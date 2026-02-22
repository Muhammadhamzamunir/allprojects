@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.discounts.index') }}';"><b>Discounts</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-9 col-lg-6 col-xl-6 d-flex align-items-center">
                            <i class="fas fa-users me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Discounts</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('settings.discounts.create') }}"><i class="fa fa-plus text-xs"></i> New Discount</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Name</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Discount Amount</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Type</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Active</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2 text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($discounts as $discount)
                                <tr>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $discount->name }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $discount->type == '$' ? $discount->type.''.$discount->amount :  $discount->amount.''.$discount->type}}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-column">
                                            <span class="text-xs font-weight-bold"> {{ ucwords($discount->discount_type) }}</span>
                                            @if($discount->discount_type == 'time based')
                                                <div>
                                                    <span class="text-xs font-weight-bold"> {{ \Illuminate\Support\Carbon::parse($discount->start_date)->format('d M') }}  to</span>
                                                    <span class="text-xs font-weight-bold"> {{ \Illuminate\Support\Carbon::parse($discount->end_date)->format('d M') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-bold"> {{ $discount->active ? 'Yes' :  'No' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown show">
                                            <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v text-xs"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                <a href="{{ route('settings.discounts.edit', $discount->id) }}" type="submit" class="dropdown-item border-radius-md">
                                                    <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                    <span class="ms-1">Edit</span>
                                                </a>
                                                <form action="{{ route('settings.discounts.destroy', $discount->id) }}" method="post">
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
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });
    </script>
@endsection

