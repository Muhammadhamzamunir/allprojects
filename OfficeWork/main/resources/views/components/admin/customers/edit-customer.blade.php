<div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark font-weight-bolder">Register New Customers</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-lg-6 col-md-6"><h6 class="text-dark font-weight-bolder">Customer Type</h6></div>
                            <div class="col-lg-6 col-md-6 my-sm-auto">
                                <div class="nav-wrapper">
                                    <div class="d-flex">
                                        <div class="form-check me-5">
                                            <input class="form-check-input" type="checkbox" value="" id="individualFormBtn" checked>
                                            <h6 class="text-dark font-weight-bolder">Individual</h6>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="businessFormBtn">
                                            <h6 class="text-dark font-weight-bolder">Business</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($errors->any())
                            {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                        @endif
                        <form id="individual_form" action="{{ route('customers.store')  }}"  class="" method="post" role="form text-left">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <input type="hidden" class="form-control" name="type" value="individual" required>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Customer Details</p>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                            <input type="text" class="form-control" placeholder="First Name" name="first_name" required>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                            <input type="text" class="form-control" placeholder="Last Name" name="last_name">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                                        <input type="text" class="form-control" placeholder="Business Name" name="business_name">
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="as_primary_name">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Make business name as Primary Name</label>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Contact Details</p>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                        <input type="email" class="form-control" placeholder="Email" name="email" required>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" name="receive_emails">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Receive Emails Notifications</label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                        <input type="tel" class="form-control" placeholder="Phone" name="phone" required>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" name="receive_texts">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Receive Texts Alerts</label>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Address Details</p>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Address1</label>
                                        <input type="text" class="form-control" placeholder="Address1" name="address1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Address2</label>
                                        <input type="text" class="form-control" placeholder="Address2" name="address2">
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">State</label>
                                            <input type="text" class="form-control" placeholder="State" name="state" required>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                            <input type="text" class="form-control" placeholder="Postcode" name="post_code">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="text-end">
                                            <button type="submit" class="btn bg-gradient-dark y-4 mb-2">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                        <form id="business_form" action="{{ route('customers.store') }}" method="post" role="form text-left">
                            @csrf
                            <div class="row">
                                <input type="hidden" class="form-control" name="type" value="business" required>
                                <div class="col-12">
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Business Details</p>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Business Name</label>
                                        <input type="text" class="form-control" placeholder="New Business Name"  name="business_name" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Business Phone</label>
                                            <input type="tel" class="form-control" placeholder="Business Phone" name="phone">
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Business Email</label>
                                            <input type="email" class="form-control" placeholder="Business Email" name="email">
                                        </div>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Address Details</p>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                        <input type="text" class="form-control" placeholder="Address1" name="address1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Address2</label>
                                        <input type="text" class="form-control" placeholder="Address2" name="address2">
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">State</label>
                                            <input type="text" class="form-control" placeholder="State" name="state" required>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                            <input type="text" class="form-control" placeholder="Postcode" name="post_code">
                                        </div>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Representative Details</p>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                            <input type="text" class="form-control" placeholder="First Name" name="first_name" required>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                            <input type="text" class="form-control" placeholder="Last Name" name="last_name">
                                        </div>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Contact Details</p>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                        <input type="email" class="form-control" placeholder="Email" name="representative_email" required>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" name="receive_emails">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Receive Emails Notifications</label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                        <input type="tel" class="form-control" placeholder="Phone"  name="representative_phone" required>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" name="receive_texts">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Receive Texts Alerts</label>
                                    </div>
                                    <div class="row">
                                        <div class="text-end">
                                            <button type="submit" class="btn bg-gradient-dark y-4 mb-2">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        showForm = `{{ isset($customer) ? $customer->type : null }}`;
        if(showForm){
            if(showForm == 'individual'){
                $('#individual_form').show();
                $('#business_form').hide();
            }
            if(showForm == 'business'){
                $('#individual_form').hide();
                $('#business_form').show();
            }
        }else{
            $('#business_form').hide();
            $('#individualFormBtn').prop('checked', true);
        }

        $('#individualFormBtn').on("click",function(){
            $('#individual_form').show();
            $('#business_form').hide();
            $('#businessFormBtn').prop('checked', false);
        })

        $('#businessFormBtn').on("click",function(){
            $('#individual_form').hide();
            $('#business_form').show();
            $('#individualFormBtn').prop('checked', false);
        })
    });
</script>
