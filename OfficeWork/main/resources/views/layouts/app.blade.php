<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="_token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="76x76" href="{{ asset('assets/img/fixitize-logo-small.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} | Gadget Repair Shop Software</title>

    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet"/>

    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <!-- Nucleo Icons -->
    <link href="{{ asset('assets/css/notebox.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/mobiscroll.jquery.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/multi-select-autocomplete.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/bootstrap-tagsinput.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/image-uploader.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/process-timeline.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/tabs.css') }}" rel="stylesheet"/>
    <!-- DateRangePicker -->
    <link type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet" />

    <!-- HTML Select Country Phone Code List with Flags -->
    <link rel="stylesheet" href="https://cdn.tutorialjinni.com/intl-tel-input/17.0.19/css/intlTelInput.css"/>
    <script src="https://cdn.tutorialjinni.com/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.0/dropzone.min.css" integrity="sha512-jU/7UFiaW5UBGODEopEqnbIAHOI8fO6T99m7Tsmqs2gkdujByJfkCbbfPSN4Wlqlb9TGnsuC0YgUgWkRBK7B9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.0/dropzone.js" integrity="sha512-tYefFVRPVQIZMI0CqDcVLTti7ajlO/l9qk1s8eswWduldmconu2sKCdYQOTRkn/f2k3eupgRbFzf55bM2moH8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Font Awesome Icons -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet"/>
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.7') }}" rel="stylesheet"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.3/css/jquery.dataTables.min.css"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.countdown/2.2.0/jquery.countdown.min.js" integrity="sha512-lteuRD+aUENrZPTXWFRPTBcDDxIGWe5uu0apPEn+3ZKYDwDaEErIK9rvR0QzUGmUQ55KFE2RqGTVoZsKctGMVw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="{{ asset('assets/css/data-tables.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/css/bootstrap-multiselect.min.css" integrity="sha512-fZNmykQ6RlCyzGl9he+ScLrlU0LWeaR6MO/Kq9lelfXOw54O63gizFMSD5fVgZvU1YfDIc6mxom5n60qJ1nCrQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/js/bootstrap-multiselect.min.js" integrity="sha512-lxQ4VnKKW7foGFV6L9zlSe+6QppP9B2t+tMMaV4s4iqAv4iHIyXED7O+fke1VeLNaRdoVkVt8Hw/jmZ+XocsXQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script src="{{ asset('assets/js/image-uploader.min.js') }}"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.7/index.global.min.js'></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.33/moment-timezone-with-data.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/scannerdetection/1.2.0/jquery.scannerdetection.min.js" integrity="sha512-ZmglXekGlaYU2nhamWrS8oGQDJQ1UFpLvZxNGHwLfT0H17gXEqEk6oQBgAB75bKYnHVsKqLR3peLVqMDVJWQyA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js" integrity="sha512-0XDfGxFliYJPFrideYOoxdgNIvrwGTLnmK20xZbCAvPfLGQMzHUsaqZK8ZoH+luXGRxTrS46+Aq400nCnAT0/w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body class="g-sidenav-show  bg-gray-100" id="body">
    <div class="assessment-timer-section p-3 d-none">
        <div class="d-flex">
            <div class="timer-action-section d-flex align-items-center">
                <span class="font-weight-bolder timer ms-3" style="font-size: 22px">00:00:00</span>
                <i class="fas fa-thumbtack ms-1 cursor-pointer" id="pinAssessmentStopwatchAction" onclick="changePinnedStopwatch()"></i>
            </div>
        </div>
    </div>
    <x-loader></x-loader>
    <!-- Begin Page Content -->
@yield('content')
    <script type="text/template" id="custom-preview">
        <div class="dz-preview dz-file-preview">
            <div class="dz-image">
                <img data-dz-thumbnail />
            </div>
            <div class="dz-error-message"><span data-dz-errormessage></span></div>
        </div>
    </script>
<!-- End Page Content -->
<!--   Core JS Files   -->
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>

<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.7') }}"></script>
<script src="{{ asset('assets/js/printer/qz-tray.js') }}"></script>

<script type="text/javascript">
    // $(document).ready(function() {
    //     // Show the modal on page load
    //     $('#loaderModal').modal('show');
    //
    //     // Hide the modal after all scripts are loaded
    //     window.onload = function() {
    //         $('#loaderModal').modal('hide');
    //     };
    // });
        // window.onpageshow = function (event) {
        //     if (event.persisted) {
        //         window.location.reload(); //reload page if it has been loaded from cache
        //     }
        // };

        function formatCurrency(value){
            let currency = '{{ business_setting('currency') }}';
            let decimals = parseInt('{{ business_setting('price_format') }}');
            let roundingMode = parseInt('{{ business_setting('price_rounding') }}');

            let scale = Math.pow(10, decimals);
            let num = parseFloat(value);

            if (roundingMode === 'up') {
                num = Math.ceil(num * scale) / scale;
            } else if (roundingMode === 'down') {
                num = Math.floor(num * scale) / scale;
            }


            return currency + num.toFixed(decimals).toString();
        }

        function removeCurrencySymbol(val){
            let currency = '{{ business_setting('currency') }}';
           return  val.replace(currency,'').trim().replaceAll(',', '');
        }

        function initilizeInputTel(el, hiddenInput){
            return  window.intlTelInput(el, {
                separateDialCode: true,
                preferredCountries:["au"],
                hiddenInput: hiddenInput,
                initialCountry: "auto",
                fixDropdownWidth: true,
                autoPlaceholder: "aggressive",
                customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                    var maskPattern = selectedCountryPlaceholder.replace(/\d/g, '9');

                    if (maskPattern.match(/^[\d9\s\-\(\)]+$/)) {
                        $(el).mask(maskPattern.trim());
                    } else {
                        $(el).mask("999 999 9999");
                    }

                    return selectedCountryPlaceholder;
                },
                geoIpLookup: callback => {
                    fetch("https://ipapi.co/json")
                        .then(res => res.json())
                        .then(data => callback(data.country_code))
                        .catch(() => callback("pk"));
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/utils.js?1695806485509"
            });
        }
        function clearForm(form){
            $(form).find('input:text, input:password, input:file, select, textarea').val('');
            $(form).find('input:radio, input:checkbox').prop('checked', false);
            $(form).find('select').prop('selectedIndex', 0);
        }
        function ucfirst(string) {
            if (string && string.length > 0) {
                return string.charAt(0).toUpperCase() + string.slice(1);
            } else {
                return string;
            }
        }
        function ucwords(str) {
            return str.replace(/^(.)|\s+(.)/g, function ($1) {
                return $1.toUpperCase();
            });
        }

        function text_color(string) {
            switch(string.toLowerCase()){
                case "open": case "in progress": case "ordered": case "on hold": case "diagnostics in progress":  case "unscheduled":
                    return 'info';
                case "cancelled": case "rejected": case "overdue": case "partially received": case "partially paid": case "pending": case 'out of stock': case 'special order': case 'Misc':case "high" : case "waiting for parts" : case "bad debt" :
                    return 'danger';
                case "stop": case 'low stock': case 'requires diagnostics': case 'awaiting approval': case "ready": case "awaiting payment":  case "medium": case "received":
                    return 'warning';
                case "completed": case 'in stock': case 'approved': case 'paid': case 'scheduled': case 'low': case 'finished': case 'closed':
                    return 'success';
                default:
                    return 'secondary';
            }
        }

        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");



        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $('#pin-field');
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
        $(window).load(function () {
            if ('{{ app('app_lock') }}' == true) {
                $('#lockModal').modal('show');
            }

            if (localStorage.getItem("pinSection") != null && localStorage.getItem("pinSection") == "true") {
                $('.assessment-timer-section').removeClass('d-none');
                $("#pinAssessmentStopwatchAction").addClass('text-danger');
            }
        });

        let model_id = localStorage.getItem('diagnostics_id');
        let timer = null;
        if (model_id != null) {
            $('.assessment-timer-section').removeClass('d-none');
        }

        function external_stopwatch(){
            seconds++;
            if(seconds == 60){
                seconds = 0;
                minutes++;
                if(minutes == 60){
                    minutes = 0;
                    hours++;
                }
            }

            let h = hours < 10 ? "0" + hours : hours;
            let m = minutes < 10 ? "0" + minutes : minutes;
            let s = seconds < 10 ? "0" + seconds : seconds;
            let countup = hours +":"+ minutes +":"+ seconds;
            $('.timer').html(h +":"+ m +":"+ s);
            let model_id = localStorage.getItem('diagnostics_id');
            localStorage.setItem('countup'+'-'+model_id, countup);
        }


        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
</body>

</html>
