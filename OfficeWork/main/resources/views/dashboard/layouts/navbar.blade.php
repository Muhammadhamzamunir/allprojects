<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                @yield('page-action')
            </ol>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            </div>
            <ul class="navbar-nav justify-content-end">
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center me-sm-2">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>
                @if(!is_null(app('register')))
                <li class="nav-item pe-2  me-2 d-flex align-items-center">
                    <a href="{{ route('transaction-register.index') }}" class="nav-link text-body p-0 d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ (app('register')?->status == "closed" ? 'Register Closed' : 'Register Open') }}">
                        <i class="fas fa-cash-register cursor-pointer me-1"></i>
                        <span class="d-none d-sm-block me-1">{{ ucfirst(app('register')?->name) }}</span>
                        <i class="fas fa-circle text-xxs text-{{ app('register')?->status == \App\Enums\TransactionRegisterStatusEnum::CLOSED->value ? 'danger' : 'success'  }}"></i>
                    </a>
                </li>
                @endif
                {{-- Business Branches --}}
                @php
                        $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
                        $business_branches = isset($business_branches) ? $business_branches : [];
                        $current_branch = app('branch');
                        $business_users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
                        $current_user = app('user');
                @endphp
                <li class="nav-item dropdown pe-2 me-2 d-flex align-items-center {{ count($business_branches) > 1 ? '' : 'd-none' }}">
                    <a href="javascript:;" class="nav-link text-body p-0 d-flex align-items-center" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-map-marked-alt cursor-pointer me-sm-1"></i>
                        <span class="d-none d-sm-block">{{ ucfirst($current_branch?->branch_name) }}</span>
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        @foreach($business_branches as $branch)
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md {{ $branch->id == $current_branch->id ? 'active disabled' : '' }}" href="{{ route('switch.branch', $branch) }}">
                                    <div class="d-flex py-1">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-1">
                                                <span class="font-weight-bold">{{ ucfirst($branch->branch_name) }} @if($branch->main) <span class="badge badge-outline border-success text-success text-xxs font-weight-bold ms-2"> Main </span> @endif</span>
                                            </h6>
                                            <p class="text-xs text-secondary mb-0 ">
                                                <i class="fas fa-map-marker-alt"></i>
                                                {{ $branch->address }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item dropdown dropright pe-2  me-2 d-flex align-items-center {{ count($business_users) > 1 ? '' : 'd-none' }}">
                    <a href="javascript:;" class="nav-link text-body p-0 d-flex align-items-center" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-users-cog me-sm-1"></i>
                        <span class="d-none d-sm-block">Switch User</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        @foreach($business_users as $user)
                            @php
                                $employee_shift = \App\Http\Services\Database\EmployeeShiftService::query()->getTodayEmploymentShift($user);
                            @endphp
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md {{ $user->id == $current_user->id ? 'active' : '' }}" onclick="openScanner(JSON.parse('{{ $user }}'.replace(/\\/g,'')))">
                                    <div class="d-flex py-1">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-1">
                                                <span class="font-weight-bold">{{ ucfirst($user->full_name) }}</span>
                                                <span class="badge ms-2 badge-outline {{ isset($employee_shift) && $employee_shift->status == 'IN' ? 'border-success text-success' : 'border-danger text-danger' }} text-xxs font-weight-bold" style="padding: 5px;"> {{ isset($employee_shift) ? strtoupper($employee_shift->status).' :' : 'OUT' }} {{ isset($employee_shift) && $employee_shift->status == 'IN' ?  \App\Facades\Helper::getTimeDiffbyHours($employee_shift?->checkin_time) : '' }}</span>
                                            </h6>
                                            <p class="text-xs text-secondary mb-0 ">
                                                <i class="fas fa-user-tie"></i>
                                                {{ ucwords($user->roles->pluck('name')->first()) }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                {{-- User Menu --}}
                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0 d-flex align-items-center" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user me-sm-1"></i>
                        <span class="d-none d-sm-block">{{ app('user')->full_name }}</span>
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        <span class="text-xs">Welcome
                            <span class="font-weight-bold">{{ app('user')->full_name }}</span>!</span>
                        <li>
                            <a href="{{ route('settings.profile') }}" class="dropdown-item border-radius-md font-weight-normal"><i class="fas fa-user-circle me-2"></i> Profile</a>
                        </li>
                        <li>
                            @php
                                $employee_shift = \App\Http\Services\Database\EmployeeShiftService::query()->getTodayEmploymentShift();
                            @endphp
                            <form id="manage_shift_form" action="{{ route('employee-shift.store') }}" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md font-weight-normal"><i class="fas fa-clock me-2"></i>
                                    Clock {{ isset($employee_shift) && $employee_shift->status == 'IN' ? 'Out' : 'In' }}
                                    <span class="badge ms-2 badge-outline {{ isset($employee_shift) && $employee_shift->status == 'IN' ? 'border-success text-success' : 'd-none' }} text-xxs font-weight-bold" style="padding: 5px;"> {{ isset($employee_shift) ? strtoupper($employee_shift->status).' :' : 'OUT' }} {{ isset($employee_shift) && $employee_shift->status == 'IN' ?  \App\Facades\Helper::getTimeDiffbyHours($employee_shift?->checkin_time) : '' }}</span>
                                </button>
                            </form>
                        </li>
                        <li>
                            <a class="dropdown-item border-radius-md font-weight-normal" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>Settings</a>
                        </li>
                        <li>
                            <a class="dropdown-item border-radius-md font-weight-normal" id="lockAction"><i class="fas fa-lock me-2"></i>Lock</a>
                        </li>
                        <div class="dropdown-divider"></div>
                        <li class="mb-2">
                            <form id="logout_form" action="{{ route('logout') }}" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md font-weight-bolder"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    $('#lockAction').on('click', function (){
        $('#lockModal').modal('show');
        $.ajax({
            url: '{{ route('settings.lock') }}', // Laravel route
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}", // CSRF token for security
                app_lock: true
            },
            success: function(response) {
                console.log(response.message); // Handle the response
            }
        });
    });

    $('#logout-action').on('click', function (){
        $('#logout_form').submit()
    });
</script>
<!-- End Navbar -->
