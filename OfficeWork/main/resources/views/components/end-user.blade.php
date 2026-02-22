<div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark font-weight-bolder">New Customer</h5>
                <button type="button" id="close-customer-modal" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if($errors->any())
                    {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                @endif
                <form id="user_form" name="user_form">
                    @csrf
                    <input type="hidden" name="business_id" value="{{ Auth::guard('customer')->user()->id }}">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">First Name</label>
                                    <input type="text" class="form-control form-control-sm" id="first_name" placeholder="First Name" name="first_name" required>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">Last Name</label>
                                    <input type="text" class="form-control form-control-sm" id="last_name" placeholder="Last Name" name="last_name">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Email</label>
                                        <input type="email" class="form-control form-control-sm" id="email" placeholder="Email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                        <input type="tel" class="form-control form-control-sm" id="phone" placeholder="Phone" name="phone" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Address</label>
                                        <input type="text" class="form-control form-control-sm" placeholder="Address" name="address" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">State</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="State" name="state" required>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                    <label for="firstNameInput" class="col-form-label-sm">Postcode</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Postcode" name="post_code">
                                </div>
                            </div>
                            <div class="row">
                                <div class="text-end">
                                    <button id="end-user-submit-btn" type="button" class="btn bg-gradient-dark y-4 mb-2">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $("#end-user-submit-btn").on("click", function(e) {
        e.preventDefault();
        if($("#user_form").valid()){
            let form  = document.forms.namedItem("user_form");
            var formData = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '{{ route('b2b.user.store') }}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function (xhr) {
                    showSuccess();
                    showDetails(xhr.data);
                    $('#addCustomerModal').modal('hide');
                    form.reset();
                },

                error: function (xhr,status,error){
                    showError();
                }
            });
        }
    });

    function showDetails(customer) {
        $('#c-id').val(customer.id);
        $('.c-full-name').text(customer.full_name);
        $('.c-name-prefix').text(customer.name_prefix);
        $('.c-type').text(customer.type);
        console.log(customer.type);
        $('.c-account_balance').text(formatCurrency(customer.store_credits));
        customer.lead === 1 ? $('#c-lead').removeClass('d-none') : $('#c-lead').addClass('d-none');
        customer.show_history === true ? $('#c-history').removeClass('d-none') : $('#c-history').addClass('d-none');
        let businessName = customer.business_name;
        $('#c-business-name').text(businessName == null ? '----' : businessName).
        removeClass('text-info').removeClass('text-danger').
        addClass(businessName == null ? 'text-secondary' : (customer.type == 'individual' ? 'text-info' : 'text-danger'));
        $('.c-phone').text(customer.phone);
        $('.c-email').text(customer.email);
        let state = customer.state == null ? '' : ', '+customer.state;
        let country = customer.country == null ? '' : ', '+customer.country;
        let post_code = customer.post_code == null ? '' : ', '+customer.post_code;
        let address = customer.address == null ? '----' : customer.address+state+country+post_code;
        $('#c-location').text(address);

        $("#closeSearchCustomerModal").click();
        $('.c-add-request-btn').hide();
        $('#customer-error').addClass('d-none');
        $('.customer_details').removeClass('d-none');
        $('.no_customer_details').addClass('d-none');
        $('#editCustomerAction').removeClass('d-none');
    }
</script>
