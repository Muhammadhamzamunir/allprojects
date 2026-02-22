@extends('layouts.app')

@section('content')
    @include('dashboard.layouts.sidenav')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        @include('dashboard.layouts.navbar')
        <div class="container-fluid px-4">
            @yield('page-content')
        </div>
        @include('dashboard.layouts.footer')
    </main>
    <x-alert></x-alert>
    <x-switch-user></x-switch-user>
    <x-lock-screen></x-lock-screen>
@endsection
