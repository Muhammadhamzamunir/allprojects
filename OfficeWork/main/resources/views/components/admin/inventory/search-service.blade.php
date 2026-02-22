<div class="modal fade" id="searchServiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a type="button" class="btn btn-sm bg-gradient-primary" data-bs-toggle="modal" data-bs-target="#addService"><i class="fa fa-plus text-xs"></i> Add Misc Service</a>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                @php
                                    $services = \App\Http\Services\Database\RepairService::build()->getServices();
                                    $discounts = \App\Http\Services\Database\DiscountService::query()->getInventoryDiscount(['inventory'], true);
                                    $tax_classes = \App\Http\Services\Database\TaxService::query()->getTaxClasses();
                                @endphp
                                @if(count($services) != 0)
                                    <div class="table-responsive p-0">
                                        <table id="all-service-table" class="table align-items-center justify-content-center mb-0">
                                            <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Charges</th>
                                            </tr>
                                            </thead>
                                            <tbody id="search-service-table">
                                            @foreach($services as $service)

                                                <tr style="cursor: pointer" class="service-table-row">
                                                    <td>
                                                        <p class="text-sm font-weight-bold mb-0">{{ $service->name }}</p>
                                                    </td>
                                                    <td>
                                                        <span class="text-xs font-weight-bold">${{ number_format($service->charges, 2) }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-dark font-weight-bolder mt-3 mb-3">No Service Available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let table3 = $('#all-service-table').DataTable({
        "order": [],
    });
    $("#search-service-table").on('click', '.service-table-row', function () {
        let currentRow = $(this).closest("tr");
        let price =  removeCurrencySymbol(currentRow.find("td:eq(1)").text());
        var row_data = {
            description: currentRow.find("td:eq(0)").text().trim(),
            charges: price,
        };
        applyService(row_data);
        resolveInventoryDependent();
        calculateTotal();
        $("#searchServiceModal .close").click();
    });

    function applyService(data){
        $("#inventory-table-body tr").each(function(){
            if($(this).hasClass('odd')){
                $(this).remove();
            }
        });
        $('#table-empty-notice-input').addClass('d-none');
        $('#total-section').removeClass('d-none');
        $("#inventory-table-body").append(`
                     <tr class="data-row">
                        <input type="hidden" value="" name="item_id">
                        <input type="hidden" value="$" name="discount_type">
                        <input type="hidden" value="0" name="discount_amount">
                        <input type="hidden" value="$" name="tax_type">
                        <input type="hidden" value="0" name="tax_amount">
                        <input type="hidden" value="" name="item_cost">
                        <input type="hidden" class="price" value="${data.charges}" name="price">
                        <td class="text-secondary text-xs text-center font-weight-bolder">
                           ${rowNumber()}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder w-40">
                            <span class="font-weight-bold item_name text-dark text-break cursor-pointer" data-toggle="collapse" data-target="#row-${rowNumber()}"  data-bs-toggle="tooltip" data-bs-placement="top" title="Apply Discount / Tax">${data.description}</span>
                            <span class="font-weight-bold text-xs special-order-text"></span>
                            <div><span class="font-weight-bold text-xxs discount-text"></span></div>
                            <div><span class="font-weight-bold text-xxs tax-text"</span></div>
                            <div><span class="font-weight-bold text-xs note-text"></span></div>

                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            Service
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            <input type="number" name="qty-input" min="1" class="form-control form-control-sm qty-input" value="1" style="min-width: 10px; max-width: 80px">
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                           ${formatCurrency(data.charges)}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            <span>
                                ${formatCurrency(data.charges)}
                            </span>
                        </td>
                        <td>
                            <button type="btn" data-toggle="collapse" data-target="#row-${rowNumber()}" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"  class="btn btn-link text-gradient-dark px-1 mb-0">
                                <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                            </button>
                            <button type="btn" data-toggle="tooltip" data-placement="top" title="Remove"  class="btn btn-link text-danger text-gradient px-1 mb-0 row-remove-btn">
                                <i class="far fa-trash-alt me-2"></i>
                            </button>
                       </td>
                    </tr>
                    <tr class="notes-row collapse" id="row-${rowNumber()}">
                        <td colspan=13>
                            <div class="d-flex justify-content-between mb-2">
                                 <div class="d-flex justify-content-between w-95">
                                <div class="d-flex justify-content-start">
                                    <div class="d-flex flex-column">
                                        <label class="col-form-label-sm">Discount </label>
                                            @php
                                            @endphp
                                        <select class="form-control form-control-sm border-right-corner" name="discount_name" id="inventory_discount">
                                            <option value="" selected>None</option>
                                            @foreach($discounts as $discount)
                                                <option value="{{ $discount }}" ${ data.discount_name === '{{$discount->name}}' ? 'selected' : '' }>{{ $discount->name }} - {{ $discount->type == '$' ? $discount->type.''.$discount->amount :  $discount->amount.''.$discount->type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="d-flex flex-column ms-2">
                                        <div class="d-flex justify-content-between">
                                            <label class="col-form-label-sm">Tax Class</label>
                                            <div class="form-check ms-1">
                                                <input class="form-check-input rounded-1 m-0" name="taxable" type="checkbox" id="taxable">
                                                <label class="col-form-label-sm">Taxable</label>
                                            </div>
                                        </div>
                                        <select class="form-control form-control-sm border-right-corner" name="tax_class" id="inventory_tax" disabled>
                                            <option value="" selected>Default</option>
                                              @foreach($tax_classes as $tax_class)
                                                    <option value="{{ $tax_class }}"> {{ $tax_class->name }}</option>
                                              @endforeach
                                        </select>
                                    </div>
                                   </div>
                                     <div class="d-flex justify-content-end align-items-end">
                                           <div class="form-check">
                                               <input class="form-check-input rounded-1 special_order_input" type="checkbox">
                                               <label class="col-form-label-sm">Special Order</label>
                                           </div>
                                       </div>
                                   </div>
                                  <a class="me-2"  data-bs-toggle="tooltip" data-bs-placement="top" title="Minimize" data-toggle="collapse" data-target="#row-${rowNumber()}">
                                        <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                  </a>
                                </div>
                                <div class="d-flex" id="notes-area">
                                 <textarea class="form-control form-control-sm mb-3 w-100 me-lg-3 note-text-input" rows="2" name="note" placeholder="Write Note Here"></textarea>
                                <button type="button" class="btn btn-sm bg-gradient-primary add-note-btn" style="height: fit-content">Add Note</button>
                            </div>
                        </td>
                    </tr>
                    `);
    }
    function resolveInventoryDependent(){
        $('#payment_type_select option[value="charge"]:disabled').prop('disabled', false);
        $('.inventory-dependent').removeClass('text-dark disabled').addClass('text-white');
    }

    $("#inventory_search").on("keyup", function () {
        var term = $(this).val().toLowerCase();

        if (/[^a-zA-Z0-9\-\/]/.test(term)) {
            alert('Input is not alphanumeric');
            return false;
        }

        $("table tbody tr").each(function () {
            $row = $(this);
            var contact_type = $row.find("td:nth-child(1)").text().toLowerCase();
            var name = $row.find("td:nth-child(2)").text().toLowerCase();
            var company_name = $row.find("td:nth-child(3)").text().toLowerCase();
            var email = $row.find("td:nth-child(4)").text().toLowerCase();
            var phone = $row.find("td:nth-child(5)").text().toLowerCase();

            if ((name.search(term) < 0) && (company_name.search(term) < 0) && (phone.search(term) < 0) && (email.search(term) < 0) && (contact_type.search(term) < 0)) {
                $row.hide();
            } else {
                $row.show();
            }
        });
    });
</script>
