@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('requests.index') }}';"><b>Requests</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    @php
        $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-6">
                            <div class="container border-radius-lg">
                                <div class="row">
                                    <div class="col-7 py-3 ps-0 me-4">
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('unscheduled') }}"></i> Unscheduled <b>{{  $workRequests->where('status','unscheduled')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('scheduled') }}"></i> Scheduled <b>{{  $workRequests->where('status','scheduled')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-{{ text_color('overdue') }}"></i> Overdue <b>{{  $workRequests->where('status','overdue')->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2 text-end">
                            <a class="btn btn-sm bg-gradient-primary" href="{{ route('requests.create') }}"><i class="fa fa-plus text-xs"></i> New Request</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 text-center">
                    <div class="table-responsive p-0 h-100">
                        <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket ID</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Item/Service Details</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Status</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Source</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Schedule</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Employee</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($workRequests as $index => $workRequest)
                                @php
                                    $ticket = $workRequest->ticket->first();
                                    $customer =  $ticket?->customer->first();
                                    $fault_item =  $ticket?->fault_item->first();
                                @endphp
                                <tr onclick="showDetails('{{ $workRequest->id }}')" class="cursor-pointer">
                                    <td>
                                        <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0" style="text-align: left"><span class="font-weight-bold text-dark">{{ ucfirst($customer->full_name) }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
                                            <br> <span class="font-weight-normal text-xs">{{ $customer->email }}</span>
                                            <br>
                                            <span class="font-weight-normal text-xs">{{ $customer->phone }}</span></p>
                                    </td>
                                    <td class="text-start">
                                        @if(isset($fault_item))
                                            <div class="d-grid">
                                                <div>
                                                    <span class="text-xs font-weight-bold text-dark">{{ $fault_item?->description }} </span>
                                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> {{ ucwords($ticket->order_type) }}</span>
                                                </div>
                                                <span class="text-xs text-break">{{ $fault_item?->detailed_problem }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs font-weight-normal"> N/A</span><br>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-{{ text_color($workRequest->status) }}">{{ ucfirst($workRequest->status) }}</span>
                                    </td>

                                    <td class="align-middle text-center text-sm">
                                        @php
                                            $background_color = 'secondary';
                                           switch ($workRequest->source) {
                                                case "phone": case "unscheduled":
                                                    $background_color = "warning";
                                                    break;
                                                case "email":
                                                    $background_color = "success";
                                                    break;
                                                case "webform":
                                                    $background_color = "info";
                                                    break;
                                                case "online":
                                                    $background_color = "primary";
                                                    break;
                                            }
                                        @endphp
                                        <span class="badge badge-outline border-{{ $background_color }} text-{{ $background_color }} text-xxs font-weight-bold"> {{ $workRequest->source != "null" ? ucwords($workRequest->source) : 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                                <span class="text-xs font-weight-normal">{{ ucfirst($workRequest->schedule_type) }}
                                                    {{ $workRequest->schedule_type == 'appointment' ? ' | '.ucfirst($workRequest->appointment->type) : '' }}</span>
                                            <span class="text-xs font-weight-normal text-break">{{ $workRequest->schedule_type == 'appointment' ? ucfirst($workRequest->appointment->location) : '' }}</span>
                                            <span class="text-xs font-weight-normal">{{ $workRequest->schedule_type == 'appointment' ? \Illuminate\Support\Carbon::parse($workRequest->appointment->appointed_date)->format('g:i A d-m-Y') : '' }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-xs font-weight-normal">
                                        @if(count($ticket->teams) > 0)
                                            @foreach($ticket->teams as $team)
                                                {{ $team->full_name }}
                                            @endforeach
                                        @else
                                            {{ __('Not Appointed') }}
                                        @endif
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span class="text-xxs font-weight-bold">{{ \Illuminate\Support\Carbon::parse($workRequest?->updated_at)->diffForHumans() }}</span>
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

        $('#work-requests-table_filter').addClass('d-flex');

        $('#work-requests-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Unscheduled">Unscheduled</option>
                        <option value="Scheduled">Scheduled</option>
                    </select>
                </div>
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_type">
                            <option disabled selected value="">Filter by Type</option>
                        <option value="Created">Created</option>
                        <option value="Submitted">Submitted</option>
                    </select>
                </div>
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_staff">
                        <option disabled selected value="">Filter by Staff</option>
                        @foreach($users as $user)
                            <option value="{{$user->full_name}}">{{ ucfirst($user->full_name) }}</option>
                        @endforeach
                    </select>
                </div>
                 <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
`);
        $('#filter_by_status').on('change', function (){
            table.columns(3).search($('#filter_by_status').val().trim(), false, true, false).draw();
        });

        $('#filter_by_type').on('change', function (){
            table.columns(4).search($('#filter_by_type').val().trim()).draw();
        });

        $('#filter_by_staff').on('change', function (){
            table.columns(6).search($('#filter_by_staff').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_type').val('');
            $('#filter_by_staff').val('');
            table.search('').columns().search('').draw();
        });

        function showDetails(id){
            window.location  = '{{ route('requests.index') }}'+'/'+id+'/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

