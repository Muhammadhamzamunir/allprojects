@extends('layouts.app')

@section('content')
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg blur blur-rounded top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
                    <div class="container-fluid pe-0">
                        <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{ route('login') }}">
                            Fixitize
                        </a>
                        <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
                          <span class="navbar-toggler-icon mt-2">
                            <span class="navbar-toggler-bar bar1"></span>
                            <span class="navbar-toggler-bar bar2"></span>
                            <span class="navbar-toggler-bar bar3"></span>
                          </span>
                        </button>
                        <div class="collapse navbar-collapse" id="navigation">
                            <ul class="navbar-nav mx-auto ms-xl-auto me-xl-7">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center me-2 active" aria-current="page" {{ route('login') }}>
                                    </a>
                                </li>
                            </ul>
                            <li class="nav-item d-flex align-items-center">
                                <a class="btn btn-round btn-sm mb-0 btn-outline-primary me-2" target="_blank" href="#">Beta Version</a>
                            </li>
                        </div>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>
        </div>
    </div>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-90">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                            <h1 class="font-weight-bolder text-primary text-gradient" style="font-size: 13rem !important;">404</h1>
                            <h5 class="font-weight-bolder text-primary text-gradient">We can't find the page you are looking for.</h5>
                            <b class="font-weight-bolder text-primary text-gradient">This page has been relocated or removed.</b>
                            <br>
                            <a href="{{ route('login') }}" class="btn btn-sm btn-primary d-flex w-30"><i class="fas fa-home me-2" style="font-size: 14px;"></i>Home</a>
                        </div>
                        <div class="col-md-6">
                            <div class="position-absolute top-0 h-100 d-md-block d-none">
                                <div class="bg-cover position-absolute fixed-top ms-auto h-100 z-index-0"
                                     style="background-image:url('{{ asset('assets/img/curved-images/19198999.jpg') }}')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- -------- START FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
    <footer class="footer py-1">
        <div class="container">

            <div class="row">
                <div class="col-8 mx-auto text-center">
                    <p class="mb-0 text-secondary text-sm">
                        Copyright © <script>
                            document.write(new Date().getFullYear())
                        </script> <span class="font-weight-bold">Fixitize</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <!-- -------- END FOOTER ------- -->
@endsection
