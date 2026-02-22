<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3" id="sidenav-main" style="width: 12% !important;">
    <div class="sidenav-header text-center">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand text-start m-0" href="{{ route('dashbaord') }}">
            <h6 class="ms-1 font-weight-bolder">{{ app('branch')->business->name }}</h6>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse" id="sidenav-collapse-main">
        <div class="dropdown text-center cursor-pointer">
            <div class="nav-link d-flex align-items-center" data-toggle="dropdown">
                <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fa fa-plus text-dark"></i>
                </div>
                <span class="nav-link-text ms-1">Create New</span>
            </div>
            <ul class="dropdown-menu dropdown-menu-right" style="right: 0">
                <li class="px-4 py-2"><a href="{{ route('sale.create') }}" class="text-dark"><i class="fas fa-comments-dollar me-2"></i>Sale</a></li>
                <li class="px-4 py-2"><a href="{{ route('customers.create') }}" class="text-dark"><i class="fas fa-users me-2"></i>Customer</a></li>
                <li class="px-4 py-2"><a href="{{ route('requests.create') }}" class="text-dark"><i class="fas fa-boxes me-2"></i> Request</a></li>
                <li class="px-4 py-2"><a href="{{ route('checkin.create') }}" class="text-dark"><i class="fas fa-clipboard-list me-2"></i> Checkin</a></li>
{{--                <li class="px-4 py-2"><a href="{{ route('quote.create') }}" class="text-dark"><i class="fas fa-file-invoice-dollar me-2"></i> Quote</a></li>--}}
{{--                <li class="px-4 py-2"><a href="{{ route('work-order.create') }}" class="text-dark"><i class="fas fa-tools me-2"></i> WorkOrder</a></li>--}}
            </ul>
        </div>
        <ul class="navbar-nav">
            <li class="nav-item">
                @if(Auth::user()->hasAnyRole(['business owner', 'store manager']))
                    <a class="nav-link {{ request()->routeIs('dashbaord') ? 'active' : '' }} " href="{{ route('dashbaord') }}">
                        <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="fas fa-tachometer-alt {{ request()->routeIs('dashbaord') ? 'text-white' : 'text-dark' }}"></i>
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                @endif
                <a class="nav-link {{ request()->routeIs('schedule') ? 'active' : '' }} " href="{{ route('schedule') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-calendar-alt {{ request()->routeIs('schedule') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Schedule</span>
                </a>
                <a class="nav-link {{ request()->routeIs('sale.*') ? 'active' : '' }} " href="{{ route('sale.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-comments-dollar {{ request()->routeIs('sale.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sales</span>
                </a>
                <a class="nav-link {{ request()->routeIs('tickets.index') ? 'active' : '' }} mb-2" href="{{ route('tickets.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-ticket-alt {{ request()->routeIs('tickets.index') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tickets</span>
                </a>
                <hr class="horizontal dark mt-0">
                <a class="nav-link  {{ request()->routeIs('requests.*') ? 'active' : '' }}" href="{{ route('requests.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-boxes {{ request()->routeIs('requests.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Requests</span>
                </a>
                <a class="nav-link  {{ request()->routeIs('checkin.*') ? 'active' : '' }}" href="{{ route('checkin.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-clipboard-list {{ request()->routeIs('checkin.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Checkins</span>
                </a>

{{--                <a class="nav-link  {{ request()->routeIs('diagnostics.*') ? 'active' : '' }}" href="{{ route('diagnostics.index') }}">--}}
{{--                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">--}}
{{--                        <i class="fas fa-diagnoses {{ request()->routeIs('diagnostics.*') ? 'text-white' : 'text-dark' }}"></i>--}}
{{--                    </div>--}}
{{--                    <span class="nav-link-text ms-1">Diagnostics</span>--}}
{{--                </a>--}}

                <a class="nav-link  {{ request()->routeIs('quote.*') ? 'active' : '' }}" href="{{ route('quote.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-file-invoice-dollar {{ request()->routeIs('quote.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Quotes</span>
                </a>

                <a class="nav-link  {{ request()->routeIs('work-order.*') ? 'active' : '' }}" href="{{ route('work-order.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tools {{ request()->routeIs('work-order.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Work Orders</span>
                </a>
                <a class="nav-link  {{ request()->routeIs('invoice.*') ? 'active' : '' }}" href="{{ route('invoice.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-receipt {{ request()->routeIs('invoice.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                    <span class="nav-link-text ms-1">Invoices</span>
                </a>

{{--                <a class="nav-link  {{ request()->routeIs('checkout.*') ? 'active' : '' }} mb-4" href="{{ route('checkout.index') }}">--}}
{{--                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">--}}
{{--                        <i class="fas fa-shopping-cart {{ request()->routeIs('checkout.*') ? 'text-white' : 'text-dark' }}"></i>--}}
{{--                    </div>--}}
{{--                    <span class="nav-link-text ms-1">Checkout</span>--}}
{{--                </a>--}}
                <hr class="horizontal dark mt-0">
                @if(Auth::user()->hasAnyRole(['business owner', 'store manager']))
                    <a class="nav-link {{ request()->routeIs('inventory.manage') ? 'active' : '' }} " href="{{ route('inventory.manage') }}">
                        <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="fas fa-boxes {{ request()->routeIs('inventory.manage') ? 'text-white' : 'text-dark' }}"></i>
                        </div>
                        <span class="nav-link-text ms-1">Inventory</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('customers.index') ? 'active' : '' }} mb-2" href="{{ route('customers.index') }}">
                        <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="fas fa-users {{ request()->routeIs('customers.index') ? 'text-white' : 'text-dark' }}"></i>
                        </div>
                        <span class="nav-link-text ms-1">Customers</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }} " href="{{ route('settings.index') }}">
                        <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="fas fa-cog {{ request()->routeIs('settings.*') ? 'text-white' : 'text-dark' }}"></i>
                        </div>
                        <span class="nav-link-text ms-1">Settings</span>
                    </a>
                @endif
            </li>
        </ul>
        <br>
    </div>
</aside>

<script>
    $('#create-action').on('click', function (){
        if($('#create-section').hasClass('d-none')){
            $('#create-section').removeClass('d-none');
            $('.create-icon').removeClass('fa-caret-down');
            $('.create-icon').addClass('fa-caret-up');
        }else{
            $('#create-section').addClass('d-none')
            $('.create-icon').removeClass('fa-caret-up');
            $('.create-icon').addClass('fa-caret-down');
        }
    });

    $('#all-action').on('click', function (){
        if($('#all-section').hasClass('d-none')){
            $('#all-section').removeClass('d-none');
            $('.all-icon').removeClass('fa-caret-down');
            $('.all-icon').addClass('fa-caret-up');
        }else{
            $('#all-section').addClass('d-none')
            $('.all-icon').removeClass('fa-caret-up');
            $('.all-icon').addClass('fa-caret-down');
        }
    });

    $('#settings').on('click', function (){
        if($('#settings-section').hasClass('d-none')){
            $('#settings-section').removeClass('d-none');
            $('.setting-icon').removeClass('fa-caret-down');
            $('.setting-icon').addClass('fa-caret-up');
        }else{
            $('#settings-section').addClass('d-none')
            $('.setting-icon').removeClass('fa-caret-up');
            $('.setting-icon').addClass('fa-caret-down');
        }
    });
</script>
