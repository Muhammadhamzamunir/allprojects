<div class="modal fade" id="addService" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="revert" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#searchServiceModal" aria-label="Close">
                                <i class="fas fa-arrow-circle-left text-primary"></i>
                            </button>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @php
                            $discounts = \App\Http\Services\Database\DiscountService::query()->getInventoryDiscount(['inventory'], true);
                               $tax_classes = \App\Http\Services\Database\TaxService::query()->getTaxClasses();
                        @endphp
                        {{-- Service Section --}}
                        <div id="service-section">
                            <div class="m-2">
                                <h6 class="font-weight-bolder opacity-7">Add Service</h6>
                                <form name="service-inventory" id="service-inventory-form" onsubmit="event.preventDefault();">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="col-form-label-sm">Service Description</label>
                                            <input type="text" class="form-control form-control-sm" name="description" placeholder="Service Description" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="col-form-label-sm">Charges</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" name="charges" placeholder="$" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="text-end">
                                            <button type="button" id="service-inventory-form-cancel-btn" class="btn bg-gradient-faded-dark text-white mb-2">Cancel</button>
                                            <button type="button" id="service-inventory-form-submit-btn" class="btn bg-gradient-dark mb-2">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $("#service-inventory-form-cancel-btn").on("click", function() {
        $("#addService .close").click();
    });

    $("#service-inventory-form-submit-btn").on("click", function() {
        if($("#service-inventory-form").valid()){
            var form = document.forms.namedItem("service-inventory");
            var formData = new FormData(form);
            $("#addService .close").click();
            let data = Object.fromEntries(formData);
            appendService(data);
            calculateTotal();
            form.reset();
            resolveInventoryDependent()
        }
    });

    function appendService(data){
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

   </div>
  <a class="me-2"  data-bs-toggle="tooltip" data-bs-placement="top" title="Minimize" data-toggle="collapse" data-target="#row-${rowNumber()}">
                                        <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div id="notes-area">
                                    <textarea class="form-control form-control-sm mb-2 w-100 note-text-input" rows="2" name="note" placeholder="Write Note Here"></textarea>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button type="button" class="btn btn-sm bg-gradient-faded-primary text-white add-note-btn" style="height: fit-content">Add Note</button>
                                    </div>
                                </div>
                        </td>
                    </tr>
                    `);
    }
    function resolveInventoryDependent(){
        $('#payment_type_select option[value="charge"]:disabled').prop('disabled', false);
        $('.inventory-dependent').removeClass('text-dark disabled').addClass('text-white');
    }
    function toHoursAndMinutes(totalMinutes) {
        const hours = Math.floor(totalMinutes / 60);
        const minutes = totalMinutes % 60;

        return `${hours}h${minutes > 0 ? ` ${minutes}m` : ''}`;
    }
</script>

