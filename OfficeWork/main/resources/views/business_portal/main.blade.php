@extends('layouts.app')

@section('content')
    @include('business_portal.layouts.sidenav')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        @include('business_portal.layouts.navbar')
        <div class="container-fluid px-4">
            @yield('page-content')
        </div>
        @include('business_portal.layouts.footer')
    </main>
@endsection
