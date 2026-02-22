<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="{{ route('dashbaord') }}" target="_blank">
            <img src="{{ asset('assets/img/logo-ct-dark.png') }}" class="navbar-b rand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">Fixitize</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('business-portal.statistics.*') ? 'active' : '' }} " href="{{ route('business-portal.statistics.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tachometer-alt {{ request()->routeIs('business-portal.statistics.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                        <span class="nav-link-text ms-1">Reports</span>
                </a>
                <a class="nav-link {{ request()->routeIs('business-portal.admins.*') ? 'active' : '' }} " href="{{ route('business-portal.admins.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-users {{ request()->routeIs('business-portal.admins.*') ? 'text-white' : 'text-dark' }}"></i>
                    </div>
                        <span class="nav-link-text ms-1">Users</span>
                </a>
            </li>
        </ul>
        <br>
    </div>
</aside>
