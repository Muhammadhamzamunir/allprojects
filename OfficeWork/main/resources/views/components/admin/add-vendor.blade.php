<div class="modal fade" id="newVendorModal" tabindex="-1" role="dialog" aria-labelledby="newItemModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-tag"  style="font-size: 24px"></i>
                        <h6 class="ms-2 modal-title font-weight-bolder" id="exampleModalLabel">Add New Vendor</h6>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <br>
                <form id="vendor_form" class="text-left" name="vendor_form" role="form">
                    @csrf
                    <div class="row mb-2">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                            <input list="businesses" class="form-control form-control-sm" placeholder="New Business Name"  name="name" value="{{ isset($customer) ? $customer->business_name : '' }}" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <div class="form-check form-switch mt-4 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="allow_net_payments" {{ isset($customer) && $customer->receive_texts ? 'checked' : '' }}>
                                <label class="col-form-label-sm ms-2">Allow Net Payments (Coming Soon)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label class="col-form-label-sm">Business Email</label>
                            <input type="email" class="form-control form-control-sm" placeholder="Business Email" name="email" value="{{ isset($customer) ? $customer->email : '' }}" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label class="col-form-label-sm">Business Phone</label>
                            <input type="text" class="form-control form-control-sm business_phone" placeholder="Business Phone" name="phone" value="{{ isset($customer) ? $customer->phone : '' }}" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label class="col-form-label-sm">Secondary Phone</label>
                            <input type="text" class="form-control form-control-sm secondary_phone_business" placeholder="Secondary Phone" name="business_secondary_phone" value="{{ isset($customer) ? $customer->secondary_phone : '' }}">
                        </div>
                    </div>
                    <p class="text-dark col-form-label-sm font-weight-bolder opacity-7 mt-2 mb-2">Address Details</p>
                    <div class="row mt-2">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">Address</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Address" name="business_address" value="{{ isset($customer) ? $customer->address1 : '' }}" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">State</label>
                            <input type="text" class="form-control form-control-sm" placeholder="State" name="business_state" value="{{ isset($customer) ? $customer->state : '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">City</label>
                            <input type="text" class="form-control form-control-sm" placeholder="City" name="business_city" value="{{ isset($customer) ? $customer->state : '' }}">
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="business_post_code" value="{{ isset($customer) ? $customer->post_code : '' }}">
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-6">
                            <label for="firstNameInput" class="col-form-label-sm">Country</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Country" name="business_country" value="{{ isset($customer) ? $customer->post_code : '' }}">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12">
                            <p class="text-dark font-weight-bolder mt-3 mb-3">Representative Details</p>
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-4 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="First Name" name="first_name" value="{{ isset($customer) ? $customer->first_name : '' }}" required>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Last Name" name="last_name" value="{{ isset($customer) ? $customer->last_name : '' }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                        <input type="email" class="form-control form-control-sm" placeholder="Email" name="representative_email" value="{{ isset($customer) ? $customer->representative_email : '' }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div>
                                        <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                        <input type="text" class="form-control form-control-sm representative_phone" placeholder="Phone"  name="representative_phone" value="{{ isset($customer) ? $customer->representative_phone : '' }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 d-flex justify-content-end">
                                    <a class="btn bg-gradient-faded-dark text-white"  data-bs-dismiss="modal">Cancel</a>
                                    <button onclick="addVendor()" type="button" class="btn bg-gradient-success ms-2 click-once"> {{ isset($checkin) ? 'Update' : 'Save' }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">

    function addVendor(){
        if ($("#vendor_form").valid()) {
            var form = document.forms.namedItem("vendor_form");
            var formData = new FormData(form);

            $.ajax({
                type: 'POST',
                url: '{{ route('vendor.store')}}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function (res) {
                    showSuccess();
                    $('#newVendorModal').modal('toggle');

                    if(res.data.length != 0){
                        let _input = $('select[name="vendor_id"]');
                        _input.empty();
                        $.each(res.data, function(key, val ) {
                            _input.append(`
                            <option value="${val.id}">${ val.name }</option>
                        `);
                        });
                    }
                },

                error: function (xhr,status,error){
                    showError();
                }
            });

        }

    }
</script>
