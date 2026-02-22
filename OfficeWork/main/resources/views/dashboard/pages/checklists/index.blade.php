@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.index') }}';"><b>Settings</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Checklists</b></li>
@endsection
@section('page-content')
    <style>
        .checklist-row{
            border-left: 6px solid;
            border-radius: 5px;
            border-top-left-radius: 0px !important;
        }
    </style>
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="w-20">
                            <label for="firstNameInput" class="col-form-label-sm me-2">Checklist Type</label>
                            @php
                                $item_types = \App\Http\Services\Database\StoreChecklistService::build()->getStoreDevices();
                            @endphp
                            <select class="form-control form-control-sm" id="item_type">
                                <option value="" disabled selected></option>
                                @foreach($item_types as $type)
                                    <option value="{{ $type->device_type }}">{{ $type->device_type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <a class="btn btn-sm btn-primary" href="{{ route('store-checklist.create') }}"><i class="fa fa-plus text-xs"></i> Add Checklist Type</a>
                        </div>
                    </div>
                    <br>
                    <div class="row d-none" id="checklist-form">
                        <div class="col-lg-6">
                            <div class="accordion" id="preChecklist">
                                    <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                        <label class="col-form-label-sm m-0"> Pre Checklist</label>
                                        <i class="fas fa-chevron-circle-up cursor-pointer" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"></i>
                                    </div>
                                    <div class="px-2 py-0 c-border-dashed">
                                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#preChecklist">
                                            <div class="row">
                                                <div class="col-12 pe-1 mb-2">
                                                    <label for="firstNameInput" class="col-form-label-sm">New Item</label>
                                                    <div class="d-flex justify-content-start align-items-center" id="checklist-input-section">
                                                        <input type="text" class="form-control form-control-sm line-height-xs me-1" name="pre_condition_input" id="pre_condition_input">
                                                        <input type="hidden" id="pre_condition_input_db_id">
                                                        <button type="button" onclick="storeChecklist('pre_condition')" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-1 me-2"><i class="fa fa-plus text-xxs px-1"></i>Add</button>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div id="pre_condition_section"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="accordion" id="postChecklist">
                                <div class="d-flex justify-content-between align-items-center px-2 disabled" style="border-radius: 5px">
                                    <label class="col-form-label-sm m-0"> Post Checklist</label>
                                    <i class="fas fa-chevron-circle-up cursor-pointer" data-toggle="collapse" data-target="#collapsePost" aria-expanded="true" aria-controls="collapsePost"></i>
                                </div>
                                <div class="px-2 py-0 c-border-dashed">
                                    <div id="collapsePost" class="collapse show" aria-labelledby="headingOne" data-parent="#postChecklist">
                                        <div class="row">
                                            <div class="col-12 pe-1 mb-2">
                                                <label for="firstNameInput" class="col-form-label-sm">New Item</label>
                                                <div class="d-flex justify-content-start align-items-center" id="checklist-input-section">
                                                    <input type="text" class="form-control form-control-sm line-height-xs me-1" name="post_condition_input" id="post_condition_input">
                                                    <input type="hidden" id="post_condition_input_db_id">
                                                    <button type="button" onclick="storeChecklist('post_condition')" class="btn btn-sm bg-primary text-xxs text-white text-end d-flex align-items-center m-0 p-1 me-2"><i class="fa fa-plus text-xxs px-1"></i>Add</button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div id="post_condition_section"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $('#item_type').on('change', function (){
            getChecklist();
            $('#checklist-form').removeClass('d-none');
        });

        function getChecklist(){
            $.ajax({
                type: 'GET',
                url: '{{ route('store-checklist.search') }}'+'?device='+$('#item_type').val(),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (res) {
                    if(res.length != 0){
                        $('#pre_condition_section').empty();
                        Object.entries(res['pre_condition']).map( ([key, value]) => {
                            $('#pre_condition_section').append(`
                                <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-secondary" id="checklist-row-${ key }">
                                    <input type="hidden" id="checklist-row-${ key }_db_id" value="${ value['id'] }">
                                    <div class="form-check d-flex align-items-center">
                                        <span class="text-dark text-xs" id="checklist-row-${ key }-text">${ value['name'] }</span>
                                    </div>
                                    <div class="d-flex align-items-center" id="checklist-actions-${ key }">
                                        <a class="ms-2" onclick="editChecklist('#checklist-row-${ key }', 'pre_condition')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Working">
                                            <i id="checklist-action-success-${ key }" class="fa fa-pencil text-xs text-primary"></i>
                                            <span class="ms-1 text-xs font-weight-bolder text-primary">Edit</span>
                                        </a>
                                        <a class="ms-2" onclick="removeChecklist('#checklist-row-${ key }', 'pre_condition')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fault">
                                            <i id="checklist-action-danger-${ key }" class="fas fa-trash bn btn-sm btn-round text-xs text-danger"></i>
                                            <span class="ms-1 text-xs font-weight-bolder">Delete</span>
                                        </a>
                                    </div>
                                </div>
                            `);
                        });
                        $('#post_condition_section').empty();
                        Object.entries(res['post_condition']).map( ([key, value]) => {
                            $('#post_condition_section').append(`
                                <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-secondary" id="checklist-row-${ key }">
                                    <input type="hidden" id="checklist-row-${ key }_db_id" value="${ value['id'] }">
                                    <div class="form-check d-flex align-items-center">
                                        <span class="text-dark text-xs" id="checklist-row-${ key }-text">${ value['name'] }</span>
                                    </div>
                                    <div class="d-flex align-items-center" id="checklist-actions-${ key }">
                                        <a class="ms-2" onclick="editChecklist('#checklist-row-${ key }', 'post_condition')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Working">
                                            <i id="checklist-action-success-${ key }" class="fa fa-pencil text-xs text-primary"></i>
                                            <span class="ms-1 text-xs font-weight-bolder text-primary">Edit</span>
                                        </a>
                                        <a class="ms-2" onclick="removeChecklist('#checklist-row-${ key }', 'post_condition')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fault">
                                            <i id="checklist-action-danger-${ key }" class="fas fa-trash bn btn-sm btn-round text-xs text-danger"></i>
                                            <span class="ms-1 text-xs font-weight-bolder">Delete</span>
                                        </a>
                                    </div>
                                </div>
                            `);
                        });
                    }
                },
                error: function (xhr){
                    showError();
                }
            });
        }

        function storeChecklist(type){
            let checklist = $(`#${type}_input`).val();
            if(''=== checklist){
                return;
            }
            let item_id = $(`#${type}_input_db_id`).val();
            let url = '{{ route('store-checklist.store') }}?device='+$('#item_type').val()+'&item='+checklist+'&type='+type;

            url = item_id === '' ? url : '{{ route('store-checklist.index') }}/'+item_id+'?device='+$('#item_type').val()+'&item='+checklist+'&type='+type+'&item_db_id='+item_id;

            $.ajax({
                type: item_id === '' ? 'POST' : 'PUT',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function () {
                    getChecklist();
                    showSuccess();
                    $(`#${type}_input`).val('');
                    $(`#${type}_input_db_id`).val('');
                },
                error: function (xhr){
                    showError();
                }
            });
        }

        function addChecklist(type){
            let checklist = $(`#${type}_input`).val();
            let checklist_db_id = $(`#${type}_input_db_id`).val();
            if(checklist == ''){
                return;
            }
            let row_id = null;
            if($(`#${type}_section`).children().last().attr('id') == undefined){
                row_id = 'checklist-row-0'
            }else{
                let ID = $(`#${type}_section`).children().last().attr('id');
                row_id = (parseInt(ID.split('-')[2])+1).toString();
            }

            $(`#${type}_section`).prepend(`
            <div class="d-flex justify-content-between align-items-center px-2 py-0 checklist-row mb-1 border-secondary" id="checklist-row-${ row_id }">
                <div class="form-check d-flex align-items-center">
                    <input type="hidden" id="checklist-row-${ row_id }-db-id" value="${ checklist_db_id }">
                    <span class="text-dark text-xs" id="checklist-row-${ row_id }-text">${ checklist }</span>
                </div>
                <div class="d-flex align-items-center" id="checklist-actions-${ row_id }">
                    <a class="ms-2" onclick="editChecklist('#checklist-row-${ row_id }', '${type}')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Working">
                        <i id="checklist-action-success-${ row_id }" class="fa fa-pencil text-xs text-primary"></i>
                        <span class="ms-1 text-xs font-weight-bolder text-primary">Edit</span>
                    </a>
                    <a class="ms-2" onclick="removeChecklist('#checklist-row-${ row_id }', '${type}')" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Fault">
                        <i id="checklist-action-danger-${ row_id }" class="fas fa-trash bn btn-sm btn-round text-xs text-danger"></i>
                        <span class="ms-1 text-xs font-weight-bolder">Delete</span>
                    </a>
                </div>
            </div>
        `);
            $(`#${type}_input_db_id`).val('');
            cancelChecklist();
        }

        function cancelChecklist(){
            $('#checklist-input').val("");
        }

        function editChecklist(row_id, type){
            // if("" !== $(`#${type}_input`).val()){
            //     getChecklist();
            // }
            let item = $(`#${type}_section ${row_id}-text`).text();
            $(`#${type}_input`).val(item);
            let item_id = $(`#${type}_section ${row_id}_db_id`).val();
            $(`#${type}_input_db_id`).val(item_id);
            // $(`#${type}_section ${row_id}`).remove();
        }

        function removeChecklist(row_id, type){
           let item_id = $(`#${type}_section ${row_id}_db_id`).val();

           console.log(item_id);
            $.ajax({
                type: 'DELETE',
                url: `{{ route('store-checklist.index') }}/${item_id}`+'?device='+$('#item_type').val()+'&item='+item_id+'&type='+type,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function () {
                    getChecklist();
                    showSuccess();
                },
                error: function (xhr){
                    showError();
                }
            });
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
@endsection

