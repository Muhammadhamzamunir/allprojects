@extends('layouts.app')

@section('content')
    @include('b2b.layouts.sidenav')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        @include('b2b.layouts.navbar')
        <div class="container-fluid px-4">
            @yield('page-content')
        </div>
        @include('b2b.layouts.footer')
    </main>
    <x-alert></x-alert>
@endsection
