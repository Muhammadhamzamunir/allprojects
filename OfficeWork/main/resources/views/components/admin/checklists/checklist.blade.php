<style>
    .checklist-row{
        border-left: 6px solid;
        border-radius: 5px;
        border-top-left-radius: 0px !important;
    }

    .checklist-service-row{
        border-left: 6px solid;
        border-radius: 5px;
        border-top-left-radius: 0px !important;
    }
</style>
@php
    $problems = \App\Http\Services\Database\ItemProblemService::query()->get();
@endphp
<div class="row">
    <div class="col-3">
        <div class="mb-2">
            <label for="firstNameInput" class="col-form-label-sm">Checklist Type</label>
            @php
                $item_types = \App\Http\Services\Database\StoreChecklistService::build()->getStoreDevices();
            @endphp
            <select class="form-control form-control-sm line-height-xs" id="device_type" name="checklist_type" {{ in_array(request()->route()->getName(), ['work-order.edit']) ? 'disabled' : '' }}>
                <option selected>None</option>
                @foreach($item_types as $type)
                    <option value="{{ $type->device_type }}" {{ $checklist_type == $type->device_type ? 'selected' : '' }}>{{ $type->device_type }}</option>
                @endforeach
            </select>
            <span class="text-end text-danger ms-2 text-xxs font-weight-bold d-none" id="device_type_error">* Select Device</span>
        </div>
    </div>
    <div class="col-6 pe-1">
        <label for="firstNameInput" class="col-form-label-sm">New Item</label>
        <div class="d-flex justify-content-start align-items-center" id="checklist-input-section">
            <input type="text" class="form-control form-control-sm line-height-xs me-1" name="checklist-input" id="checklist-input">
            <button type="button" onclick="addChecklist()" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-1 me-2"><i class="fa fa-plus text-xxs me-1"></i><span>Add</span></button>
        </div>
    </div>
</div>
<div id="checklist-section">
    @if(isset($checklist) && $checklist != [])
        @foreach($checklist as $key => $check)
            <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-{{ isset($check->status) && $check->status ? $check->status : 'secondary'}}" id="checklist-row-{{ $key }}">
                <div class="d-flex justify-content-between align-items-center w-50 me-2">
                    <div class="form-check d-flex align-items-center">
                        <input id="checklist_check-{{ $key }}" onchange="revertChecklist('{{ $key }}')" class="form-check-input me-4 rounded-0" type="checkbox" {{( isset($check->status) && $check->status !="" && $check->status !="warning") || (!empty($check->user)) ? 'checked' : '' }}>
                        <span class="text-dark text-xs" id="checklist-row-{{ $key }}-text">{{ $check->name }}</span>
                    </div>
                    <div class="d-flex align-items-center" id="checklist-actions-{{ $key }}">
                        <input type="hidden" id="checklist-status-{{ $key }}" value="{{ isset($check->status) && $check->status ? $check->status : ''}}">
                        <div class="avatar-group me-2 d-flex" id="checklist-users-{{ $key }}">
                            @if(isset($check->user))
                                @foreach($check->user as $user)
                                    <small href="javascript:;" class="avatar avatar-xs rounded-circle cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $user }}">
                                        <i class="far fa-user-circle d-flex align-items-center text-secondary" aria-hidden="true"></i>
                                    </small>
                                @endforeach
                            @endif
                        </div>
                        <a class="ms-2" onclick="toggleChecklistAction('{{ $key }}', 'success')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Pass">
                            <i id="checklist-action-success-{{ $key }}" class="far fa-check-circle text-xs text-{{ isset($check->status) && $check->status == 'success' ? 'success' : 'secondary'}}"></i>
                        </a>
                        <a class="ms-2" onclick="toggleChecklistAction('{{ $key }}', 'danger')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Fail">
                            <i id="checklist-action-danger-{{ $key }}" class="fas fa-times bn btn-sm btn-round text-xs text-{{ isset($check->status) && $check->status == 'danger' ? 'danger' : 'secondary'}}"></i>
                        </a>
                        <a class="ms-2" onclick="toggleChecklistAction('{{ $key }}', 'info')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Unknown">
                            <i id="checklist-action-info-{{ $key }}" class="fas fa-question-circle bn btn-sm btn-round text-xs text-{{ isset($check->status) && $check->status == 'info' ? 'info' : 'secondary'}}"></i>
                        </a>
                        <a class="ms-2" onclick="toggleChecklistAction('{{ $key }}', 'warning')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                            <i id="checklist-action-warning-{{ $key }}" class="fas fa-minus-circle text-xs text-{{ isset($check->status) && $check->status == 'warning' ? 'warning' : 'secondary'}}"></i>
                        </a>
                    </div>
                </div>
                <div class="w-50 d-flex align-items-center">
                    <input type="text" class="form-control form-control-sm me-2 line-height-xs" value="{{ $check->issue }}" placeholder="Remarks" onblur="appendServiceType()" name="checklist-input" id="checklist-input-{{ $key }}">
                    <input list="services" type="text" class="form-control form-control-sm me-2 line-height-xs" {{ in_array($check->status, ["danger", "info"]) ? '' : 'disabled' }} value="{{ $check->service }}" placeholder="Service" onblur="appendServiceType()" id="checklist-service-{{ $key }}">
                    <datalist id="services">
                        @foreach($problems as $problem)
                            <option value="{{ $problem->name }}">
                        @endforeach
                    </datalist>
                </div>
            </div>
        @endforeach
    @endif
