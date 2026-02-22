@php
    $sub_category = str_replace(' ', '_',strtolower($subcategory->name));
@endphp
<div class="w-100" id="{{ $sub_category }}_section" style="border-left: 2px dashed #e9ebec !important;">
    <label class="col-form-label-sm">{{ ucwords($subcategory->name) }}</label><span class="error d-none text-xs" id="{{ $sub_category }}_input_error">* Special Characters not allowed</span>
    <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
        <a class="me-2" onclick="removeAttributeSection('{{ $sub_category }}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
            <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
        </a>
        <input type="text" class="form-control form-control-sm w-20 me-1" id="{{ $sub_category }}_input" placeholder="Sub Category Name">
        <button type="button" onclick="addSubcategory('{{ $sub_category }}')" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add Subcategory</span></button>
    </div>
    <div id="{{ $sub_category }}_subcategory_section" class="ms-3">
        @foreach($subcategory->children as $nested_child)
            <x-inventory-sub-category-form :category="$sub_category" :subcategory="$nested_child"></x-inventory-sub-category-form>
        @endforeach
    </div>
</div>
