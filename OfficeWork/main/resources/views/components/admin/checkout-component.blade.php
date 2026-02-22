<style>
    /* c-steps */
    .c-step {
        position: relative;
        min-height: 1em;
        color: gray;
    }
    .c-step + .c-step {
        margin-top: 1.5em
    }
    .c-step > div:first-child {
        position: static;
        height: 0;
    }
    .c-step > div:not(:first-child) {
        margin-left: 1.5em;
        padding-left: 1em;
    }
    .c-step.c-step-active {
        color: #cb0c9f
    }
    .c-step.c-step-active .circle {
        background-color: #cb0c9f;
    }

    /* Circle */
    .circle {
        background: gray;
        position: relative;
        width: 1.5em;
        height: 1.5em;
        line-height: 1.5em;
        border-radius: 100%;
        color: #fff;
        text-align: center;
        box-shadow: 0 0 0 3px #fff;
    }

    .circle::after {
        content: ' ';
        position: absolute;
        display: block;
        top: 24px;
        left: 50%; /* Adjust position if needed */
        height: 100%;
        width: 1px;
        background-color: rgba(0, 0, 0, 0.25);
        transform: translateX(-50%) scale(1, 2); /* Adjust transform */
        transform-origin: top;
        z-index: 1; /* Ensure the line is above the circle */
    }
    .c-step:last-child .circle:after {
        display: none
    }

    /* c-stepper Titles */
    .title {
        line-height: 1.5em;
        font-weight: bold;
    }
    .caption {
        font-size: 0.8em;
    }
</style>
 @php
     $checkout = $ticket?->checkout->first();
 @endphp
