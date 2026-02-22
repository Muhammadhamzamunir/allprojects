<div class="modal fade" id="searchCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-end">
                    <button type="button" id="closeSearchCustomerModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="d-flex justify-content-between align-items-center px-2 mt-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <i class="fas fa-users me-2" style="font-size: 24px" aria-hidden="true"></i>
                        <h5 class="text-dark font-weight-bolder m-0">Search Customer</h5>
                    </div>
                    <button type="button" class="btn btn-sm bg-primary text-white text-end mb-1 rounded-1" id="addCustomerActionBtn">
                        <span class="text-xxs ms-1">Add Customer</span>
                    </button>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        @php
                            $customers = \App\Http\Services\Database\CustomerService::build()->getAllCustomers();
                        @endphp
                        <div class="table-responsive p-0">
                            <table class="table align-items-center justify-content-center mb-0" id="search-customer-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Contact Type</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Company Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center ps-2">Email ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center ps-2">Phone No.</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($customers as $customer)
                                    <tr style="cursor: pointer" onclick="showDetails('{{ $customer }}')">
                                        <td>
                                            @if($customer->type == 'individual')
                                                <p class="text-sm text-info font-weight-bold mb-0 ms-3">{{ ucfirst($customer->type) }}</p>
                                            @else
                                                <p class="text-sm text-danger font-weight-bold mb-0 ms-3">{{ ucfirst($customer->type) }}</p>
                                            @endif
                                        </td>
                                        <td>
                                            <p class="text-sm font-weight-bold mb-0">{{ $customer->full_name }}
                                                @if($customer->lead)
                                                    <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold">Lead</span>
                                                @endif
                                            </p>
                                        </td>
                                        <td>
                                            <span class="text-xs font-weight-bold">{{ $customer->business_name }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-xs font-weight-bold">{{ $customer->email }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold">{{ $customer->phone }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let table = $('#search-customer-table').DataTable({
        "order": []
    });
    $('#addCustomerActionBtn').on('click', function (){
        $('#closeSearchCustomerModal').click();
        $('#addCustomerModal').modal('show');
    });

    function showDetails(data) {
        let customer = JSON.parse(data);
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

        // getUID(customer.id);
        getCustomerHistory(customer.id);
    }

    function getUID(customer_id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('model.uid', 'Ticket') }}',
            data: {
                'customer_id': customer_id,
            },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (xhr) {
                $("#uid_section").html(xhr);
            },
        });
    }

    function getCustomerHistory(id){
        $.ajax({
            type: 'GET',
            url: '/admin/tickets-by-customer/'+id,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (xhr) {
                $('#customerHistory').removeClass('d-none');
                $('#customer-history-table-section').empty();
                Object.entries(xhr.data).forEach(function([key, ticket]) {
                    let fault_item = ticket.fault_item;
                    let url = '{{ route('checkin.index') }}/'+ticket.checkin.id+'/edit?';
                    $('#customer-history-table-section').append(`
                        <tr>
                            <td>
                                <span class="text-xs font-weight-bold">${ ticket.uid }</span>
                            </td>
                            <td class="text-start">
                                <div class="d-grid">
                                    <div>
                                        <span class="text-xs font-weight-bold text-dark">${ fault_item.description }</span>
                                        <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold">${ ticket.order_type }</span>
                                    </div>
                                    <span class="text-xs">${ fault_item.detailed_problem }</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold">${ ticket.status }</span>
                            </td>
                            <td class="align-middle text-center text-sm">
                                <span class="badge badge-sm>${ ticket.created_at }</span>
                            </td>
                            <td class="align-middle">
                                <span class="text-xs font-weight-bolder text-dark">
                                    ${ ticket.created_at }
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="text-xs font-weight-bolder">
                                    ${ ticket.days_in }
                                </span>
                            </td>
                            <td class="align-middle">
                                <small class="text-xxs font-weight-bold">Total: ${ formatCurrency(ticket.total) }</small>
                            </td>
                        </tr>
`);
                });
            },
        });
    }

</script>
