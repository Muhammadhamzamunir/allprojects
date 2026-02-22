<style>
    .post-checklist-row {
        border-left: 6px solid;
        border-radius: 5px;
        border-top-left-radius: 0px !important;
    }

    .post-checklist-service-row {
        border-left: 6px solid;
        border-radius: 5px;
        border-top-left-radius: 0px !important;
    }
</style>
    <div id="post-checklist-section" style="padding-top: 5px">
        @php
            $showServices = $services->filter(function ($service) use ($checklist) {
                                 $checklist_service = collect($checklist)->filter(function ($check) use ($service) {
                                     return $check->name === $service->name.' ('.$service->service.')';
                                 });
                                 return $checklist_service->isEmpty();
                             })->values();
        @endphp
        @if($showServices)
            @foreach($showServices->toArray() as $row => $check)
                <div class="d-flex justify-content-start align-items-center px-2 py-0 post-checklist-row mb-1 border-secondary" id="post-checklist-row-{{ $row }}">
                    <div class="d-flex justify-content-between align-items-center w-50 me-2">
                        <div class="form-check d-flex align-items-center">
                            <input id="post-checklist-check-{{ $row }}" onchange="postRevertChecklist('{{ $row }}')" class="form-check-input me-4 rounded-0" type="checkbox" name="completed">
                            <span class="text-dark text-xs" id="post-checklist-row-{{ $row }}-text">{{ $check->name}}{{isset($check->service) ?  ' ('.$check->service.')' : '' }}</span>
                        </div>
                        <div class="d-flex align-items-center" id="post-checklist-actions-{{ $row }}">
                            <input type="hidden" id="post-checklist-status-{{ $row }}" value="{{ isset($check->status) && $check->status ? $check->status : ''}}">
                            <input type="hidden" id="post-checklist-row-{{ $row }}-type" value="service">
                            <div class="avatar-group me-2 d-flex" id="post-checklist-users-{{ $row }}"></div>
                            <a class="ms-2" onclick="postToggleChecklistAction('{{ $row }}', 'success')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Pass">
                                <i id="post-checklist-action-success-{{ $row }}" class="far fa-check-circle text-xs text-secondary"></i>
                            </a>
                            <a class="ms-2" onclick="postToggleChecklistAction('{{ $row }}', 'danger')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fail">
                                <i id="post-checklist-action-danger-{{ $row }}" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                            </a>
                            <a class="ms-2" onclick="postToggleChecklistAction('{{ $row }}', 'warning')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                                <i id="post-checklist-action-warning-{{ $row }}" class="fas fa-minus-circle text-xs text-secondary"></i>
                            </a>
                        </div>
                    </div>
                    <div class="w-25 d-flex align-items-center">
                        <input type="text" class="form-control form-control-sm me-2 line-height-xs" value="{{ $check->issue }}" placeholder="Remarks" onblur="appendServiceType()" name="post-checklist-input" id="post-checklist-input-{{ $row }}">
                    </div>
                </div>
            @endforeach
                <div class="mb-1 w-50">
                    <label for="firstNameInput" class="col-form-label-sm">New Item</label>
                    <div class="d-flex justify-content-start align-items-center" id="checklist-input-section">
                        <input type="text" class="form-control form-control-sm line-height-xs me-1" name="post-checklist-input" id="post-checklist-input">
                        <button type="button" onclick="addPostChecklist()" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-1 me-2"><i class="fa fa-plus text-xxs px-1"></i>Add</button>
                    </div>
                </div>
        @endif
        @if(isset($checklist))
            @php
                $key = count($services) - 1;
                $checklistType = false;
