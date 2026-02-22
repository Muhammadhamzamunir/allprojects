<div class="card">
    <div class="card-header border-dotted">
        <div class="d-flex justify-content-start align-items-center mb-1">
            <span class="opacity-7 font-weight-bolder text-sm">Delivery Method</span>
            @php
                $ticket = $checkout?->ticket->first();
                $work_order = $ticket?->work_order->first();
            @endphp
        </div>
    </div>
    <input type="hidden" name="checkout_id" value="{{ $checkout?->id }}">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <fieldset id="schedule_out_group">
                    <input type="radio" name="delivery"
                           class="c-radio-input ms-2 cursor-pointer" value="none" checked {{ $ticket?->status =="closed" ? 'disabled' : '' }}>
                    <label class="col-form-label-sm">None</label></input>
                    <input type="radio" name="delivery"
                           class="c-radio-input ms-2 cursor-pointer" value="pickup" @if(in_array($checkout?->delivery, [\App\Enums\CheckoutStatusEnum::PICKUP->value, \App\Enums\CheckoutStatusEnum::READY_FOR_PICKUP->value ])) checked @endif {{ $ticket?->status =="closed" ? 'disabled' : '' }}>
                    <label class="col-form-label-sm">Pickup</label></input>
                    <input type="radio" name="delivery"
                           class="c-radio-input ms-2 cursor-pointer" id="shipping_schedule_out"
                           value="shipping" @if(in_array($checkout?->delivery, [\App\Enums\CheckoutStatusEnum::SHIPPING->value, \App\Enums\CheckoutStatusEnum::READY_FOR_SHIPPING->value ])) checked @endif {{ $ticket?->status =="closed" || $checkout?->status == "completed" ? 'disabled' : '' }}>
                    <label class="col-form-label-sm">Shipping</label></input>
                </fieldset>
            </div>
        </div>
        <div
            class="p-3 {{ $checkout?->delivery == 'shipping' ? '' : 'd-none' }}"
            id="shipping_details">
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <label for="shipping_type" class="col-form-label-sm">Choose Courier Type</label>
                    <select class="form-control form-control-sm border-right-corner c-input"
                            name="courier_type" id="courier_type">
                        <option value="none" selected>None</option>
                        <option value="FedEx" {{ $checkout?->courier_type == 'FedEx' ? 'selected': '' }}>FedEx</option>
                        <option value="AuPost" {{ $checkout?->courier_type == 'AuPost' ? 'selected': '' }}>AuPost</option>
                        <option value="UPS" {{ $checkout?->courier_type == 'UPS' ? 'selected': '' }}>UPS</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="primary_address_input" {{ $checkout?->secondary_address ? '' : 'checked' }}>
                        <label class="col-form-label-sm">Same as Customer Address</label>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12  {{ $checkout?->secondary_address ? '' : 'd-none' }}" id="secondary_address_details">
                    <label for="firstNameInput" class="col-form-label-sm">Secondary Address</label>
                    <div>
                        <input type="text" class="form-control form-control-sm" placeholder="Warehouse/Store or Customer Address." name="secondary_address" value="{{ $checkout?->secondary_address }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $("#schedule_out_group  .c-radio-input").on('change', function () {
        let delivery  = $('input[name="delivery"]:checked').val();
        let payment =  removeCurrencySymbol($('#payment-amount-info').text());
        let checkout = ('{{ $checkout?->id }}' === '');
      if(delivery === 'none'){
           $('#mark-delivery-as-completed').addClass('disabled');
           $('#close-ticket-btn').addClass('disabled');
            $('#delivery_info').text(checkout ? '----' : 'Ready');
            $('#shipping_details').addClass('d-none');
       }else if(delivery === 'shipping'){
            let courier_type = $('#courier_type').val();
            $('#delivery_info').text((checkout ? '' : 'Ready for ')+ucfirst(delivery)+` (${courier_type})`);
            $('#shipping_details').removeClass('d-none');

           $('#mark-delivery-as-completed').removeClass('disabled');
           if(payment !== 0 && payment !== ""){
               if($('#mark-delivery-as-completed').is(':checked')){
                    $('#close-ticket-btn').removeClass('disabled');
               }
           }
        }else{
            $('#delivery_info').text( (checkout ? '' : 'Ready for ')+ucfirst(delivery));
            $('#shipping_details').addClass('d-none');

           $('#mark-delivery-as-completed').removeClass('disabled');
           if(payment !== 0 && payment !== ""){
               if($('#mark-delivery-as-completed').is(':checked')){
                   $('#close-ticket-btn').removeClass('disabled');
               }
           }
        }
    });

    $('#mark-delivery-as-completed').on('change', function (){
        if($('#mark-delivery-as-completed').is(':checked')){
            let delivery  = $('input[name="delivery"]:checked').val();
            if(delivery !== 'none'){
                $('#close-ticket-btn').removeClass('text-dark disabled').addClass('text-white');
            }
            let delivery_text =  $('#delivery_info').text();
            if(delivery_text.includes("Ready for Pickup")){
                $('#delivery_info').text('Picked Up');
            }else if(delivery_text.includes("Ready for Shipping")){
                let method = delivery_text.split('(')[1];
                $('#delivery_info').text('Shipped (' +method);
            }
            $("#courier_type").attr('disabled', true);
            $("#schedule_out_group  .c-radio-input").attr('disabled', true);
        }else{
            $('#close-ticket-btn').addClass('text-dark disabled').removeClass('text-white');
            let delivery_text =  $('#delivery_info').text();
            if(delivery_text.includes("Picked Up")){
                $('#delivery_info').text('Ready for Pickup');
            }else if(delivery_text.includes("Ready for Shipping")){
                let method = delivery_text.split('(')[1];
                $('#delivery_info').text('Shipped (' +method);
            }
            $("#schedule_out_group  .c-radio-input").attr('disabled', false);
            $("#courier_type").attr('disabled', false);
        }
    });

    $("#courier_type").on('change', function () {
        let courier_type = $('#courier_type').val().trim();
        let checkout = ('{{ $checkout?->id }}' === '');
        $('#delivery_info').text((checkout ? '' : 'Ready for ')+`Shipping (${ucfirst(courier_type)})`);

    });

    $('#primary_address_input').on('change', function (){
        if($('#primary_address_input').is(':checked')){
            $('#secondary_address_details').addClass('d-none');
        }else{
            $('#secondary_address_details').removeClass('d-none');
        }
    });
</script>
