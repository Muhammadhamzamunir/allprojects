
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand text-start m-0" href="{{ route('dashbaord') }}">
            <h6 class="ms-1 font-weight-bolder">{{ app('user')->business_name }}</h6>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('b2b.tracker') ? 'active' : '' }} " href="{{ route('b2b.tracker') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tachometer-alt {{ request()->routeIs('b2b.tracker') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                        <span class="nav-link-text ms-1">Tracker</span>
                </a>
                <a class="nav-link {{ request()->routeIs('b2b.request.index') ? 'active' : '' }} " href="{{ route('b2b.request.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-inbox {{ request()->routeIs('b2b.request.index') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                        <span class="nav-link-text ms-1">Request</span>
                </a>
                <a class="nav-link {{ request()->routeIs('b2b.invoices') ? 'active' : '' }} " href="{{ route('b2b.invoices') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-receipt {{ request()->routeIs('b2b.invoices') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                        <span class="nav-link-text ms-1">Invoices</span>
                </a>
            </li>
        </ul>
        <br>
    </div>
</aside>
