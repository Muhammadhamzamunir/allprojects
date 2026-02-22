@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Transfers</b></li>
@endsection
@section('page-title', 'Inventory')
@section('page-content')
    <div class="row min-height-full-body">
        <div class="col-12">
            <div class="card mb-4 h-100">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-4 col-xl-4"><h4 class="font-weight-bolder">Transfers in Progress</h4></div>
                        <div class="col-sm-6 col-lg-2 col-xl-2">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('transfer.create') }}"><i class="fa fa-plus text-xs"></i> New Transfer</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    @if(count($transfers) != 0)
                        <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Date</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Item</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Status</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">From</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">To</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transfers as $transfer)
                                    <tr>
                                        <td>
                                            <span class="text-xs font-weight-bold">{{ $transfer->created_at->format('d-m-Y') }}</span>
                                        </td>

                                        <td class="text-center">
                                            <span class="text-xs font-weight-bold">{{ count(json_decode($transfer->inventory)).' Products'}}</span>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $background_color = 'secondary';
                                                switch($transfer->status){
                                                    case "in transit":
                                                        $background_color = 'info';
                                                        break;
                                                    case "received":
                                                        $background_color = 'success';
                                                }

                                            @endphp
                                            <span class="badge badge-sm text-xxs bg-gradient-{{$background_color}}">{{ ucwords($transfer->status) }}</span>
                                        </td>
                                        <td class="align-middle text-sm">
                                            <span class="text-xs font-weight-bold">{{ $transfer->from()->first()->branch_name }}</span>
                                        </td>
                                        <td class="align-middle text-sm">
                                            <span class="text-xs font-weight-bold">{{ $transfer->to()->first()->branch_name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown show">
                                                <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-cog text-xs"></i><i class="fas fa-caret-down ms-1"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                    <a href="{{ route('transfer.edit', $transfer) }}" type="submit" class="dropdown-item border-radius-md">
                                                        <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                        <span class="ms-1">Edit</span>
                                                    </a>
                                                    <form action="" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash text-xs"></i>
                                                            <span class="ms-1">Cancel</span>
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
                    @else
                        <p class="text-dark font-weight-bolder mt-3 mb-3">No Transfer Available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

