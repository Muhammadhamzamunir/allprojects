@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.inventory-category.index') }}';"><b>Categories</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>{{ isset($inventoryCategory) ? 'Edit' : 'Add' }}</b></li>
@endsection
@section('page-content')
    <!-- categories-inventory-component-->
    <div class="card min-height-full-body">
        <div class="card-body px-0 pt-0 pb-2">
            <div class="row m-4">
                <div class="col-12">
                    <div class="d-flex justify-content-start align-items-end">
                        <div class="w-30">
                            <label class="col-form-label-sm">Category Name</label> <label class="error d-none" id="category_input_error">* Special Characters not allowed</label>
                            <input type="text" placeholder="Category Name" class="form-control form-control-sm" id="category_input" value="{{ isset($inventoryCategory) ? $inventoryCategory?->name : '' }}">
                        </div>
                        <div class="d-block">
                            <label class="col-form-label-sm"></label>
                                <button type="button" onclick="{{ isset($inventoryCategory) ? 'updateCategories()' : 'addCategories()' }}" id="add-category-btn" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">{{ isset($inventoryCategory) ? 'Update' : 'Add' }} Category</span></button>
                        </div>
                    </div>
                    <div id="categories_section">
                        @if(isset($inventoryCategory))
                            @php
                                $category = str_replace(' ', '_',strtolower($inventoryCategory->name));
                            @endphp
                            <div class="w-100" id="{{ $category }}_section" style="border-left: 2px dashed #e9ebec !important;">
                                <label class="col-form-label-sm">{{ ucfirst($inventoryCategory->name) }}</label>
                                <span class="error d-none text-xs" id="{{ $category }}_input_error">* Special Characters not allowed</span>
                                <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
                                    <a class="me-2" onclick="removeAttributeSection('{{ $category }}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                                        <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                                    </a>
                                    <input type="text" class="form-control form-control-sm w-20 me-1" id="{{ $category }}_input" placeholder="Sub Category Name">
                                    <button type="button" onclick="addSubcategory('{{ $category }}')" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add Subcategory</span></button>
                                </div>
                                <div id="{{ $category }}_subcategory_section" class="ms-3">
                                    @foreach($inventoryCategory->children as $child)
                                        <x-inventory-sub-category-form :category="$category" :subcategory="$child"></x-inventory-sub-category-form>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <form action="{{ isset($inventoryCategory) ? route('settings.inventory-category.update', $inventoryCategory->id) : route('settings.inventory-category.store') }}" method="post">
                @csrf
                @if(isset($inventoryCategory)) @method('PUT') @endif
                <div class="row m-4">
                    <div class="col-12 mt-4 d-flex justify-content-start">
                        <a href="{{ route('settings.inventory-category.index') }}" class="btn btn-sm bg-secondary text-white">Cancel</a>
                        <button type="submit" class="btn btn-sm bg-dark text-white ms-2"> {{ isset($inventoryCategory) ? 'Update' : 'Save' }}</button>
                    </div>
                </div>
            </form>
        </div>

    </div>
    <script>
        $("form").submit(function() {
            var $hiddenInput = $("<input/>", {
                type: 'hidden',
                name: 'categories_data',
                value: JSON.stringify(getNestedLabels($('#categories_section')), null, 2)
            });
            $(this).append($hiddenInput);
            // this.submit();
        });

        function getNestedLabels($element) {
            var labels = [];

            $element.find('> div[id$="_section"]').each(function() {
                var category = $(this).find('> label').first().text().trim();
                console.log(category);
                let sub_category = category.toLowerCase().replaceAll(" ", "_");

                var children = getNestedLabels($(`#${sub_category}_subcategory_section`)); // Recursively get labels of child elements

                if (children.length > 0) {
                    var item = {};
                    item[category] = children;
                    labels.push(item);
                } else {
                    labels.push(category);
                }
            });

            return labels;
        }

        function addCategories(){
            let category_val = $('#category_input').val().trim();
            if(validateSpecialCharacters(category_val)){
                $('#category_input_error').removeClass('d-none');
                return;
            }else{
                $('#category_input_error').addClass('d-none');
            }
            if(category_val === '') return;
            if(checkElementExist()) {
                $('#category_input').val('');
                return;
            }
            let category = category_val.toLowerCase().replaceAll(" ", "_");

            $('#categories_section').append(`
                <div class="w-100" id="${category}_section" style="border-left: 2px dashed #e9ebec !important;">
                    <label class="col-form-label-sm">${ucfirst(category_val)}</label><span class="error d-none text-xs" id="${category}_input_error">* Special Characters not allowed</span>
                    <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
                        <a class="me-2" onclick="removeAttributeSection('${category}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                            <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                        </a>
                        <input type="text" class="form-control form-control-sm w-20 me-1" id="${category}_input" placeholder="Sub Category Name">
                        <button type="button" onclick="addSubcategory('${category}')" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add Subcategory</span></button>
                    </div>
                    <div id="${category}_subcategory_section" class="ms-3">

                    </div>
                </div>
            `);

            $('#category_input').val('');
        }

        function updateCategories(){
            let latest_value = $('#category_input').val().trim();
            if(latest_value === '') return;
            let _el = $('#categories_section label:first');
            let previous_value = _el.text();
            _el.text(latest_value);

            previous_value = previous_value.toLowerCase().replaceAll(" ", "_");
            latest_value = latest_value.toLowerCase().replaceAll(" ", "_");
            $(`#${previous_value}_subcategory_section`).attr('id', `${latest_value}_subcategory_section`);
            $(`#categories_section input:first`).attr('id', `${latest_value}_input`);
            $(`#categories_section button:first`).attr('onclick', `addSubcategory('${latest_value}')`);
        }
        function addSubcategory(category){
            let sub_category_val = $('#'+category+'_input').val().trim();

            if(validateSpecialCharacters(sub_category_val)){
                $('#'+category+'_input_error').removeClass('d-none');
                return;
            }else{
                $('#'+category+'_input_error').addClass('d-none');
            }
            if(sub_category_val === '') return;
            let sub_category = sub_category_val.toLowerCase().replaceAll(" ", "_");
            $(`#${category}_subcategory_section`).append(`
                <div class="w-100" id="${sub_category}_section" style="border-left: 2px dashed #e9ebec !important;">
                    <label class="col-form-label-sm">${ucfirst(sub_category_val)}</label><span class="error d-none text-xs" id="${sub_category}_input_error">* Special Characters not allowed</span>
                    <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
                        <a class="me-2" onclick="removeAttributeSection('${sub_category}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                            <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                        </a>
                        <input type="text" class="form-control form-control-sm w-20 me-1" id="${sub_category}_input" placeholder="Sub Category Name">
                        <button type="button" onclick="addSubcategory('${sub_category}')" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add Subcategory</span></button>
                    </div>
                    <div id="${sub_category}_subcategory_section" class="ms-3">

                    </div>
                </div>
            `);
            $('#'+category+'_input').val('');
        }

        function validateSpecialCharacters(value){
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return specialChars.test(value);
        }

        function checkElementExist(){
            var categories = $('#categories_section').find('> div[id$="_section"]').length;
            if (categories === 0){
                $('#add-category-btn').addClass('disabled');
                return false;
            }
            $('#add-category-btn').removeClass('disabled');
            return true;
        }

        function removeAttributeSection(attribute){
            $('#'+attribute+'_section').remove();
            var categories = $('#categories_section').find('> div[id$="_section"]').length;
            if (categories === 0){
                $('#add-category-btn').removeClass('disabled');
            }
        }

    </script>
    <!-- end-categories-inventory-component-->
@endsection