<div class="modal fade" id="checkoutModal" tabindex="-1" role="dialog" aria-labelledby="checkoutModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <h5 class="text-dark font-weight-bolder">Checkout</h5>
                    <button type="button" id="closeAddItemModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form name="checkout-form">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                    <div class="p-2 accordion"  id="accordionExample">
                        <!-- c-stepper HTML -->
                        <div class="c-step c-step-active accordion-item cursor-pointer">
                            <div>
                                <div class="circle">1</div>
                            </div>
                            <div class="d-flex flex-column">
                                <div class="title" data-bs-toggle="collapse" data-bs-target="#collapseStep2" aria-expanded="true" aria-controls="collapseStep2">Delivery</div>
                                <div id="collapseStep2" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <label for="shipping_type" class="col-form-label-sm">Delivery Method</label>
                                                <fieldset id="schedule_out_group">
                                                    <input type="radio" name="delivery"
                                                           class="c-radio-input ms-2 cursor-pointer" value="{{ \App\Enums\CheckoutStatusEnum::PICKUP->value }}" @if(in_array($checkout?->delivery, [\App\Enums\CheckoutStatusEnum::PICKUP->value, \App\Enums\CheckoutStatusEnum::READY_FOR_PICKUP->value ])) checked @endif>
                                                    <label class="col-form-label-sm">Pickup</label></input>
                                                    <input type="radio" name="delivery"
                                                           class="c-radio-input ms-2 cursor-pointer" id="shipping_schedule_out"
                                                           value="{{ \App\Enums\CheckoutStatusEnum::SHIPPING->value }}"  @if(in_array($checkout?->delivery, [\App\Enums\CheckoutStatusEnum::SHIPPING->value, \App\Enums\CheckoutStatusEnum::READY_FOR_SHIPPING->value ])) checked @endif>
                                                    <label class="col-form-label-sm">Shipping</label></input>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="p-3 d-none" id="shipping_details">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label for="shipping_type" class="col-form-label-sm">Choose Courier Type</label>
                                                    <select class="form-control form-control-sm border-right-corner c-input"
                                                            name="courier_type" id="courier_type">
                                                        <option value="none" selected>None</option>
                                                        <option value="FedEx">FedEx</option>
                                                        <option value="AuPost">AuPost</option>
                                                        <option value="UPS">UPS</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 d-flex align-items-end">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="primary_address_input">
                                                        <label class="col-form-label-sm">Same as Customer Address</label>
                                                    </div>
                                                </div>
                                                <div class="col-12" id="secondary_address_details">
                                                    <label for="firstNameInput" class="col-form-label-sm">Secondary Address</label>
                                                    <div>
                                                        <input type="text" class="form-control form-control-sm" placeholder="Warehouse/Store or Customer Address." name="secondary_address">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-sm btn-dark me-2 btn-next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="c-step accordion-item cursor-pointer">
                            <div>
                                <div class="circle">2</div>
                            </div>
                            <div class="d-flex flex-column">
                                <div class="title" data-bs-toggle="collapse" data-bs-target="#collapseStep3" aria-controls="collapseStep3">Close Ticket</div>
                                <div id="collapseStep3" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="text-start my-4">
                                            <div class="d-none" id="due-payments-alert"></div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-sm btn-dark me-2 btn-previous">Previous</button>
                                            <button type="button" id="close-ticket" onclick="checkout()" class="btn btn-sm btn-primary">Close Ticket</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End c-stepper HTML -->
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $(".btn-next").click(function(){
            var $currentCollapse = $(this).closest('.accordion-item').find('.collapse');
            var $nextCollapse = $currentCollapse.closest('.c-step').next().find('.collapse');

            $currentCollapse.collapse('hide');
            $nextCollapse.collapse('show');

            $nextCollapse.closest('.c-step').addClass('c-step-active');
            $currentCollapse.closest('.c-step').removeClass('c-step-active');
        });

        $(".btn-previous").click(function(){
            var $currentCollapse = $(this).closest('.accordion-item').find('.collapse');
            var $previousCollapse = $currentCollapse.closest('.c-step').prev().find('.collapse');

            $currentCollapse.collapse('hide');
            $previousCollapse.collapse('show');

            $previousCollapse.closest('.c-step').addClass('c-step-active');
            $currentCollapse.closest('.c-step').removeClass('c-step-active');
        });

        var balance = removeCurrencySymbol($('#payment-balance-info').text());
        setDueBalance(balance);
    });

    function setDueBalance(balance){
        if(parseFloat(balance) > 0){
            $('#due-payments-alert').removeClass('d-none').html(`
                   <h3 class="text-danger font-weight-bold">Due Payment $${balance}</h3>
                            <p class="text-dark text-sm">Either clear the payment through the billing or close the ticket to create an invoice automatically for this ticket.</p>
           `);
        }else{
            $('#due-payments-alert').empty().addClass('d-none');
        }
    }

    $("#schedule_out_group  .c-radio-input").on('change', function () {
        let delivery  = $('input[name="delivery"]:checked').val();
        if(delivery === 'none'){
            $('#shipping_details').addClass('d-none');
        }else if(delivery === 'shipping'){
            $('#shipping_details').removeClass('d-none');
        }else{
            $('#shipping_details').addClass('d-none');
        }
    });

    function checkout(){
        let save_next_action = 'none';
        let balance = 0.0;
        if(!$('#due-payments-alert').hasClass('d-none')){
            save_next_action = 'invoice';
            balance = removeCurrencySymbol($('#payment-balance-info').text());
        }

        var form = document.forms.namedItem("checkout-form");
        var formData = new FormData(form);
        formData.append('save_next_action', save_next_action);
        formData.append('invoice_amount', balance);
        formData.append('ticket_id', $('input[name="ticket_id"]').val());
        $.ajax({
            type: 'POST',
            url: '{{ route('checkout.store') }}',
            contentType: false,
            processData: false,
            data: formData,
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            beforeSend: function(){
                setTimeout( $('#loaderModal').modal('show'), 2000);
            },
            success: function (xhr) {
                if('{{ request()->routeIs('invoice.edit') }}')
                {
                    window.location.href = '{{ route('invoice.index') }}';
                    return;
                }
                window.location.href = '{{ route('work-order.index') }}';
            },
            error: function (xhr) {
                showError();
                if (xhr.status == 422) {
                    let keys = Object.keys(xhr.responseJSON['errors']);
                    if (jQuery.inArray("category_id", keys) !== -1) {
                        $('#category-error').removeClass('d-none');
                        window.scrollTo(0, 0);
                    } else {
                        $('#category-error').addClass('d-none');
                    }
                    if (jQuery.inArray("customer_id", keys) !== -1) {
                        $('#customer-error').removeClass('d-none');
                        window.scrollTo(0, 0);
                    } else {
                        $('#customer-error').addClass('d-none');
                    }
                }
            }
        });
    }
</script>

