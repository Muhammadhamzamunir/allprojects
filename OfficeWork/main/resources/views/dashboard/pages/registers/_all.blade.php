@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Registers</b></li>
@endsection
@section('page-content')
    <div class="card min-height-full-body">
        <div class="card-body p-4">
            @php
                $business_users = \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers();
            @endphp
{{--            @if(Auth::user()->hasAnyRole(['business owner', 'store manager']))--}}
{{--                <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <form id="transaction-register-form" action="{{ route('transaction-register.store') }}" method="post">--}}
{{--                        @csrf--}}
{{--                        <input type="hidden" id="register_id" name="register_id" class="d-none">--}}
{{--                        <div class="d-flex align-items-end">--}}
{{--                            <div class="mb-3">--}}
{{--                                <label for="firstNameInput" class="col-form-label-sm">Register Name</label>--}}
{{--                                <input type="text" class="form-control form-control-sm" placeholder="Register Name" id="register_name" name="name" value="{{ isset($branch) ? $branch->branch_name : '' }}" required>--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <button id="submit-btn" type="submit" class="btn btn-sm bg-gradient-dark ms-2">Add</button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            @endif--}}

            <div class="row">
                @if(count($registers) > 0)
                    @foreach($registers as $key => $register)
                        <div class="col-lg-2 col-md-3 col-sm-4 mb-4">
                        <div class="card border card-plain border-radius-lg">
                            <div class="card-header mx-2 p-3 text-center">
                                <div class="icon icon-shape icon-lg bg-gradient-primary shadow text-center border-radius-lg">
                                    <i class="fas fa-cash-register opacity-10"></i>
                                </div>
                                <li class="nav-item dropdown pe-2  me-2 d-flex align-items-center position-absolute" style="right: 16px; top: 20px">
                                    <a href="javascript:;" class="nav-link text-body p-0 d-flex align-items-center" id="dropdownRegisterMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v ms-auto text-dark cursor-pointer"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownRegisterMenu">
                                        <li>
{{--                                            <a class="dropdown-item border-radius-md" onclick="editRegister(JSON.parse('{{ $register }}'), JSON.parse('{{ $register->users }}'))"><i class="fas fa-pencil-alt text-xs"></i>  Edit</a>--}}
                                            <a class="dropdown-item border-radius-md {{ $register->status == "open" ? 'd-none' : '' }}" href="{{ route('transaction-register.show', ['transaction_register' => $register, 'action' => 'open']) }}"><i class="fas fa-external-link-alt text-xs"></i>  Open</a>
                                            <a class="dropdown-item border-radius-md {{ $register->status != "open" ? 'd-none' : '' }}" href="{{ route('transaction-register.show', ['transaction_register' => $register, 'action' => 'closed']) }}"><i class="fas fa-power-off text-xs"></i>  Close</a>
                                            <a class="dropdown-item border-radius-md {{ $register->status != "open" ? 'disabled' : '' }}" href="{{ route('transaction-register.show', ['transaction_register' => $register, 'action' => 'payin']) }}"><i class="fas fa-credit-card text-xs"></i>  Pay In</a>
                                            <a class="dropdown-item border-radius-md {{ $register->status != "open" ? 'disabled' : '' }}" href="{{ route('transaction-register.show', ['transaction_register' => $register, 'action' => 'payout']) }}"><i class="fas fa-money-check-alt text-xs"></i>  Pay Out</a>
                                            <a class="dropdown-item border-radius-md" href="{{ route('transaction-register.show', ['transaction_register' => $register, 'action' => 'history', 'start' => \Illuminate\Support\Carbon::today(), 'end' => \Illuminate\Support\Carbon::now()]) }}"><i class="fas fa-clock text-xs"></i> History</a>
{{--                                            <form action="{{ route('transaction-register.destroy', $register) }}" method="post">--}}
{{--                                                @csrf--}}
{{--                                                @method('DELETE')--}}
{{--                                                <button type="submit" class="dropdown-item border-radius-md"><i class="fas fa-trash text-xs"></i> Archive</button>--}}
{{--                                            </form>--}}
                                        </li>
                                    </ul>
                                </li>
                            </div>
                            <div class="card-body pt-0 p-3 text-center">
                                <h6 class="text-center text-sm mb-0">{{ $register->name }} <span class="text-xs">@if($key == 0) ({{ 'Default' }}) @endif</span></h6>
                                <i class="fas fa-circle ms-2 text-xxs text-{{ $register->status == "closed" ? 'danger' : 'success'  }}"></i> <span class="text-xs">{{ ucfirst($register->status) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center {{ Auth::user()->hasAnyRole(['business owner', 'store manager']) ? 'd-none' : '' }}">
                        <h6>You don't have access to any Register</h6>
                    </div>
                @endif
            </div>
        </div>

    </div>
    <script>
        $(document).ready(function () {
            $('#sales_persons').multiselect();
        });
        function toggleSection(action, section) {
            $(action).addClass('d-none');
            $(section).removeClass('d-none');
        }
        function editRegister(register, users){
            $('#register_id').removeClass('d-none').val(register.id);
            $('#register_name').val(register.name);
            $('#sales_persons').empty().append(`
                @foreach($business_users as $user)
                    <option value="{{ $user->id }}"> {{ $user->full_name }}</option>
                @endforeach
            `);

            $('#sales_persons').multiselect('rebuild');
            $('#submit-btn').text('Update');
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

    </script>
@endsection
