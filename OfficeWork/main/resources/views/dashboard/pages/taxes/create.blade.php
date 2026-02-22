@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.taxes.index') }}';"><b>Taxes</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b> {{ isset($tax) ? 'Update' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <style>
        .custom-multiselect {
            width: 100%; /* Set the width to 100% of its container */
        }
    </style>
    <form id="users-form" action="{{ isset($tax) ? route('settings.taxes.update', $tax) : route('settings.taxes.store') }}" method="post">
        @csrf
        @if(isset($tax)) @method('PUT') @endif
        <div class="row">
            <div class="col-12">
                <div class="card min-height-full-body">
                    <div class="card-body">
                        <input type="hidden" name="tax_id" value="{{ isset($tax) ? $tax->id : ''}}">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="name" class="col-form-label-sm">Tax Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" placeholder="Tax Name" name="name" value="{{ isset($tax) ? $tax->name : '' }}" required>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label class="col-form-label-sm">Active</label>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" name="active" type="checkbox" {{ old('active') || isset($tax) && $tax->active ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input rounded-1" name="default" type="checkbox" {{ old('default') || isset($tax) && $tax->default ? 'checked' : '' }}>
                                    <label class="col-form-label-sm">Apply automatically to each line item</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-xl-3 col-lg-3 col-md-6">
                                <label for="firstNameInput" class="col-form-label-sm">Rate / Amount <span class="text-danger">*</span></label>
                                <div class="d-flex">
                                    <select class="form-control form-control-sm w-50 border-right-corner" name="type" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;" required>
                                        <option value="%" {{ isset($tax) && $tax->type == '%' ? 'selected' : '' }}>%</option>
                                        <option value="$" {{ isset($tax) && $tax->type == '$' ? 'selected' : '' }}>$</option>
                                    </select>
                                    <input type="number" name="amount" class="form-control form-control-sm w-50" placeholder="$" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;" value="{{ isset($tax) ? $tax->amount : 0.0 }}">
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
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Tax Class & Rate (Subclass)</p>
                        <div class="col-xl-3 col-lg-3 col-md-6">
                            <label for="name" class="col-form-label-sm">Class</label>
                            <div class="d-flex justify-content-between align-items-center" id="checklist-input-section">
                                <input type="text" id="tax-class-input" class="form-control form-control-sm" placeholder="Class">
                                <button type="button" onclick="addTaxClass()" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-2 ms-2"><i class="fa fa-plus text-xxs me-1"></i><span>Add</span></button>
                            </div>
                            <br>
                            <div id="taxclass-section">
                                <label for="name" class="col-form-label-sm">Rate (%)</label>
                                @if(isset($tax))
                                    @foreach($tax->tax_class as $tax_class)
                                        <div class="mb-2 d-flex align-items-center">
                                            <input type="hidden" name="tax_class_id" value="{{ $tax_class->id }}">
                                            <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="{{ $tax_class->name }}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                                            <input type="number" class="form-control form-control-sm w-60 taxclass-input" value="{{ $tax_class->pivot->rate }}" placeholder="%" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                                            <i class="fa fa-edit cursor-pointer text-primary px-2"></i>
                                            <i class="far fa-trash-alt cursor-pointer text-danger"></i>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-4 d-flex justify-content-end">
                                <a href="{{ route('settings.taxes.index') }}" class="btn btn-sm bg-gradient-faded-dark text-white">Cancel</a>
                                <button type="submit" class="btn btn-sm bg-gradient-dark ms-2 click-once"> {{ isset($tax) ? 'Update' : 'Save' }}</button>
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

            $('.fa-trash-alt').click(function() {
                $(this).closest('.d-flex').remove();
            });

            // Handling the click event on the edit icon
            $('.fa-edit').click(function() {
                var $input = $(this).siblings('input[type="text"]');
                $input.removeAttr('disabled')  // Enables the input
                    .val($input.attr('placeholder'))  // Sets the input's value to its current placeholder
                    .focus();  // Optionally sets focus to the input
            });

            // Update placeholder on input change
            $('input[type="text"]').on('input', function() {
                $(this).attr('placeholder', $(this).val());  // Updates the placeholder to the current value
            });
        });

        $(window).on('load', function() {
            if('{{ session()->has('success') }}' == 1){
                showSuccess();
            };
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
                // $('#loaderModal').modal('show');
            }
        });

        $("form").submit(function() {
            var $taxClasses = $("<input/>", {
                type: 'hidden',
                name: 'taxClasses',
                value: getTaxClasses()
            });
            $(this).append($taxClasses);
            this.submit();
        });

        function addTaxClass(){
            let tax_class = $('#tax-class-input');
            $('#taxclass-section').append(`
            <div class="mb-2 d-flex align-items-center">
                    <input type="text" disabled class="form-control form-control-sm pe-0 w-40" placeholder="${tax_class.val()}" style="border-top-right-radius: 0rem !important; border-bottom-right-radius: 0rem !important;">
                    <input type="number" class="form-control form-control-sm w-60 taxclass-input" placeholder="%" style="border-top-left-radius: 0rem !important; border-bottom-left-radius: 0rem !important;">
                    <i class="fa fa-edit cursor-pointer text-primary px-2"></i>
                    <i class="far fa-trash-alt cursor-pointer text-danger"></i>
            </div>
            `);

            tax_class.val('');
        }

        function getTaxClasses(){
            var taxClasses = {};

            $("#taxclass-section .d-flex").each(function() {
                var tax_class_id = $(this).find("input[name='tax_class_id']").val();
                var placeholder = $(this).find("input[type=text]").attr("placeholder");
                var value = $(this).find("input[type=number]").val();
                taxClasses[placeholder] = value;
            });
            return JSON.stringify(taxClasses);
        }
    </script>
@endsection
