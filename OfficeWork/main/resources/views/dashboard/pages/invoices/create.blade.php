@extends('dashboard.main')
@section('page-action', 'Create New')
@section('page-title', 'Invoice')
@section('page-content')
    @php $step = "unscheduled"; @endphp
    <style>
        .c-input{
            padding: 14px !important;
            font-weight: 400;
            line-height: 1.5;
            font-size: .825rem;
            border: none;
            border-radius: 0px !important;
            background-color: #f2f4f8;
        }
        .hover-none:hover{
            background-color: #fff !important;
        }
    </style>
    <div class="card z-index-0">
        <form name="invoice-form" id="invoice-form" onsubmit="event.preventDefault();" method="post"
              role="form text-left" enctype="multipart/form-data">
            <input type="hidden" name="invoice_id" value="{{ isset($invoice) ? $invoice->id : '' }}">
            <div class="card-body border-bottom"  style="border-bottom: 1px rgba(178,175,175,0.97); border-bottom-style: dashed!important;">
                <div class="d-flex justify-content-between m-2">
                    <div class="w-40">
                        <div class="right-content">
                            <h4 class="text-dark font-weight-bolder">{{ \Illuminate\Support\Facades\Session::get('business_branch')->branch_name }}</h4>
                            <p>
                                <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: {{ \Illuminate\Support\Facades\Session::get('business_branch')->branch_phone }}</span><br>
                                <span class="text-dark text-xs font-weight-bolder opacity-6">Email: {{ \Illuminate\Support\Facades\Session::get('business_branch')->branch_email }}</span>
                                <input type="hidden" id="business_email" name="business_email" value="{{ \Illuminate\Support\Facades\Session::get('business_branch')->branch_email }}">
                            </p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder"><span id="uid_section"></span>  </h4>
                        <p>
                            <span class="text-dark text-xs font-weight-bolder opacity-6">Scheduled: {{ date("F jS, Y", strtotime(\Illuminate\Support\Facades\Session::get('business_branch')->created_at))}} - {{ date("F jS, Y", strtotime(\Illuminate\Support\Facades\Session::get('business_branch')->updated_at)) }}</span><br>
                        </p>
                    </div>
                </div>
                <span class="text-dark text-sm font-weight-bolder text-dark font-weight-bolder text-uppercase">Recipient:</span>
                <div class="d-flex justify-content-between m-2">
                    <div class="right-content w-30">
                        <div id="customer_details" class="{{ isset($invoice) ? '' : 'd-none' }}">
                            @php
                            if (isset($invoice)){
                                  $ticket = $invoice->ticket->first();
                                  $customer = isset($ticket) ? $ticket->customer->first() : $invoice->customer;
                                  $fault_item =  isset($ticket) ? $ticket->fault_item->first() : $invoice->fault_item;
                                  $showQuote = isset($ticket) ? !!$ticket->quote->first() : isset($invoice->quote);
                                  $quote_item = isset($ticket) ? $ticket->quote->first() : $invoice->quote;
                            }else{
                                  $customer = null;
                                  $quote_item = null;
                            }
                            @endphp
                            <div class="d-flex align-items-center">
                                <h4 class="text-dark font-weight-bolder text-dark font-weight-bolder" id="c-full-name">{{ isset($customer) ? $customer->full_name : '' }}</h4>
                                <i class="ms-2 fa fa-pencil text-xs" style="cursor: pointer" id="editCustomerAction"></i>
                            </div>
                            <p>
                                <span class="text-dark text-xs font-weight-bolder opacity-6">Phone: <span id="c-phone">{{ isset($customer) ? $customer->phone : '' }}</span></span><br>
                                <span class="text-dark text-xs font-weight-bolder opacity-6">Email: <span id="c-email">{{ isset($customer) ? $customer->email : '' }}</span></span>
                                <input type="hidden" name="customer_email" id="customer_email" value="{{ isset($customer) ? $customer->email : '' }}">
                            </p>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="#" class="c-add-request-btn {{ isset($invoice) ? 'd-none' : '' }}" data-bs-toggle="modal"
                               id="launchModalBtn" data-bs-target="#searchCustomerModal"><i class="fa fa-plus text-xs"></i> <u class="text-xs font-weight-bolder">Add
                                    Recipient</u></a>
                            <span class="text-end text-danger ms-2 d-none" id="customer-error"><small><b>* Select Recipient </b></small></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <x-inventory :showQuote="!!$quote_item" :quote="$quote_item" :styling="true"></x-inventory>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-end">
                    <button id="submit-btn" type="button" class="ms-2 btn btn-primary"><i class="fas fa-download"></i> Convert</button>
                </div>
            </div>
        </form>
    </div>
    {{-- Add Customer Modal --}}
    <x-add-customer></x-add-customer>
    <x-search-customer></x-search-customer>
    <x-search-inventory></x-search-inventory>
    <x-add-service-inventory></x-add-service-inventory>
    <script>
        function showDetails(id, name, businessName, email, phone, location) {
            $('#c-id').val(id);
            $('#c-full-name').text(name);
            $('#c-business-name').text(businessName);
            $('#c-phone').text(phone);
            $('#c-email').text(email);
            $('#customer_email').val(email);
            $('#c-location').text(location);

            $("#closeSearchCustomerModal").click();
            $('#customer_details').removeClass('d-none');
            $('.c-add-request-btn').hide();
            $('#customer-error').addClass('d-none');
            // getUID(id);
        // }
        $('#editCustomerAction').on('click', function () {
            $('#searchCustomerModal').modal('show');
        });

        $("#submit-btn").on("click", function () {
            if ($("#invoice-form").valid()) {
                if(!quoteData()){
                    showError();
                    $('#work-item-error').removeClass('d-none');
                    return;
                }
                var form = document.forms.namedItem("invoice-form");
                var formData = new FormData(form);

                formData.append('business_email', $('#business_email').val());
                formData.append('customer_email', $('#customer_email').val());
                formData.append('quote', JSON.stringify(quoteData()));

                $.ajax({
                    type: 'POST',
                    url: '{{ route('invoice.pdf')}}',
                    contentType: false,
                    processData: false,
                    data: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function (xhr) {
                        showSuccess();
                        $("#submit-btn").html("Update");
                          invoice_id = xhr.data.id;
                        window.location = '{{ route('invoice.pdf') }}'+'/'+invoice_id
                    },

                    error: function (xhr, status, error) {
                        showError();
                        // $("#loadProgressSpinner").modal('hide');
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
        });
    </script>
@endsection
