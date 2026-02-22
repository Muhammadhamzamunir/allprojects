<div class="modal" id="qrCodeScannerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div id="scannerContainer" class="position-relative">
                    <button onclick="closeScanner()" type="button" class="close position-absolute" style="right: 0" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 d-flex flex-column mx-auto justify-content-center">
                            <div class="card card-plain">
                                <div class="card-header pb-0 text-center bg-transparent">
                                    <h5 class="font-weight-bolder text-dark text-gradient">Scan QR Code</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div id="reader" style="width: 400px"></div>
                                    <small class="text-danger d-none text-xs font-weight-bolder" role="alert" id="scanner-error"></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto justify-content-center">
                            <div class="card card-plain">
                                <div class="card-header pb-0 text-center bg-transparent">
                                    <h6 class="font-weight-bolder text-dark text-gradient">Enter PIN Code</h6>
                                    <br>
                                    <li class="nav-item dropdown d-flex justify-content-center">
                                        <a href="javascript:;" class="nav-link text-body p-0 d-flex align-items-center" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-user-circle me-sm-1" style="font-size: 60px;"></i>
                                        </a>
                                        @php
                                            $business_users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
                                        @endphp
                                        <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                                            @foreach($business_users as $user)
                                                <li class="mb-2">
                                                    <a class="dropdown-item border-radius-md" onclick="changeSwitchUser('{{ $user->id }}', '{{ $user->full_name }}')">
                                                        <div class="d-flex py-1">
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class="text-sm font-weight-normal mb-1">
                                                                    <span class="font-weight-bold">{{ ucfirst($user->full_name) }}</span>
                                                                </h6>
                                                                <p class="text-xs text-secondary mb-0 ">
                                                                    <i class="fas fa-user-tie"></i>
                                                                    {{$user->roles->pluck('name')->first()}}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <span id="switch-user" class="text-xs"></span>
                                </div>
                                <div class="card-body">
                                    @if($errors->any())
                                        {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                                    @endif
                                    <form name="switch-user" id="switch-user" role="form">
                                        @csrf
                                        <label>Pin Code</label>
                                        <div class="form-group">
                                            <div class="col-12">
                                                <input type="hidden" name="user_id" id="user_id">
                                                <input id="pin-field" type="password" class="form-control form-control-sm" name="pin">
                                                <span class="fa fa-fw fa-eye field-icon toggle-password cursor-pointer"></span>
                                                <small id="pin-error" class="text-xs text-danger font-weight-bold d-none"></small>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button onclick="switchUserbyPIN(event)" class="btn btn-sm bg-gradient-primary w-50 mt-4 mb-0">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(window).load(function (){
        $('#qrCodeScannerModal').modal();
    });
    var lastResult = '';
    function onScanSuccess(decodedText, decodedResult) {
        if (decodedText !== lastResult) {
            lastResult = decodedText;
            let _id = decodedText.split("|")[0].trim();
            $.ajax({
                type: 'GET',
                url: '/switch-user/'+_id,
                processData: false,
                contentType: false,
                data: decodedText,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                beforeSend: function(){
                    $('#qrCodeScannerModal').modal('hide');
                    $('#loaderModal').modal('show');
                },
                success: function () {
                    showSuccess();
                    sessionStorage.removeItem('screen_lock');
                    $('#qrCodeScannerModal').modal('hide');
                    $('#scanner-error').addClass('d-none');
                    location.reload();
                },
                error: function (xhr){
                    if(xhr.status === 404){
                        $('#scanner-error').removeClass('d-none');
                        $('#scanner-error').text('QR not Matched')
                    }
                    showError();
                    // $('#loaderModal').modal('hide');
                    openScanner();
                }
            });
        }
    }

    let html5Qrcode = new Html5Qrcode("reader", {
        fps: 10,
        qrbox: {width: 100, height: 100},
        formatsToSupport: [ Html5QrcodeSupportedFormats.QR_CODE ]
    }, false);

    function openScanner(_user=null){
        $('#qrCodeScannerModal').modal('show');
        html5Qrcode.start({ facingMode: "environment" }, {
            fps: 10,
            qrbox: {width: 200, height: 200},
            formatsToSupport: [ Html5QrcodeSupportedFormats.QR_CODE ]
        }, onScanSuccess).catch(function(error) {
            // Handle `NotAllowedError` here
            if (error.includes("NotAllowedError")) {
                $('#scanner-error').empty();
                $('#scanner-error').removeClass('d-none').append(`
                    <span class="text-xs font-weight-bold text-danger">Camera Access Blocked <br>
                        <ol>
                            <li class="text-start"> Save your current page.</li>
                            <li class="text-start"> Please allow access to use this feature.</li>
                            <li class="text-start"> This page may need to be reloaded before the new settings take effect.</li>
                        </ol>
                    </span>
                `);
                // Provide additional instructions or options to the user here
            } else {
                // Handle other types of errors
                $('#scanner-error').empty();
                $('#scanner-error').removeClass('d-none').append(`<br>
                    <span class="text-xs font-weight-bold text-danger">${error} <br>
                        <ol>
                            <li class="text-start"> Save your current page.</li>
                            <li class="text-start"> Please allow access to use this feature.</li>
                            <li class="text-start"> This page may need to be reloaded before the new settings take effect.</li>
                        </ol>
                    </span>
                `);
            }
        });
        if(_user){
            $('#switch-user').text(_user.full_name);
            $('#user_id').val(_user.id);
        }

    }
    function closeScanner(){
        if ('{{ app('app_lock') }}' == true) {
            $('#lockModal').modal('show');
            $('#qrCodeScannerModal').modal('hide');
        }else{
            if (html5Qrcode.getState() === 2) {
                html5Qrcode.stop().then(ignore => {
                    console.log('QR Code scanning is stopped.');
                    $('#qrCodeScannerModal').modal('hide');
                }).catch(err => {
                    console.log(`Scanner Error: ${err}`);
                    $('#qrCodeScannerModal').modal('hide'); // Hide modal even if there's an error
                });
            } else {
                $('#qrCodeScannerModal').modal('hide');
            }
        }
    }

    function changeSwitchUser(id, full_name){
        $('#switch-user').text(full_name);
        $('#user_id').val(id);
    }

    function switchUserbyPIN(e){
        e.preventDefault();
        $('form[id="switch-user"]').validate({
            rules: {
                pin: {
                    required: true,
                    maxlength: 4,
                    minlength: 4,
                    digits: true
                }
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

            var form = document.forms.namedItem("switch-user");
            var formData = new FormData(form);
            $.ajax({
                type: 'POST',
                url: "{{ route('switch.pin') }}",
                processData: false,
                contentType: false,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                beforeSend: function(){
                    // $('#qrCodeScannerModal').modal('hide');
                    // $('#loaderModal').modal('show');
                },
                success: function () {
                    showSuccess();
                    sessionStorage.removeItem('screen_lock');
                    $('#qrCodeScannerModal').modal('hide');
                    location.reload();
                    $('#pin-error').addClass('d-none');
                },
                error: function (xhr){
                    $('#pin-error').removeClass('d-none');
                    $('#pin-error').text(xhr.responseJSON.error);
                    showError();

                }
            });


    }
</script>
