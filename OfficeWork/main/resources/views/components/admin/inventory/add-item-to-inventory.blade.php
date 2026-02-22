<div class="modal fade" id="addItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="card z-index-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="revert" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#searchInventoryModal" aria-label="Close">
                                <i class="fas fa-arrow-circle-left text-primary"></i>
                            </button>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="m-4">
                            <form name="product-catalog" class="text-left" id="product-catalog-form" onsubmit="event.preventDefault();" method="post" role="form" enctype="multipart/form-data">
                                <div class="row mb-1">
                                    <div class="col-12">
                                        <label class="col-form-label-sm">Name</label>
                                        <input type="text" class="form-control form-control-sm" name="name" required
                                               placeholder="e.g i14 PRO">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <label class="col-form-label-sm">Unit Cost</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="item_cost" placeholder="Cost" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="col-form-label-sm">Retail Price</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="sale_price" placeholder="Sale Price" required>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="text-end">
                                        <button type="button" id="product-inventory-form-cancel-btn" class="btn btn-sm bg-gradient-faded-dark text-white mb-2">Cancel</button>
                                        <button type="button" id="product-inventory-form-submit-btn" class="btn btn-sm bg-gradient-dark mb-2">Submit</button>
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
<script>
    $("#product-inventory-form-cancel-btn").on("click", function() {
        $("#addItem .close").click();
    });

    $("#product-inventory-form-submit-btn").on("click", function() {
        var form = document.forms.namedItem("product-catalog");
        var formData = new FormData(form);
        let data = Object.fromEntries(formData);

        data.status = 'misc';
        data.price = data.sale_price;
        data.subtotal = data.sale_price;
        data.taxable = false;
        appendData(data);
        calculateTotal();
        $("#addItem .close").click();
        form.reset();
        resolveInventoryDependent();
    });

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

