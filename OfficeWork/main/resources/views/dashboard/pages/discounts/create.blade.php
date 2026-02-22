@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.discounts.index') }}';"><b>Discounts</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($discount) ? 'Update' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <style>
        .custom-multiselect {
            width: 100%; /* Set the width to 100% of its container */
        }
    </style>
    <form id="users-form" action="{{ route('settings.discounts.store') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-12">
                <div class="card min-height-full-body">
                    <div class="card-body">
                        <input type="hidden" name="discount_id" value="{{ isset($discount) ? $discount->id : ''}}">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="firstNameInput" class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" placeholder="Discount Name" name="name" value="{{ isset($discount) ? $discount->name : '' }}" required>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label class="col-form-label-sm">Active</label>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" name="active" type="checkbox" {{ old('active') || isset($discount) && $discount->active ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
{{--                        <div class="row mb-2">--}}
{{--                            <div class="col-xl-3 col-lg-3 col-md-6">--}}
{{--                                <div class="form-check">--}}
{{--                                    <input class="form-check-input rounded-1" name="default" type="checkbox" {{ isset($discount) && $discount->default ? 'checked' : '' }}>--}}
{{--                                    <label class="col-form-label-sm">Set as Default Discount</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="row mb-2">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="firstNameInput" class="col-form-label-sm">Amount <span class="text-danger">*</span></label>
                                <div class="d-flex">
                                    <select class="form-control form-control-sm w-50 border-right-corner" name="type" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                        <option value="%" {{ isset($discount) && $discount->type == '%' ? 'selected' : '' }}>%</option>
                                        <option value="$" {{ isset($discount) && $discount->type == '$' ? 'selected' : '' }}>$</option>
                                    </select>
                                    <input type="number" step="0.01" name="amount" class="form-control form-control-sm w-50" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;" value="{{ isset($discount) ? $discount->amount : 0.00 }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="start_date" class="col-form-label-sm">Type</label>
                                <select class="form-control form-control-sm border-right-corner" name="discount_type">
                                    <option value="fixed" {{ isset($discount) && $discount->discount_type == "permanent" ? 'selected' : '' }}>Fixed</option>
                                    <option value="time based" {{ isset($discount) && $discount->discount_type == "time period" ? 'selected' : '' }}>Time Based</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2  {{ isset($discount) && $discount->discount_type == "time based" ? '' : 'd-none' }}" id="start_date">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="start_date" class="col-form-label-sm">Start Date</label>
                                <div class="input-group date" id="datetimepicker5">
                                    <input type="datetime-local" class="form-control form-control-sm" name="start_date" value="{{ isset($discount) ? $discount->start_date : '' }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2  {{ isset($discount) && $discount->discount_type == "time based" ? '' : 'd-none' }}" id="end_date">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="end_date" class="col-form-label-sm">End Date</label>
                                <div class="input-group date" id="datetimepicker5">
                                    <input type="datetime-local" class="form-control form-control-sm" name="end_date" value="{{ isset($discount) ? $discount->end_date : '' }}"/>
                                </div>
                            </div>
                        </div>
{{--                        <div class="row mb-2">--}}
{{--                            <div class="col-xl-3 col-lg-3 col-md-6">--}}
{{--                                <label class="col-form-label-sm">Applicable to Branches: <span class="text-danger">*</span></label><br>--}}
{{--                                @php--}}
{{--                                    $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();--}}
{{--                                @endphp--}}
{{--                                <select multiple="multiple" class="form-control form-control-sm custom-multiselect" name="branches[]" id="branch">--}}
{{--                                    @foreach($business_branches as $branch)--}}
{{--                                        <option value="{{ $branch->id }}" selected>{{$branch->branch_name}}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <br>
                        <div class="row">
                            <div class="col-4 d-flex justify-content-end">
                                <a href="{{ route('settings.discounts.index') }}" class="btn btn-sm bg-gradient-faded-dark text-white">Close</a>
                                <button type="submit" class="btn btn-sm bg-dark text-white ms-2"> {{ isset($discount) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script>
        $(document).ready(function () {
            $('#branch').multiselect();
        });
        $(window).on('load', function() {
            if('{{ session()->has('success') }}' == 1){
                showSuccess();
            }
        });

        $('select[name="discount_type"]').on('change', function (){
           if ($(this).val() === "permanent"){
               $('#start_date').toggleClass('d-none');
               $('#end_date').toggleClass('d-none');
           }else{
               $('#start_date').toggleClass('d-none');
               $('#end_date').toggleClass('d-none');
           }
        });

        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }

            const specialChars = /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");
        $('form[id="users-form"]').validate({
            rules: {
                first_name: {
                    required: true,
                    special_char: true,
                },
                last_name: {
                    special_char: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                },
                joining_date: {
                    required: true
                },
                role: {
                    required: true
                },
            },
            messages: {
                email: {
                    email: 'Enter a valid email'
                },
            },
            submitHandler: function(form) {
                $('#loaderModal').modal('show');
                form.submit();
            }
        });
    </script>
@endsection
