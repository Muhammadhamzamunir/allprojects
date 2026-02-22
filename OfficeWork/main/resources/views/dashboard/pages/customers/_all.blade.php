@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"  onclick="javascript:window.location='{{ route('customers.index') }}';"><i class="fas fa-users me-1"></i><b>Customers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-2 col-xl-2 d-flex align-items-center">
                            <i class="fas fa-users me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Customers</h4>
                        </div>
                        <div class="col-sm-6 col-lg-2 col-xl-2 text-end">
                            <a type="button" href="{{ route('customers.create') }}" class="btn btn-sm bg-gradient-primary"><i class="fa fa-plus text-xs"></i> New Customer</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive h-100 p-0">
                            <table class="table align-items-center justify-content-center mb-0" id="customers-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">Type</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-start">Company Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start">Email ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-start">Phone No.</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($customers as $customer)
                                    <tr class="cursor-pointer" onclick="javascript:window.location='{{ route('customers.profile', $customer) }}'">
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bold">{{ $customer->uid }}</span>
                                        </td>
                                        <td class="text-start">
                                            @if($customer->type == 'individual')
                                                <span class="text-xs text-info font-weight-bold">{{ ucfirst($customer->type) }}</span>
                                            @else
                                                <span class="text-xs text-danger font-weight-bold">{{ ucfirst($customer->type) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-start">
                                            <p class="text-xs font-weight-bold mb-0">{{ $customer->full_name }}
                                                @if($customer->lead)
                                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold">Lead</span>
                                                @endif
                                            </p>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bold">{{ $customer->business_name ?? '----' }}</span>
                                        </td>
                                        <td class="align-middle text-start">
                                            <span class="text-xs font-weight-bold">{{ $customer->email }}</span>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bold">{{ $customer->phone }}</span>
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
        let table = $('#customers-table').DataTable({
            "order": []
        });
        $('#customers-table_filter').addClass('d-flex');

        $('#customers-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_type">
                        <option disabled selected value="">Filter by Type</option>
                        <option value="Business">Business</option>
                        <option value="Individual">Individual</option>
                    </select>
                </div>

                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_lead">
                        <option disabled selected value="">Filter by Lead</option>
                        <option value="Lead">Yes</option>
                        <option value="--">No</option>
                    </select>
                </div>

                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
        `);

        $('#filter_by_lead').on('change', function (){
            table.columns(2).search($('#filter_by_lead').val().trim()).draw();
        });

        $('#filter_by_type').on('change', function (){
            table.columns(1).search($('#filter_by_type').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_lead').val('');
            $('#filter_by_type').val('');
            table.search('').columns().search('').draw();
        });
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

