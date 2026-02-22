<style>
    .side-section {
        height: 100%;
        width: 0;
        position: fixed;
        z-index: 10000;
        top: 0;
        right: 0;
        overflow-x: hidden;
        transition: 0.5s;
        padding-top: 30px;
    }

    .side-section a {
        padding: 8px 8px 8px 32px;
        text-decoration: none;
        font-size: 25px;
        color: #818181;
        display: block;
        transition: 0.3s;
    }

    .side-section a:hover {
        color: #f1f1f1;
    }

    .side-section .closebtn {
        position: absolute;
        top: 0;
        right: 25px;
        font-size: 36px;
        margin-left: 50px;
    }

    @media screen and (max-height: 450px) {
        .side-section {padding-top: 15px;}
        .side-section a {font-size: 18px;}
    }
</style>

<div id="mySidenav" class="side-section bg-gray-100 shadow-blur c-grey-border">
    <a href="javascript:void(0)" class="closebtn text-primary p-0 m-0" onclick="closeNav()">&times;</a>
    <div class="m-4">
        @yield('side-section-content')
    </div>
</div>
