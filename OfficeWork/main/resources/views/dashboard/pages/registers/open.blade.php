@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('transaction-register.index') }}';"><b>Registers</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Open</b></li>
@endsection
@section('page-content')
    @php $currency =  business_setting('currency')  @endphp
    <div class="card min-height-full-body">
        <div class="card-body p-4">
                <p class="text-sm text-capitalize font-weight-bolder">{{ $transaction_register->name }} <i class="fas fa-circle ms-2 text-xxs text-{{ $transaction_register->status == "closed" ? 'danger' : 'success'  }}"></i> <span class="text-xs">{{ $transaction_register->status }}</span></p>
                <p class="text-sm text-capitalize font-weight-bolder">Till Count</p>
                <div class="row">
                    <div class="col-6 d-flex">
                        <div class="w-25">
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40 pe-0" placeholder="{{ $currency }}100 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="100" onblur="settleTill('100')" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}50 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="50" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}20 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="20" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}10 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="10" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}5 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="5" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}2 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="2" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $currency }}1 x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="1" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                        </div>
                        <div class="ms-2 w-25">
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="25c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.25" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="10c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.1" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="5c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.05" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="mb-2 d-flex justify-content-start">
                                <input type="number" disabled class="form-control form-control-sm pe-0 w-40" placeholder="1c x " style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60 till-input" name="0.01" onblur="settleTill()" placeholder="0" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <form id="register-open-form" action="{{ route('transaction-register.update', ['transaction_register' => $transaction_register, 'action' => 'open']) }}" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="till">
                    <div class="row">
                        <div class="col-6">
                            <div class="w-25 mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Extra {{ $currency }}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60" name="extra_amount" onblur="settleTill()" placeholder="0.0" step="0.01" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                            <div class="w-25 mb-2 d-flex justify-content-start">
                                <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="Total {{ $currency }}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                <input type="number" class="form-control form-control-sm w-60" name="total_amount" placeholder="0.0" step="0.01" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-6">
                           <a href="{{ route('transaction-register.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                           <button type="submit" class="btn btn-sm btn-dark me-2">Submit Count</button>
                           <a class="btn btn-sm btn-dark">Open Drawer</a>
                        </div>
                    </div>
                </form>
        </div>
    </div>
    <script>
        function editRegister(register){
            $('#register_id').removeClass('d-none');
            $('#register_id').val(register.id);
            $('#register_name').val(register.name);
            $('#submit-btn').text('Update');
        }

        $('form[id="transaction-register-form"]').validate({
            rules: {
                register_name: {
                    required: true,
                    special_char: true,
                }
            },
            messages: {
                register_name: {
                    special_char: 'Special Characters not Allowed'
                },
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

        function settleTill(){
            var till = {};
            let extra_amount = parseFloat($('input[name="extra_amount"]').val());
            let total_amount = isNaN(extra_amount) ? 0.0 : extra_amount;
            $(".till-input").each(function () {
                let key = this.name;
                let key_val = parseFloat(this.value);
                if (isNaN(key_val)) {
                    key_val = 0;
                }
                till[key] = key_val;
                total_amount += (parseFloat(key) * key_val);
            });
            $('input[name="total_amount"]').val(total_amount.toFixed(2));
            console.log(till);
            $('input[name="till"]').val(JSON.stringify(till));
        }

    </script>
@endsection