</div>
@php
    $checklist = collect($checklist)->filter(function ($val, $key){
            return in_array($val->status, ["danger", "info"]);
        })
@endphp
<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="collapse"]').on('click', function() {
            var $icon = $('.pre-checklist-collapse-action');
            if ($icon.hasClass('fa-chevron-circle-down')) {
                $icon.removeClass('fa-chevron-circle-down').addClass('fa-chevron-circle-up');
            } else {
                $icon.removeClass('fa-chevron-circle-up').addClass('fa-chevron-circle-down');
            }
        });
    });

    $('#device_type').on('change', function (){
        $('#checklist-section').removeClass('d-none');
        $('#device_type_error').addClass('d-none');
        getChecklist();
    });

    function getChecklist(){
        $.ajax({
            type: 'GET',
            url: '{{ route('store-checklist.search') }}'+'?device='+$('#device_type').val(),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (res) {
                if(res.length != 0){
                    $('#checklist-section').empty();
                    Object.entries(res['pre_condition']).map( ([key, value]) => {
                        $('#checklist-section').append(`
                            <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-secondary" id="checklist-row-${ key }">
                                <div class="d-flex justify-content-between align-items-center w-50 me-2">
                                        <div class="form-check me-5 d-flex align-items-center">
                                            <input id="checklist_check-${ key }" onchange="revertChecklist('${ key }')" class="form-check-input me-4 rounded-0" type="checkbox">
                                            <span class="text-dark text-xs" id="checklist-row-${ key }-text">${ value.name }</span>
                                        </div>
                                        <div class="d-flex align-items-center" id="checklist-actions-${ key }">
                                            <input type="hidden" id="checklist-status-${ key }">
                                            <div class="avatar-group me-2" id="checklist-users-${ key }"></div>
                                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'success')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Pass">
                                                <i id="checklist-action-success-${ key }" class="far fa-check-circle text-xs text-secondary"></i>
                                            </a>
                                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'danger')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fail">
                                                <i id="checklist-action-danger-${ key }" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                                            </a>
                                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'info')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Unknown">
                                                <i id="checklist-action-info-${ key }" class="fas fa-question-circle bn btn-sm btn-round text-xs text-secondary"></i>
                                            </a>
                                             <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'warning')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                                                <i id="checklist-action-warning-${ key }" class="fas fa-minus-circle text-xs text-secondary"></i>
                                             </a>
                                        </div>
                                </div>
                                <div class="w-50 d-flex align-items-center">
                                    <input type="text" class="form-control form-control-sm me-2" style="line-height: 1.0rem !important;" placeholder="Remarks" id="checklist-input-${ key }"  onblur="appendServiceType()">
                                    <input list="services" type="text" class="form-control form-control-sm me-2 line-height-xs" placeholder="Service" onblur="appendServiceType()" id="checklist-service-${ key }">
                                    <datalist id="services">
                                        @foreach($problems as $problem)
                                            <option value="{{ $problem->name }}">
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
`);
                    });
                    if(!$('#checklist-input-section').length){
                        $('#checklist-section').after(`
                        <div id="checklist-input-section">
                            <input type="text" class="form-control form-control-sm mt-2 mb-2"  name="checklist-input" id="checklist-input">
                            <div class="d-flex align-items-center justify-content-end">
                                <button type="button" onclick="addChecklist()" class="btn btn-sm bg-primary text-white p-2 py-1 text-end"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add</span></button>
                            </div>
                        </div>`);
                    }

                }
            },
            error: function (xhr){
                showError();
            }
        });
    }

    function addChecklist(){
        let checklist = $('#checklist-input').val();
        if(checklist == ''){
            return;
        }
        let key = null;
        if($('#checklist-section').children().last().attr('id') == undefined){
            key = '0'
        }else{
            let ID = $('#checklist-section').children().last().attr('id');
            key = (parseInt(ID.split('-')[2])+1).toString();
        }

        if($('#checklist-section').hasClass('d-none')){
            $('#checklist-section').removeClass('d-none');
        }
        $('#checklist-section').append(`
           <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-secondary" id="checklist-row-${ key }">
                <div class="d-flex justify-content-between align-items-center w-50 me-2">
                        <div class="form-check me-5 d-flex align-items-center">
                            <input id="checklist_check-${ key }" onchange="revertChecklist('${ key }')" class="form-check-input me-4 rounded-0" type="checkbox">
                            <span class="text-dark text-xs" id="checklist-row-${ key }-text">${ ucfirst(checklist) }</span>
                        </div>
                        <div class="d-flex align-items-center" id="checklist-actions-${ key }">
                            <input type="hidden" id="checklist-status-${ key }">
                            <div class="avatar-group me-2" id="checklist-users-${ key }"></div>
                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'success')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Pass">
                                <i id="checklist-action-success-${ key }" class="far fa-check-circle text-xs text-secondary"></i>
                            </a>
                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'danger')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fail">
                                <i id="checklist-action-danger-${ key }" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                            </a>
                            <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'info')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Unknown">
                                <i id="checklist-action-info-${ key }" class="fas fa-question-circle bn btn-sm btn-round text-xs text-secondary"></i>
                            </a>
                             <a class="ms-2" onclick="toggleChecklistAction('${ key }', 'warning')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                                <i id="checklist-action-warning-${ key }" class="fas fa-minus-circle text-xs text-secondary"></i>
                             </a>
                        </div>
                </div>
                <div class="w-50 d-flex align-items-center">
                    <input type="text" class="form-control form-control-sm me-2" style="line-height: 1.0rem !important;" placeholder="Remarks" id="checklist-input-${ key }" onblur="appendServiceType()">
                    <input list="services" type="text" class="form-control form-control-sm me-2 line-height-xs" placeholder="Service" onblur="appendServiceType()" id="checklist-service-${ key }">
                    <datalist id="services">
                        @foreach($problems as $problem)
                            <option value="{{ $problem->name }}">
                        @endforeach
                    </datalist>
                </div>
           </div>

`);
        $('#checklist-input').val('');
    }

    function appendServiceType(){
        $('#item-issues').empty();
        $(".checklist-row").map(function (){
            let id = $(this).attr('id');
            let checklist = $('#'+id+'-text').text();
            let action = $('#checklist-status-'+id.split('-')[2]).val();
            let service = $('#checklist-service-'+id.split('-')[2]).val();
            if(action === "info" || action === "danger"){
                let item_service = service == null ? '' : ' ('+service+'),';
                $('#item-issues').append(`${checklist+ item_service} `);
            }

            if(service === null) return;
            let filteredElements = $(".post-checklist-row").filter(function () {
                let post_id = $(this).attr('id');
                let checklistText = $('#' + post_id + '-text').text();
                let checklistType = $('#'+post_id+'-type').val();
                if('checklist' === checklistType){
                    return false;
                }
                if(checklistText.includes(" (")){
                    checklistText = checklistText.split(" (")[0];
                }
                return (checklist === checklistText);
            });
            filteredElements.each(function() {
                let id = $(this).attr('id');
                let checklist_text = $('#' + id + '-text').text();
                if(checklist_text.includes(" (")){
                    checklist_text = checklist_text.split(" (")[0];
                }
                $('#' + id + '-text').text(checklist_text+' ('+service+')')
            });
        });


    }

    function toggleChecklistAction(row_id, action){
        if(action === 'success'){
            colors_toggle(row_id, 'success', 'danger', 'info', 'warning', false);
            user_toggle(row_id, 'append');
            inputs_toggle(row_id, 'add');
            $('#checklist_check-'+row_id).prop('checked', true);
        }else if(action === 'danger'){
            colors_toggle(row_id, 'danger', 'info', 'success', 'warning', false);
            user_toggle(row_id, 'append');
            inputs_toggle(row_id, 'remove');
            $('#checklist_check-'+row_id).prop('checked', true);
        }else if(action === 'info'){
            colors_toggle(row_id, 'info', 'success', 'danger', 'warning', false);
            user_toggle(row_id, 'append');
            inputs_toggle(row_id, 'remove', 'Diagnostics');
            $('#checklist_check-'+row_id).prop('checked', true);
        }else if(action === 'warning'){
            $('#checklist-row-'+row_id).remove();
            inputs_toggle(row_id, 'add');
        }else{
            colors_toggle(row_id, 'warning', 'success', 'danger', 'warning', true);
            user_toggle(row_id, 'remove');
        }
        appendServiceType();
    }

    function inputs_toggle(row_id, action, issue=''){
        let select_el = $('#checklist-service-'+row_id);
        if(action === 'remove'){
            if(issue === "Diagnostics"){
                select_el.val("Diagnostics");
            }else{
                select_el.val("");
            }
            select_el.prop("disabled", false);
        }else{
            select_el.prop("disabled", true);
            select_el.val("");
        }
    }

    function colors_toggle(row_id, primary, secondary, third, fourth, revert=false){
        let _el = $('#checklist-action-'+primary+'-'+row_id);
        let classes = _el.attr('class').split(" ");
        let class_position = classes.length-1;
        $(_el).removeClass(classes[class_position]).addClass(revert === true ? 'text-secondary' : 'text-'+primary);

        let _el2 = $('#checklist-action-'+secondary+'-'+row_id);
        let classes2 = _el2.attr('class').split(" ");
        let class_position2 = classes2.length-1;
        $(_el2).removeClass(classes2[class_position2]).addClass('text-secondary');

        let _el3 = $('#checklist-action-'+third+'-'+row_id);
        let classes3 = _el3.attr('class').split(" ");
        let class_position3 = classes3.length-1;
        $(_el3).removeClass(classes3[class_position3]).addClass('text-secondary');

        let _el4 = $('#checklist-action-'+fourth+'-'+row_id);
        let classes4 = _el4.attr('class').split(" ");
        let class_position4 = classes4.length-1;
        $(_el4).removeClass(classes4[class_position4]).addClass('text-secondary');

        let _el_row = $('#checklist-row-'+row_id);
        let classes_row = _el_row.attr('class').split(" ");
        let class_position_row = classes_row.length-1;
        $(_el_row).removeClass(classes_row[class_position_row]).addClass(revert === true ? 'text-secondary' : 'text-'+primary);
        $('#checklist-status-'+row_id).val(revert === true ? '' : primary);
    }

    function user_toggle(row_id, action){
        if(action === 'append'){
            $('#checklist-users-'+row_id).children().each(function (){
                let label = $(this).attr('aria-label');
                if(label !== undefined){
                    if(label.split('@')[0].trim() == getCurrentUserFullName()){
                        $(this).remove();
                    }
                }
            });

            $('#checklist-users-'+row_id).append(`
                <small href="javascript:;" class="avatar avatar-xs rounded-circle cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="`+ getCurrentUserFullName() +` @ `+ getCurrentTime() +`" title="`+ getCurrentUserFullName() +` @ `+ getCurrentTime() +`">
                        <i class="far fa-user-circle d-flex align-items-center text-secondary" aria-hidden="true"></i>
                </small>
            `);
            $('#checklist_check-'+row_id).attr('checked', true);
        }else if(action === 'remove'){
            let user_el = $('#checklist-actions-'+row_id).find('small');
            if(user_el.length != 0){
                user_el.remove();
            }
        }
    }

    function revertChecklist(row_id){
        toggleChecklistAction(row_id);
        let element = $('#checklist_check-'+row_id);
        if(element.is(":checked")){
            user_toggle(row_id, 'append');
        }else{
            $('#checklist-row-'+row_id).addClass('border-secondary');
            $('#checklist-service-'+row_id).removeAttr("disabled");
        }
    }

    function editChecklist(row_id){
        let checklist_text = $(row_id+'-text').text();
        $('#checklist-input').val(checklist_text);
        removeChecklist(row_id);
    }

    function removeChecklist(row_id){
        $(row_id).remove();
    }

    function getCurrentUserFullName(){
        return '{{app('user')->full_name}}';
    }
    function getCurrentUserPrefixName(){
        return '{{app('user')->prefix_name}}';
    }
    function getCurrentTime(){
        return '{{ \Illuminate\Support\Carbon::now()->format('M d Y, g:i A') }}';
    }
</script>
