<div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body m-2">
                <div class="d-flex justify-content-between">
                    <button type="button" class="revert" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#searchCustomerModal" aria-label="Close">
                        <i class="fas fa-arrow-circle-left text-primary"></i>
                    </button>
                    <button type="button" id="closeAddCustomerModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="d-flex align-items-center my-3">
                    <i class="fas fa-user-plus me-2" style="font-size: 24px" aria-hidden="true"></i>
                    <h6 class="text-dark font-weight-bolder m-0">New Customer</h6>
                </div>
                @if($errors->any())
                    {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                @endif
                <form id="individual_form" name="individual_form" role="form">
                    @csrf
                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Customer Type</label>
                            <select class="form-control form-control-sm" name="type" id="customer_type">
                                <option value="individual" selected>Individual</option>
                                <option value="business">Business</option>
                            </select>
                        </div>
                    </div>
                    <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Customer Details</p>
                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" id="first_name" placeholder="First Name" name="first_name" value="{{ isset($customer) ? $customer->first_name : '' }}">
                        </div>
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" id="last_name" placeholder="Last Name" name="last_name" value="{{ isset($customer) ? $customer->last_name : '' }}">
                        </div>
                        <div class="col-4">
                            <div class="form-check form-switch mt-4 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="store_credits" {{ isset($customer) && $customer->store_credits ? 'checked' : '' }}>
                                <label class="col-form-label-sm ms-2">Allow Store Credits</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                            <input list="businesses" class="form-control form-control-sm @error('business_name') is-invalid @enderror" placeholder="New Business Name"  name="business_name" value="{{ old('business_name', $customer->business_name ?? '') }}">
                            @error('business_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                        </div>
                    </div>
                    <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Contact Details</p>
                    <div class="row">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-sm w-100" id="email" placeholder="Email" name="email" value="{{ isset($customer) ? $customer->email : '' }}" required>
                        </div>
                        <div class="col-4">
                            <div>
                                <label for="firstNameInput" class="col-form-label-sm">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm w-100 individual_phone" placeholder="Phone" name="phone" value="{{ isset($customer) ? $customer->phone : '' }}" required>
                            </div>
                            <div class="d-flex align-items-center justify-content-end">
                                <label class="col-form-label-sm">Receive Texts Alerts</label>
                                <div class="form-check ms-2">
                                    <input name="require_quote" class="form-check-input" type="checkbox" {{ isset($customer) && $customer->receive_texts ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="col-form-label-sm">Secondary Phone</label>
                            <input type="text" class="form-control form-control-sm individual_secondary_phone" placeholder="Secondary Phone" name="secondary_phone" value="{{ isset($customer) ? $customer->secondary_phone : '' }}">
                        </div>
                    </div>
                    <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mb-0">Address Details</p>
                    <div class="row">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Address</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" value="{{ isset($customer) ? $customer->address1 : '' }}">
                        </div>
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">State</label>
                            <input type="text" class="form-control form-control-sm" placeholder="State" name="state" value="{{ isset($customer) ? $customer->state : '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">City</label>
                            <input type="text" class="form-control form-control-sm" placeholder="City" name="city" value="{{ isset($customer) ? $customer->state : '' }}">
                        </div>
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="post_code" value="{{ isset($customer) ? $customer->post_code : '' }}">
                        </div>
                        <div class="col-4">
                            <label for="firstNameInput" class="col-form-label-sm">Country</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Country" name="country" value="{{ isset($customer) ? $customer->post_code : '' }}">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12 d-flex justify-content-end">
                            <button type="button" onclick="clearForm('#individual_form')" class="btn bg-gradient-faded-dark text-white" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" id="submit-customer-form" class="btn bg-gradient-success ms-2">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    let individual_phone, individual_secondary_phone, business_phone, business_secondary_phone, business_representative_phone;
    $(window).on('load', function() {
        individual_phone = initilizeInputTel(document.querySelector(".individual_phone"), 'individual_phone_number');
        individual_secondary_phone = initilizeInputTel(document.querySelector(".individual_secondary_phone"), 'individual_secondary_phone_number');
    });

    $('#submit-customer-form').click(function (){
        $('form[id="individual_form"]').validate({
            rules: {
                first_name: { required: true, special_char: true },
                last_name: { special_char: true },
                email: {required: true, email: true },
                individual_phone: {required: true },
                business_name: {special_char: true },
                representative_email: {email: true },
            }
        });

        if ($("#individual_form").valid()) {
            var form = document.forms.namedItem("individual_form");
            var formData = new FormData(form);
            $("input[name='phone']").val(individual_phone.getNumber(intlTelInputUtils.numberFormat.E164));
            $("input[name='secondary_phone']").val(individual_secondary_phone.getNumber(intlTelInputUtils.numberFormat.E164));

            $('input').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            storeCustomerRequest(formData);
        }
    });

    function clearForm(form){
        $(form).find('input:text, input:password, input:file, select, textarea').val('');
        $(form).find('input:radio, input:checkbox').prop('checked', false);
        $(form).find('select').prop('selectedIndex', 0);
    }

    function storeCustomerRequest(data){
        $.ajax({
            type: 'POST',
            url: '{{ route('customers.store')}}',
            contentType: false,
            processData: false,
            data: data,
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            success: function (xhr) {
                xhr.data.lead = 1;
                showDetails(JSON.stringify(xhr.data));
                $('#closeAddCustomerModal').click();
                $("#close-customer-modal").click();
                clearForm('#individual_form')
            },
            error: function (xhr){
                showError();
                if(xhr.status === 422){
                    let errors = xhr.responseJSON['errors'];
                    let inputs = Object.keys(errors);
                    inputs.forEach(function (input){
                        $(`input[name="${input}"]`).addClass('is-invalid').after(`<span class="invalid-feedback" role="alert"><strong>${errors[input]}</strong></span>`);
                    });
                }
            }
        });
    }
</script>