//                dd(collect($checklist)->first());
                $showAddChecklist = !is_null(collect($checklist)->first()?->type);
            @endphp
            @foreach($checklist as $check)
                @php  $key++; $checklistType = ($check->type === "checklist"); @endphp
                @if($showAddChecklist && $checklistType)
                    @php $showAddChecklist = false; @endphp
                    <div class="mb-1 w-50">
                        <label for="firstNameInput" class="col-form-label-sm">New Checklist Item</label>
                        <div class="d-flex justify-content-start align-items-center" id="checklist-input-section">
                            <input type="text" class="form-control form-control-sm line-height-xs me-1" name="post-checklist-input" id="post-checklist-input">
                            <button type="button" onclick="addPostChecklist()" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-1 me-2"><i class="fa fa-plus text-xxs px-1"></i>Add</button>
                        </div>
                    </div>
                @endif
            <div class="d-flex justify-content-start align-items-center px-2 py-0 post-checklist-row mb-1 border-{{ isset($check->status) && $check->status ? $check->status : 'secondary'}}" id="post-checklist-row-{{ $key }}">
                <div class="d-flex justify-content-between align-items-center w-50 me-2">
                    <div class="form-check d-flex align-items-center">
                        <input id="post-checklist-check-{{ $key }}" onchange="postRevertChecklist('{{ $key }}')" class="form-check-input me-4 rounded-0" type="checkbox" name="completed" {{ isset($check->status) && $check->status !="" && $check->status !="warning" ? 'checked' : '' }}>
                        <span class="text-dark text-xs" id="post-checklist-row-{{ $key }}-text">{{ $check->name }}</span>
                    </div>
                    <div class="d-flex align-items-center" id="post-checklist-actions-{{ $key }}">
                        <input type="hidden" id="post-checklist-status-{{ $key }}" value="{{ isset($check->status) && $check->status ? $check->status : ''}}">
                        <input type="hidden" id="post-checklist-row-{{ $key }}-type" value="{{ $check->type ?? 'checklist'}}">
                        <div class="avatar-group me-2 d-flex" id="post-checklist-users-{{ $key }}">
                            @if(isset($check->user))
                                @foreach($check->user as $user)
                                    <small href="javascript:;" class="avatar avatar-xs rounded-circle cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $user }}">
                                        <i class="far fa-user-circle d-flex align-items-center text-secondary" aria-hidden="true"></i>
                                    </small>
                                @endforeach
                            @endif
                        </div>
                        <a class="ms-2" onclick="postToggleChecklistAction('{{ $key }}', 'success')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Pass">
                            <i id="post-checklist-action-success-{{ $key }}" class="far fa-check-circle text-xs text-{{ isset($check->status) && $check->status == 'success' ? 'success' : 'secondary'}}"></i>
                        </a>
                        <a class="ms-2" onclick="postToggleChecklistAction('{{ $key }}', 'danger')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fail">
                            <i id="post-checklist-action-danger-{{ $key }}" class="fas fa-times bn btn-sm btn-round text-xs text-{{ isset($check->status) && $check->status == 'danger' ? 'danger' : 'secondary'}}"></i>
                        </a>
                        <a class="ms-2" onclick="postToggleChecklistAction('{{ $key }}', 'warning')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                            <i id="post-checklist-action-warning-{{ $key }}" class="fas fa-minus-circle text-xs text-{{ isset($check->status) && $check->status == 'warning' ? 'warning' : 'secondary'}}"></i>
                        </a>
                    </div>
                </div>
                <div class="w-25 d-flex align-items-center">
                    <input type="text" class="form-control form-control-sm me-2 line-height-xs" placeholder="Remarks" value="{{ $check->issue }}" onblur="appendServiceType()" name="post-checklist-input" id="post-checklist-input-{{ $key }}">
                </div>
            </div>
            @endforeach
        @endif
    </div>
