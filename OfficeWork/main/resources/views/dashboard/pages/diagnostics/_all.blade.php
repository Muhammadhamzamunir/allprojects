@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('diagnostics.index') }}';"><b>Diagnostics</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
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
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-info"></i> Ready <b>{{  $assessments->where('status','ready')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-danger"></i> In Progress <b>{{  $assessments->where('status','in progress')->count() }}</b></span>
                                            <span class="text-xs font-weight-bold"><i class="fas fa-circle text-success"></i> Completed <b>{{  $assessments->where('status','completed')->count() }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    @if(count($assessments) != 0)
                        <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0" id="diagnostics-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket ID</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Customer</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item/Service Details</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Status</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Time</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Priority</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Location</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Technician</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Last Updated</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($assessments as $assessment)
                                    @php
                                        $ticket = $assessment->ticket->first();
                                        $customer = $ticket->customer->first();
                                        $checkin = $ticket->checkin->first();
                                        $fault_item = $ticket->fault_item->first();
                                        $quote = $ticket->quote->first();
                                    @endphp
                                    <tr onclick="showDetails('{{ $assessment->id }}')" class="cursor-pointer">
                                        <td>
                                            <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <p class="text-sm font-weight-bold mb-0 text-xs" style="text-align: left"><span class="font-weight-bold text-dark">{{ $customer->full_name  }} <span class="text-danger"><small><i>{{ ucfirst($customer->business_name) }} </i></small></span></span>
                                                <br> <span class="font-weight-normal">{{ $customer->email }}</span>
                                                <br>
                                                <span class="font-weight-normal">{{ $customer->phone }}</span></p>
                                        </td>
                                        <td class="text-start">
                                            @if(isset($fault_item))
                                                <div class="d-grid">
                                                    <span class="text-xs font-weight-bold text-dark">{{ $fault_item?->description }} </span>
                                                    <span class="text-xs">{{ $fault_item?->detailed_problem }}</span>
                                                </div>
                                            @else
                                                <span class="text-xs font-weight-bold"> N/A</span><br>
                                            @endif
                                        </td>

                                        <td class="text-start text-sm">
                                            @php
                                                $text_color = 'primary';
                                                $text = 'view';
                                                if ($assessment->status == 'ready'){
                                                    $text_color = 'info';
                                                    $text = 'start';
                                                }
                                                if ($assessment->status == 'in progress'){
                                                    $text_color = 'danger';
                                                    $text = 'resume';
                                                }
                                                if ($assessment->status == 'completed'){
                                                    $text_color = 'success';
                                                }
                                            @endphp
                                            <span class="badge badge-sm bg-gradient-{{$text_color}}">{{ ucwords($assessment->status) }}</span>
                                        </td>
                                        <td class="text-start text-sm">
                                            <span class="badge badge-outline border-{{ $assessment->timer_status == 'working' ? 'success' : 'secondary' }} text-{{ $assessment->timer_status == 'working' ? 'success' : 'secondary' }} text-xxs font-weight-bold">{{ ucwords($assessment->timer) }}</span>
                                        </td>
                                        <td class="text-start">
                                            @if(isset($ticket))
                                                @php
                                                    $color = 'secondary';
                                                    if ($ticket->priority == 'low'){
                                                        $color = 'success';
                                                    }
                                                    if ($ticket->priority == 'medium'){
                                                        $color = 'info';
                                                    }
                                                    if ($ticket->priority == 'high'){
                                                        $color = 'danger';
                                                    }
                                                @endphp
                                                <span class="badge badge-outline border-{{$color}} text-{{$color}} text-xxs font-weight-bold"> {{ ucwords($ticket->priority) }}</span>
                                            @else
                                                <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold"> {{ ucwords('not set') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bolder"> {{ ucfirst($ticket->location_type)}} -</span>
                                            <span class="text-xs font-weight-bold"> {{ $ticket->location_number }}</span>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xs font-weight-bolder">
                                                 @if(isset($assessment->technician))
                                                    {{ $assessment->technician->full_name }}
                                                @else
                                                    {{ __('Not Appointed') }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="text-start">
                                            <span class="text-xxs font-weight-bold">{{ \Illuminate\Support\Carbon::parse($assessment?->updated_at)->diffForHumans() }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-dark font-weight-bolder mt-3 mb-3">No Diagnostic Available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @php
        $users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
    @endphp
    <script>
        let table = $('#diagnostics-table').DataTable({
            "order": [],
        });

        $('#diagnostics-table_filter').addClass('d-flex');

        $('#diagnostics-table_filter').append(`
                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_status">
                        <option disabled selected value="">Filter by Status</option>
                        <option value="Ready">Ready</option>
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>

                <div class="ms-2">
                   <select class="form-control form-control-sm border-right-corner" id="filter_by_staff">
                   <option disabled selected value="">Filter by Staff</option>
                    @foreach($users as $user)
                        <option value="{{ ucfirst($user->full_name) }}">{{ ucfirst($user->full_name) }}</option>
                    @endforeach
                    </select>
                 </div>
                <div class="ms-2">
                   <button class="form-control form-control-sm text-white bg-primary" id="clear_filter"><i class="fas fa-times me-1"></i>Clear Filters</button>
                </div>
        `);

        $('#filter_by_status').on('change', function (){
            table.columns(3).search($('#filter_by_status').val().trim()).draw();
        });

        $('#filter_by_staff').on('change', function (){
            table.columns(6).search($('#filter_by_staff').val().trim()).draw();
        });

        $('#clear_filter').on('click', function (){
            $('#filter_by_status').val('');
            $('#filter_by_staff').val('');
            table.search('').columns().search('').draw();
        });
        function showDetails(id){
            window.location  = '{{ route('diagnostics.index') }}'+'/'+id+'/edit?';
        }
    </script>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
@endsection

