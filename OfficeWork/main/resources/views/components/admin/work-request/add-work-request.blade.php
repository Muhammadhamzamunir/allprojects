@inject('customerService', 'App\Http\Services\Database\CustomerService')
<div class="modal fade" id="addWorkRequestModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark font-weight-bolder">Work Request</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        @if($errors->any())
                            {!! implode('', $errors->all('<div class="text-danger">:message</div>')) !!}
                        @endif
                        <form id="individual_form" action="{{ route('requests.store')  }}"  class="" method="post" role="form text-left">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Select or Add Customer</label>
                                            <div class="input-group">
                                                 <span class="input-group-text text-body py-0">
                                                    <a data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#addCustomerModal"><i class="fas fa-plus" data-bs-toggle="tooltip" data-bs-placement="top" title="Add New Customer" aria-hidden="true"></i></a>
                                                </span>
                                                <input type="text" list="customers" class="form-control form-control-sm" placeholder="Customer Name" name="first_name" value="{{isset($customer) ? $customer->first_name : ''}}" required>
                                                <datalist id="customers">
                                                    @php
                                                        $customers = \App\Http\Services\Database\CustomerService::build()->getAllCustomers();
                                                    @endphp
                                                    @foreach($customers as $customer)
                                                        <option value="{{ $customer->full_name.' | '.$customer->business_name }}">
                                                    @endforeach
                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                                <p class="text-dark font-weight-bolder">Customer Details</p>
                                                <p class="text-dark col-form-label-sm">Customer Details</p>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                                                <p class="text-dark font-weight-bolder">Contact Details</p>
                                                <p class="text-dark col-form-label-sm">Customer Details</p>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">Item Details</p>
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Item Category</label>
                                            <div>
                                                <input type="text" list="categories" class="form-control form-control-sm" placeholder="Categories" name="first_name" required>
                                                <datalist id="categories">
                                                    <option value="Mobile Phone">
                                                    <option value="Laptop">
                                                    <option value="Printer">
                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-xl-5 col-lg-5 col-md-5 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Item Description</label>
                                            <input type="text" class="form-control form-control-sm" placeholder="Description" name="description" required>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3 mb-3">
                                            <label for="firstNameInput" class="col-form-label-sm">Item Serial</label>
                                            <input type="text" class="form-control form-control-sm" placeholder="Description" name="description" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="individualFormBtn">
                                        <label for="firstNameInput" class="col-form-label-sm">Item Warranty</label>
                                    </div>
                                    <label class="col-form-label-sm">Detailed Problem</label>
                                    <div class="mb-3">
                                        <textarea name="detailed_problem" id="" cols="50" rows="10"></textarea>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="receive_emails">
                                        <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="flexSwitchCheckDefault">Receive Emails Notifications</label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="firstNameInput" class="col-form-label-sm">Phone</label>
                                        <input type="tel" class="form-control" placeholder="Phone" name="phone" required>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="receive_texts">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Add Customer Modal --}}
<x-edit-customer></x-edit-customer>