<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="collapse"]').on('click', function() {
            var $icon = $('.post-checklist-collapse-action');
            if ($icon.hasClass('fa-chevron-circle-down')) {
                $icon.removeClass('fa-chevron-circle-down').addClass('fa-chevron-circle-up');
            } else {
                $icon.removeClass('fa-chevron-circle-up').addClass('fa-chevron-circle-down');
            }
        });
    });

    function addPostChecklist(){
        let checklist = $('#post-checklist-input').val();
        if(checklist === ''){
            return;
        }
        let row_id = null;
        if($('#post-checklist-section').children().last().attr('id') == undefined){
            row_id = 'post-checklist-row-0'
        }else{
            let ID = $('#post-checklist-section').children().last().attr('id');
            row_id = (parseInt(ID.split('-')[3])+1).toString();
        }

        $('#post-checklist-section').append(`
               <div class="d-flex justify-content-start align-items-center px-2 py-0 post-checklist-row mb-1 border-secondary" id="post-checklist-row-${ row_id }">
                <div class="d-flex justify-content-between align-items-center w-50 me-2">
                    <div class="form-check me-5 d-flex align-items-center">
                        <input id="post-checklist-check-${ row_id }" onchange="revertChecklist('${ row_id }')" class="form-check-input me-4 rounded-0" type="checkbox" name="completed">
                        <span class="text-dark text-xs" id="post-checklist-row-${ row_id }-text">${ucfirst(checklist)}</span>
                    </div>
                    <div class="d-flex align-items-center" id="post-checklist-actions-${ row_id }">
                        <input type="hidden" id="post-checklist-status-${ row_id }">
                        <div class="avatar-group me-2" id="post-checklist-users-${ row_id }">

                        </div>
                        <a class="ms-2" onclick="postToggleChecklistAction('${ row_id }', 'success')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Pass">
                            <i id="post-checklist-action-success-${ row_id }" class="far fa-check-circle text-xs text-secondary"></i>
                        </a>
                        <a class="ms-2" onclick="postToggleChecklistAction('${ row_id }', 'danger')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fail">
                            <i id="post-checklist-action-danger-${ row_id }" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                        </a>
                         <a class="ms-2" onclick="postToggleChecklistAction('${ row_id }', 'warning')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                            <i id="post-checklist-action-warning-${ row_id }" class="fas fa-minus-circle text-xs text-secondary"></i>
                         </a>
                    </div>
                </div>
                <div class="w-25 d-flex align-items-center">
                    <input type="text" class="form-control form-control-sm me-2 line-height-xs" placeholder="Remarks" onblur="appendServiceType()" name="post-checklist-input" id="post-checklist-input-${ row_id }">
                </div>
            </div>

`);

    $('#post-checklist-input').val("");
    }

    function postToggleChecklistAction(row_id, success){
        if(success === 'success'){
            post_colors_toggle(row_id, 'success', 'danger', 'warning', false);
            post_user_toggle(row_id, 'append');
            $('#post-checklist-check-'+row_id).prop('checked', true);
        } else if(success === 'danger'){
            post_colors_toggle(row_id, 'danger', 'success', 'warning', false);
            post_user_toggle(row_id, 'append');
            $('#post-checklist-check-'+row_id).prop('checked', true);
        } else if(success === 'warning'){
            $('#post-checklist-row-'+row_id).remove();
        } else{
            post_colors_toggle(row_id, 'warning', 'success', 'danger', true);
            post_user_toggle(row_id, 'remove');
        }
    }

    function post_colors_toggle(row_id, primary, secondary, third, revert=false){
        let _el = $('#post-checklist-action-'+primary+'-'+row_id);
        let classes = _el.attr('class').split(" ");
        let class_position = classes.length-1;
        $(_el).removeClass(classes[class_position]).addClass(revert === true ? 'text-secondary' : 'text-'+primary);

        let _el2 = $('#post-checklist-action-'+secondary+'-'+row_id);
        let classes2 = _el2.attr('class').split(" ");
        let class_position2 = classes2.length-1;
        $(_el2).removeClass(classes2[class_position2]).addClass('text-secondary');

        let _el3 = $('#post-checklist-action-'+third+'-'+row_id);
        let classes3 = _el3.attr('class').split(" ");
        let class_position3 = classes3.length-1;
        $(_el3).removeClass(classes3[class_position3]).addClass('text-secondary');



        let _el_row = $('#post-checklist-row-'+row_id);
        let classes_row = _el_row.attr('class').split(" ");
        let class_position_row = classes_row.length-1;
        $(_el_row).removeClass(classes_row[class_position_row]).addClass(revert === true ? 'text-secondary' : 'text-'+primary);

        $('#post-checklist-status-'+row_id).val(revert === true ? '' : primary);
    }

    function post_user_toggle(row_id, action){
        if(action === 'append'){
            $('#post-checklist-check-'+row_id).attr('checked', true);
            $('#post-checklist-users-'+row_id).children().each(function (){
                let label = $(this).attr('aria-label');
                if(label !== undefined){
                    if(label.split('@')[0].trim() == getCurrentUserFullName()){
                        $(this).remove();
                    }
                }
            });

            $('#post-checklist-users-'+row_id).append(`
                <small href="javascript:;" class="avatar avatar-xs rounded-circle cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="`+ getCurrentUserFullName() +` @ `+ getCurrentTime() +`" title="`+ getCurrentUserFullName() +` @ `+ getCurrentTime() +`">
                        <i class="far fa-user-circle d-flex align-items-center text-secondary" aria-hidden="true"></i>
                </small>
            `);
        }else if(action === 'remove'){
            let user_el = $('#post-checklist-users-'+row_id).find('small');
            if(user_el.length != 0){
                user_el.remove();
            }
            $('#post-checklist-check-'+row_id).prop('checked', false);
        }
    }

    function postRevertChecklist(row_id){
        postToggleChecklistAction(row_id)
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
        $('#post-checklist-input').val(checklist_text);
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
