<div class="modal fade" id="addItemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <h5 class="text-dark font-weight-bolder">Add Details</h5>
                    <button type="button" id="closeAddItemModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <br>
                @if(isset($fault_item))
                    <input type="hidden" name="fault_item_id" value="{{ $fault_item->id }}">
                @endif
                @php
                    $ticket = $fault_item?->ticket->first();
                @endphp
                <div class="row">
                    <div class="col-12">
                        <label for="item_description" class="col-form-label-sm">Order Type</label>
                        <input list="order_types" type="text" name="order_type" id="order_type_input" class="form-control form-control-sm" value="{{ isset($ticket) ? $ticket->order_type : '' }}" placeholder="Type" autocomplete="off" required>
                        <datalist id="order_types">
                            <option value="Repair">
                            <option value="Parts Replacement">
                            <option value="Diagnosis">
                            <option value="Diagnosis & Repair">
                            <option value="Install or Replace">
                            <option value="Inspection">
                            <option value="New Build">
                            <option value="Remote Support">
                            <option value="Onsite Support">
                            <option value="Other">
                        </datalist>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <label for="item_description" class="col-form-label-sm">Description <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm c-input" id="item_description" name="item_description" value="{{ isset($fault_item) ? $fault_item->description : "" }}" placeholder="Description" required>
                        <label class="error d-none" id="item_description_error">Description is Required.</label>
                    </div>
                </div>
                @php
                    $attributes = json_decode($fault_item?->attributes);
                @endphp
                <div class="row">
                    <div class="col-12 text-end">
                        <label class="col-form-label-sm"><u class="opacity-7"> <a onclick="toggleOtherSection(this)">{{ isset($attributes) && property_exists($attributes, "Color") ? '-' : '+' }} Color</a></u></label>
                        <label class="col-form-label-sm"><u class="opacity-7"> <a onclick="toggleOtherSection(this)">{{ isset($attributes) && property_exists($attributes, "Size") ? '-' : '+' }} Size</a></u></label>
                        <label class="col-form-label-sm"><u class="opacity-7"> <a onclick="toggleOtherSection(this)">{{ isset($attributes) && property_exists($attributes, "Serial") ? '-' : '+' }} Serial</a></u></label>
                        <label class="col-form-label-sm"><u class="opacity-7"> <a onclick="toggleOtherSection(this)">{{ isset($attributes) && property_exists($attributes, "IMEI") ? '-' : '+' }} IMEI</a></u></label>
                        <label class="col-form-label-sm"><u class="opacity-7"> <a id="other-action">+ Other Attributes</a></u></label>
                    </div>
                </div>
                <div class="row" id="other-attributes-section">
                    @if(isset($attributes))
                        @foreach($attributes as $key => $attribute)
                            <div class="col-12">
                                <label class="col-form-label-sm">{{ $key }}</label>
                                <input type="text" class="form-control form-control-sm c-input other_attribute" value="{{ $attribute }}">
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-none" id="other-actions-section">
                            <label class="col-form-label-sm">Other Attributes</label>
                            <div class="d-flex">
                                <input type="text" class="form-control form-control-sm c-input w-50 me-2" id="other-metric-input">
                                <button type="button" id="other-metric-btn" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add</span></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <label for="detailed_problem" class="col-form-label-sm">Note(s)</label><br>
                        <textarea id="detailed_problem" name="detailed_problem" class="w-100 text-xs" rows="4" maxlength="200">{{ isset($fault_item) ? $fault_item->detailed_problem : "" }}</textarea>
                        <div id="the-count" style=" float: right; padding: 0.1rem 0 0 0; font-size: 0.875rem;">
                            <span id="current">0</span>
                            <span id="maximum">/ 200</span>
                        </div>
                        <label class="error d-none" id="detailed_problem_error">The problem shouldn't exceed 200 Characters.</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="button" class="btn btn-sm btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" onclick="addItem()" class="btn btn-sm btn-success">Add Item</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('textarea').keyup(function() {

        var characterCount = $(this).val().length,
            current = $('#current'),
            maximum = $('#maximum'),
            theCount = $('#the-count');

        current.text(characterCount);
        /*This isn't entirely necessary, just playin around*/
        if (characterCount < 70) {
            current.css('color', '#666');
        }
        if (characterCount > 70 && characterCount < 90) {
            current.css('color', '#6d5555');
        }
        if (characterCount > 90 && characterCount < 100) {
            current.css('color', '#793535');
        }
        if (characterCount > 100 && characterCount < 120) {
            current.css('color', '#841c1c');
        }
        if (characterCount > 120 && characterCount < 139) {
            current.css('color', '#8f0001');
        }

        if (characterCount >= 140) {
            maximum.css('color', '#8f0001');
            current.css('color', '#8f0001');
            theCount.css('font-weight','bold');
        } else {
            maximum.css('color','#666');
            theCount.css('font-weight','normal');
        }
    });
    $('#other-action').click(function (){
        let element = $('#other-actions-section');
        if (element.hasClass('d-none')){
            $('#other-actions-section').removeClass('d-none')
            $(this).text('- Other Attributes')
        }else{
            $('#other-actions-section').addClass('d-none')
            $(this).text('+ Other Attributes')
        }
    });

    function toggleOtherSection(element){
        let text = $(element).text();
        let elementText = text.replace('+ ', '').replace('- ', '')
        var elementLabel = $('#other-attributes-section label').filter(function() {
            return $(this).text().trim() === elementText;
        });
        if (elementLabel.length > 0) {
            elementLabel.closest('.col-12').remove();
            $(element).text(text.replace('-','+'));
        }else{
            $('#other-attributes-section').append(`
                <div class="col-12">
                    <label class="col-form-label-sm">${elementText}</label>
                    <input type="text" class="form-control form-control-sm c-input other_attribute" placeholder="${elementText}">
                </div>
            `);
            $(element).text(text.replace('+','-'));
        }

    }

    $('#other-metric-btn').click(function (){
        let other_metric = $('#other-metric-input').val().trim();
        if (other_metric === "") return;
        $('#other-attributes-section').append(`
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="item_serial" class="col-form-label-sm">${ucfirst(other_metric)}</label>
                        <i class="fas fa-minus-circle text-xs text-secondary cursor-pointer" onclick="removeMetric(this)" aria-hidden="true"></i>
                    </div>
                    <input type="text" class="form-control form-control-sm c-input other_attribute">
                </div>
            `);
        $('#other-metric-input').val("");
    });

    function removeMetric(element){
        $(element).closest('.col-12').remove();
    }

    function addItem() {
        let item_description = $('#item_description').val();
        let order_type = $('input[name="order_type"]').val();
        let issues = $('#detailed_problem').val();
        $('#item_description').val().length  === 0 ? $('#item_description_error').removeClass('d-none') : $('#item_description_error').addClass('d-none');
        $('#detailed_problem').val().length  > 200 ? $('#detailed_problem_error').removeClass('d-none') : $('#detailed_problem_error').addClass('d-none');
        if($('#item_description').val().length  === 0  || $('#detailed_problem').val().length  > 200) return;

        $('#addItemModal').modal('toggle');
        @if(request()->routeIs('schedule'))
            calendarModal
            $('#calendarModal').modal('toggle');
        @endif
        $('#item_details').removeClass('d-none');
        $('.addItemModal').addClass('d-none');
        $('#item-text').empty().text(item_description);
        $('#order_type').removeClass('d-none').empty().text(order_type);
        $('#item-problem').empty().text(issues);
        $('#attributes_section').empty();
        $('.other_attribute').each(function() {
            var label = $(this).closest('.col-12').find('label').text().trim(); // Find associated label and get its text
            $('#attributes_section').append(`
                <span class="badge badge-outline border-secondary text-secondary text-xxs font-weight-bold me-1 mb-1"> ${label} - ${$(this).val()}</span>
            `);
        });
        $('#editFaultItemAction').removeClass('d-none');
    }
</script>

