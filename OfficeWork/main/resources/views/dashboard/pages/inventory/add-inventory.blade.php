@php
    use App\Http\Services\Database\ItemOptionService;
@endphp
@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>{{ isset($inventory) ? 'Edit' : 'Create' }}</b></li>
@endsection
@section('page-content')
    <form action="{{ isset($inventory) ? route('inventory.update', $inventory->id) : route('inventory.store') }}"
          method="post" id="inventory-form"
          role="form" enctype="multipart/form-data">
        @csrf
        @if(isset($inventory))
            @method('PUT')
        @endif
        @php
            $brands = \App\Http\Services\Database\BrandService::query()->get();
            $item = null;
            $current_branch = app('branch');
            $branch_inventory = null;
            if (isset($inventory)){
                if ($inventory?->inventory_type == 'inventory_item'){
                    $item = $inventory?->inventory_item->first();
                    $branch_inventory = $item->branch_inventory->where('business_branch_id',$current_branch->id)->first();
                }else{
                    $item = $inventory?->inventory_item;
                }
            }
             $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
        @endphp
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Inventory
                            @if(isset($inventory))  #{{ $inventory->uid }} -
                                <span class="badge badge-sm bg-gradient-{{ text_color($branch_inventory->status) }}">{{ ucwords($branch_inventory->status) }}</span>
                            @endif</p>
                            <div class="row">
                                <div class="col-8">
                                    <div class="row mb-1">
                                        <div class="col-6">
                                            <label class="col-form-label-sm">Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" name="name" id="item_name"
                                                   placeholder="e.g i14 PRO"
                                                   value="{{ isset($inventory) ? $inventory->name : old('name') }}">
                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                            @enderror
                                        </div>
                                        <div class="col-6">
                                            <label class="col-form-label-sm"></label>
                                            <div class="form-check">
                                                <input class="form-check-input rounded-1" name="serialized_inventory" type="checkbox" {{ old('serialized_inventory') || isset($inventory) && $inventory->serialized ? 'checked' : '' }}>
                                                <label class="col-form-label-sm">Serialized</label>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <p class="text-sm mb-1 text-capitalize font-weight-bolder">Discounts & Tax</p>
                                    <div class="row mb-2 mt-0">
                                        <div class="col-3">
                                            <div class="d-flex justify-content-between">
                                                <label class="col-form-label-sm">Tax Class</label>
                                                <div class="form-check">
                                                    <input class="form-check-input rounded-1" name="taxable" type="checkbox" id="taxable" {{ old('taxable') || isset($inventory) && $inventory->taxable ? 'checked' : '' }}>
                                                    <label class="col-form-label-sm">Taxable</label>
                                                </div>
                                            </div>
                                            @php
                                                $tax_classes = \App\Http\Services\Database\TaxService::query()->getTaxClasses();
                                                $inventory_categories = isset($inventory) ? $inventory?->categories : collect([]);
                                            @endphp
                                            <select class="form-control form-control-sm border-right-corner" name="tax_class_id" id="taxclass" {{ old('taxable') || isset($inventory) && $inventory->taxable ? '' : 'disabled' }}>
                                                <option value="">Default</option>
                                                @foreach($tax_classes as $tax_class)
                                                    <option value="{{ $tax_class->id }}" {{ (old('tax_class_id') == $tax_class->id) ? 'selected' : (isset($inventory) && $inventory->tax_class?->id == $tax_class->id ? 'selected' : '') }}> {{ $tax_class->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <label class="col-form-label-sm"></label>
                                            <div class="form-check">
                                                <input class="form-check-input rounded-1" name="discounts_allowed" type="checkbox" {{ old('discounts_allowed') || isset($inventory) && $inventory->discounts_allowed ? 'checked' : '' }}>
                                                <label class="col-form-label-sm">Discounts Allowed</label>
                                            </div>
                                        </div>

                                    </div>
                                    <br>
                                    <div>
                                        <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Organize</p>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <label class="col-form-label-sm">Type</label>
                                                <div class="d-flex justify-content-between">
                                                    <select class="form-control form-control-sm border-right-corner" name="type">
                                                        <option value="{{ \App\Enums\InventoryTypesEnum::SINGLE->value }}" {{ (old('type') == 'single') ? 'selected' : (isset($inventory) && $inventory->type == 'single' ? 'selected' : '') }}>
                                                            Single
                                                        </option>
                                                        <option value="{{ \App\Enums\InventoryTypesEnum::BUNDLE->value }}" {{ (old('type') == 'bundle') ? 'selected' : (isset($inventory) && $inventory->type == 'bundle' ? 'selected' : '') }}>
                                                            Bundle (Coming Soon)
                                                        </option>
                                                        <option value="{{ \App\Enums\InventoryTypesEnum::ASSEMBLY->value }}" {{ (old('type') == 'single') ? 'assembly' : (isset($inventory) && $inventory->type == 'assembly' ? 'selected' : '') }}>
                                                            Assembly (Coming Soon)
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <label class="col-form-label-sm"> Category</label>
                                                <label class="col-form-label-sm float-end">
                                                    <a data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#newCategoryModal"><u class="opacity-7">+  Apply</u></a>
                                                </label>
                                                <input name="category" type="text"
                                                       class="form-control form-control-sm c-input  apply-category"
                                                       value="{{ isset($inventory) ?  $inventory?->category : "None" }}" readonly>
                                            </div>
                                        </div><div class="row mb-2">
                                            <div class="col-3">
                                                <label for="firstNameInput" class="col-form-label-sm">Brand / Manufacturer</label>
                                                <select class="form-control form-control-sm" name="brand_id">
                                                    <option value="">None</option>
                                                    @foreach($brands AS $brand)
                                                        <option value="{{ $brand->id }}" {{  isset($inventory) && ($inventory->brand_id == $brand->id) ? 'selected' : '' }}>{{ $brand->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-3">
                                                <label class="col-form-label-sm"> Vendor</label>
                                                <label class="col-form-label-sm float-end">
                                                    <a class="add" data-bs-toggle="modal" id="launchModalBtn" data-bs-target="#newVendorModal"><u class="opacity-7">+ Add New</u></a>
                                                </label>
                                                @php
                                                    $vendors = \App\Http\Services\Database\VendorService::build()->get();
                                                @endphp
                                                <select class="form-control form-control-sm" name="vendor_id">
                                                    <option {{ isset($inventory) && $inventory->vendor == null ? 'selected' : '' }} value="">None</option>
                                                    @foreach($vendors AS $vendor)
                                                        <option value="{{ $vendor->id }}" {{  isset($inventory) && ($inventory->vendor?->id == $vendor->id) ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    @php
                                        $image = isset($inventory) ? $inventory->image : null;
                                    @endphp
                                    <x-inventory-image :image="$image"></x-inventory-image>
                                </div>
                            </div>
                        <br>
                            <p class="text-sm mt-2 mb-2 text-capitalize font-weight-bolder">Inventory Details</p>
                            <div class="c-border-dashed-full">
                            <div class="d-flex align-items-end">
                                <fieldset class="d-flex align-items-start {{ isset($inventory) ? 'd-none' : '' }} w-lg-30" id="inventory_choice">
                                    <div class="form-check me-2 ps-3">
                                        <input class="c-radio-input cursor-pointer" name="inventory_type" type="radio" value="inventory_item" {{ isset($inventory) && $inventory?->inventory_type != 'inventory_item' ? '' : 'checked' }}>
                                        <label class="col-form-label-sm">Single Item</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="c-radio-input cursor-pointer cursor-pointer" name="inventory_type" type="radio" value="matrix_item" {{ isset($inventory) && $inventory?->inventory_type != 'inventory_item' ? 'checked' : '' }}>
                                        <label class="col-form-label-sm">Matrix Item (Coming Soon)</label>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="px-3">
                                <div id="inventory_item_section" class="{{ isset($inventory) && $inventory?->inventory_type != 'inventory_item' ? 'd-none' : '' }}">
                                    <div class="row mb-lg-2">
                                        <div class="col-xl-2 col-lg-2 col-md-2">
                                            <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">IDs</p>
                                            <label class="col-form-label-sm">UPC</label>
                                            <input type="text" class="form-control form-control-sm" name="upc_number"
                                                   value="{{ $item?->upc ?? '' }}" placeholder="UPC">
                                            <label class="col-form-label-sm">EAN</label>
                                            <input type="text" class="form-control form-control-sm" name="ean"
                                                   value="{{ $item?->ean ?? '' }}" placeholder="EAN">
                                            <label class="col-form-label-sm">SKU</label>
                                            <input type="text" class="form-control form-control-sm" name="sku"
                                                   value="{{ $item?->sku ?? '' }}" placeholder="SKU">
                                            <label class="col-form-label-sm">Manufacturer SKU</label>
                                            <input type="text" class="form-control form-control-sm" name="manufacturer_sku"
                                                   value="{{ $item?->manufacturer_sku ?? '' }}" placeholder="Manufacturer SKU">
                                        </div>
                                        <div class="col-5">
                                            <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Pricing</p>
                                            <div class="table-responsive">
                                                <table class="table align-items-center justify-content-center mb-0" id="pricing_table">
                                                    <thead class="bg-gradient-light">
                                                    <tr>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Name</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Retail Price</th>
                                                        @if(\App\Enums\BusinessTaxTypesEnum::INCLUSIVE->value === business_setting('tax_in_price'))
                                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder">Tax</th>
                                                        @endif
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">% Markup</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">% Margin</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($business_branches as $branch)
                                                        @php
                                                            $branch_inventory = $item?->branch_inventory->where('business_branch_id', $branch->id)->first();
                                                            $taxes = \App\Http\Services\Database\TaxService::query()->get(true, true);
                                                            $tax_amount = calculateTax($branch_inventory?->getOriginal('price'), $taxes,  isset($inventory) ? $inventory->tax_class : null) ?? 0.0;
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <span class="text-{{ $current_branch->branch_name == $branch->branch_name ? 'dark' : 'secondary'}} text-xs font-weight-bold">{{ ucwords($branch->branch_name) }}</span>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm lh-0 price_input" value="{{ formatNumber($branch_inventory?->price) }}" autocomplete="false">
                                                            </td>
                                                            @if(\App\Enums\BusinessTaxTypesEnum::INCLUSIVE->value === business_setting('tax_in_price'))
                                                                <td class="text-center">
                                                                    <span class="text-secondary text-xs font-weight-bold" id="inclusive_tax">
                                                                        {{  isset($inventory) && $inventory->taxable ? formatNumber($tax_amount) : '0.00' }}
                                                                    </span>
                                                                </td>
                                                            @endif
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm lh-0 markup_input" value="{{ $branch_inventory?->markup ?? 0.0 }}" autocomplete="false">
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="text-secondary text-xs font-weight-bold margin_input">{{ $branch_inventory?->margin ?? 0.0 }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Cost</p>
                                            <div class="table-responsive">
                                                <table class="table align-items-center justify-content-center mb-0">
                                                    <thead class="bg-gradient-light">
                                                    <tr>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Unit Cost</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Avg Cost</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <input type="number" step="0.01" min="0.0" class="form-control form-control-sm w-50" name="cost" id="cost_input" value="{{ $item?->cost ?? 0.0 }}">
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="text-secondary text-xs font-weight-bold avg_cost">${{ number_format($item?->avg_cost, 2) ?? 0.0 }}</span>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <p class="text-sm mt-2 mb-1 text-capitalize font-weight-bolder">Quantity</p>
                                            <div class="table-responsive">
                                                <table class="table align-items-center justify-content-center mb-0" id="quantity_table">
                                                    <thead class="bg-gradient-light">
                                                    <tr>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Shop Name</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Reorder Point</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder">Min Level</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">In Stock</th>
                                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Need</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($business_branches as $branch)
                                                        @php
                                                            $branch_inventory = $item?->branch_inventory->where('business_branch_id', $branch->id)->first();
                                                            $point = $branch_inventory?->point ?? 0;
                                                            $level = $branch_inventory?->level ?? 0;
                                                            $in_stock_quantity = $branch_inventory->in_stock_quantity ?? 0;
                                                            $needed = ($level > $in_stock_quantity) ? ($level - $in_stock_quantity) : 0
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <span class="text-{{ $current_branch->branch_name == $branch->branch_name ? 'dark' : 'secondary'}} text-xs font-weight-bold">{{ ucwords($branch->branch_name) }}</span>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="1" min="0" class="form-control form-control-sm lh-0 reorder_point_input" value="{{ $point }}" {{ $current_branch->main || ($current_branch->branch_name == $branch->branch_name) ? '' : 'readonly' }}>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="1" min="0" class="form-control form-control-sm lh-0 min_level_input" value="{{ $level }}" {{ $current_branch->main || $current_branch->branch_name == $branch->branch_name ? '' : 'readonly' }}>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="1" min="0" class="form-control form-control-sm lh-0 in_stock_input" value="{{ $in_stock_quantity }}" {{ $current_branch->main || $current_branch->branch_name == $branch->branch_name ? '' : 'readonly' }}>
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="text-secondary text-xs font-weight-bold needed_input">{{ $needed }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="matrix_item_section" class="{{ isset($inventory) && $inventory?->inventory_type != 'inventory_item' ? '' : 'd-none' }}">
                                    <div class="d-flex justify-content-start align-items-end">
                                        <div class="w-30">
                                            <label class="col-form-label-sm">Attribute</label> <label class="error d-none" id="attribute_input_error">* Special Characters not allowed</label>
                                            <input type="text" class="form-control form-control-sm" id="attribute_input">
                                        </div>
                                        <div class="d-block">
                                            <label class="col-form-label-sm"></label>
                                            <button type="button" onclick="addMatrixAttribute()" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add</span></button>
                                        </div>
                                    </div>
                                    <div id="attributes_values_section">
                                        @if(isset($inventory) && $inventory->inventory_type != 'inventory_item')
                                            @foreach(json_decode($inventory->matrix_attributes, true) as $key => $attribute )
                                                <div class="w-100" id="{{ str_replace(' ', '_', $key) }}_section">
                                                    <label class="col-form-label-sm">{{ ucwords(str_replace('_', ' ', $key)) }} Variants</label><span class="error d-none" id="{{ str_replace(' ', '_', $key) }}_input_error">* Special Characters not allowed</span>
                                                    <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
                                                        <a class="me-2" onclick="removeAttributeSection('{{ str_replace(' ', '_', $key) }}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                                                            <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                                                        </a>
                                                        <input type="text" class="form-control form-control-sm w-20 me-1" id="{{ str_replace(' ', '_', $key) }}_input">
                                                        <button type="button" onclick="addMatrixAttributeValues('{{ str_replace(' ', '_', $key) }}')" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add</span></button>
                                                        <div id="{{ str_replace(' ', '_', $key) }}_values_section" class="d-flex flex-wrap">
                                                            @foreach($attribute as $value)
                                                                <div class="d-flex justify-content-between align-items-center px-1 py-0 mx-2" style="border: 1px solid #d2d6da; border-radius: 2px" id="{{ str_replace(' ', '_', $key) }}_{{ str_replace(' ', '_', $value) }}">
                                                                    <span class="text-dark text-xs">{{ $value }}</span>
                                                                    <a onclick="removeAttributeValue('{{ str_replace(' ', '_', $key) }}', '{{ str_replace(' ', '_', $value) }}')" class="ms-2 px-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                                                                        <i class="fas fa-times text-xs text-secondary"></i>
                                                                    </a>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                   <div>
                                       <div class="table-responsive p-0">
                                           <table class="table align-items-center justify-content-center mb-0" id="matrix_table">
                                               <thead>
                                               <tr>
                                                   <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                                   <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Title</th>
                                                   @if(isset($inventory) && $inventory->inventory_type != 'inventory_item')
                                                       @foreach(json_decode($inventory->matrix_attributes, true) as $key => $attribute )
                                                           <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                               {{ str_replace('_', ' ', $key) }}
                                                           </th>
                                                       @endforeach
                                                   @endif
                                                   <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pricing</th>
                                                   <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Qty</th>
                                                   <th class="text-normal text-secondary text-xxs font-weight-bolder opacity-7">IDs</th>
                                               </tr>
                                               </thead>
                                               <tbody id="inventory-table-body">
                                               @if(isset($inventory) && $inventory->inventory_type != 'inventory_item')
                                                   @foreach($item as $singleItem)
                                                       @php
                                                              $branch_inventory =  $singleItem->branch_inventory->where('business_branch_id', $current_branch->id)->first();
                                                       @endphp
                                                       <tr class="data-row">
                                                           <input type="hidden" name="item_id" value="{{ $singleItem->id }}">
                                                           <td class="text-secondary text-xs font-weight-bolder">
                                                               <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0 remove-row"><i class="fa fa-minus text-xs"></i></button>
                                                               <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0 add-another-row"><i class="fa fa-plus text-xs"></i></button>
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder w-lg-10"  style="min-width: 150px">
                                                               {{ $inventory->name }}
                                                           </td>
                                                           @foreach(json_decode($inventory->matrix_attributes) as $key => $attribute )
                                                              @php
                                                                 $attr_val = $singleItem->item_attributes->where('attr_name', $key)->sortbyDesc('created_at')->first()?->attr_val;
                                                              @endphp
                                                               <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                                   <select class="form-control form-control-sm">
                                                                       @foreach($attribute as $attr)
                                                                           <option value="{{ str_replace(' ', '_', $attr) }}" {{ strtolower($attr) == strtolower($attr_val) ? 'selected' : '' }}>{{ ucfirst($attr) }}</option>
                                                                       @endforeach
                                                                   </select>
                                                               </td>
                                                           @endforeach
                                                           <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                               <input type="number" min="0" value="{{ $singleItem->purchase_price }}" class="form-control form-control-sm">
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                               <input type="number" min="0" value="{{ $singleItem->sale_price }}" class="form-control form-control-sm">
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                               <input type="number" min="0" value="{{ $branch_inventory->in_stock_quantity }}" class="form-control form-control-sm">
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                               <input type="number" min="0" value="{{ $branch_inventory->min_quantity }}" class="form-control form-control-sm">
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder">
                                                               <input type="text" value="{{ $singleItem->upc }}" class="form-control form-control-sm">
                                                           </td>
                                                           <td class="text-secondary text-xs font-weight-bolder">
                                                               <input type="text" value="{{ $singleItem->sku }}" class="form-control form-control-sm">
                                                           </td>
                                                       </tr>
                                                   @endforeach
                                               @else
                                                   <tr class="data-row">
                                                       <td class="text-secondary text-xs font-weight-bolder">
                                                           <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0 remove-row"><i class="fa fa-minus text-xs"></i></button>
                                                           <button type="button" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0 add-another-row"><i class="fa fa-plus text-xs"></i></button>
                                                       </td>
                                                       <td class="text-secondary text-xs font-weight-bolder w-lg-10"  style="min-width: 150px">
                                                           --
                                                       </td>

                                                       <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                                                           <div class="d-flex">
                                                               <div class="d-flex flex-column">
                                                                   <label class="col-form-label-sm me-2 mb-1">Default Price</label>
                                                                   <label class="col-form-label-sm me-2 mb-1">MSRP</label>
                                                                   <label class="col-form-label-sm me-2">Cost</label>
                                                               </div>
                                                               <div>
                                                                   <input type="number" min="0" name="qty-input" class="form-control form-control-sm w-40 mb-1 lh-0 td-input-min-width-65" value="0">
                                                                   <input type="number" min="0" name="qty-input" class="form-control form-control-sm w-40 mb-1 lh-0 td-input-min-width-65" value="0">
                                                                   <input type="number" min="0" name="qty-input" class="form-control form-control-sm w-40 lh-0 td-input-min-width-65" value="0">
                                                               </div>
                                                           </div>
                                                       </td>
                                                       <td class="text-secondary text-xs font-weight-bolder" style="min-width: 150px">
                                                           <div class="d-flex">
                                                               <div class="d-flex flex-column">
                                                                   <label class="col-form-label-sm me-2 mb-1">In Stock</label>
                                                                   <label class="col-form-label-sm me-2">Minimum</label>
                                                               </div>
                                                               <div>
                                                                   <input type="number" min="0" name="qty-input" class="form-control form-control-sm w-40 mb-1 lh-0 td-input-min-width-65" value="0">
                                                                   <input type="number" min="0" name="qty-input" class="form-control form-control-sm w-40 lh-0 td-input-min-width-65" value="0">
                                                               </div>
                                                           </div>
                                                       </td>
                                                       <td class="text-secondary text-xs font-weight-bolder" style="min-width: 150px">
                                                           <div class="d-flex">
                                                               <div class="d-flex">
                                                                   <div class="d-flex flex-column">
                                                                       <label class="col-form-label-sm me-2 mb-1">UPC</label>
                                                                       <label class="col-form-label-sm me-2 mb-1">EAN</label>
                                                                       <label class="col-form-label-sm me-2 mb-1">Serialized SKU</label>
                                                                       <label class="col-form-label-sm me-2">Manufacture SKU</label>
                                                                   </div>
                                                                   <div>
                                                                       <input type="text" min="0" class="form-control form-control-sm mb-1 lh-0 td-input-min-width-100">
                                                                       <input type="text" min="0" class="form-control form-control-sm mb-1 lh-0 td-input-min-width-100">
                                                                       <input type="text" min="0" class="form-control form-control-sm mb-1 lh-0 td-input-min-width-100">
                                                                       <input type="text" min="0" class="form-control form-control-sm lh-0 td-input-min-width-100">
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </td>
                                                   </tr>
                                               @endif
                                               </tbody>
                                           </table>
                                       </div>
                                   </div>
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="row">
                            <div class="col-12 mt-4 d-flex justify-content-end">
                                <a href="{{ route('inventory.index') }}" class="btn btn-sm bg-secondary text-white">Cancel</a>
                                <button type="button" onclick="submitForm()" class="btn btn-sm bg-dark text-white ms-2 click-once"> {{ isset($checkin) ? 'Update' : 'Save' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <x-add-category :inventory="$inventory ?? null"></x-add-category>
    <x-add-vendor></x-add-vendor>
    <script>
        $(document).ready(function() {
            $('#cost_input').on('change', function() {
                var cost = parseFloat($('#cost_input').val());
                $("#pricing_table tbody tr").each(function() {
                    var priceInput = $(this).closest('tr').find('.price_input');
                    var markupInput = $(this).closest('tr').find('.markup_input');
                    var marginInput = $(this).closest('tr').find('.margin_input');

                    var price = parseFloat(priceInput.val());
                    var markup = parseFloat(markupInput.val());
                    var margin = parseFloat(marginInput.text().trim());

                    price = cost * (1 + markup / 100);
                    margin = ((price - cost) / price) * 100;
                    priceInput.val(price.toFixed(2));
                    marginInput.text(margin.toFixed(2));
                });

            });

            $('.price_input').on('change', function() {
                var cost = parseFloat($('#cost_input').val());
                var priceInput = $(this).closest('tr').find('.price_input');
                var markupInput = $(this).closest('tr').find('.markup_input');
                var marginInput = $(this).closest('tr').find('.margin_input');

                var price = parseFloat(priceInput.val());
                var markup = parseFloat(markupInput.val());
                var margin = parseFloat(marginInput.text().trim());
                markup = ((price - cost) / cost) * 100;
                margin = ((price - cost) / price) * 100;
                markupInput.val(markup.toFixed(2));
                marginInput.text(margin.toFixed(2));
            });

            $('.markup_input').on('change', function() {
                var cost = parseFloat($('#cost_input').val());
                var priceInput = $(this).closest('tr').find('.price_input');
                var markupInput = $(this).closest('tr').find('.markup_input');
                var marginInput = $(this).closest('tr').find('.margin_input');

                var price = parseFloat(priceInput.val());
                var markup = parseFloat(markupInput.val());
                var margin = parseFloat(marginInput.text().trim());
                price = cost * (1 + markup / 100);
                margin = ((price - cost) / price) * 100;
                priceInput.val(price.toFixed(2));
                marginInput.text(margin.toFixed(2));
            });

            $('.reorder_point_input, .min_level_input, .in_stock_input').on('change', function() {
                var reorder_point_input = $(this).closest('tr').find('.reorder_point_input');
                var min_level_input = $(this).closest('tr').find('.min_level_input');
                var in_stock_input = $(this).closest('tr').find('.in_stock_input');
                var needed_input = $(this).closest('tr').find('.needed_input');

                var reorder_point = parseFloat(reorder_point_input.val());
                var min_level = parseFloat(min_level_input.val());
                var in_stock = parseFloat(in_stock_input.val());

                var needed = min_level - in_stock;
                needed = needed < 0 ? 0 : needed;
                needed_input.text(needed);
            });

            $('#upc-input').scannerDetection({
                timeBeforeScanTest: 200,
                avgTimeByChar: 100,
                endChar: [13], // Prevent default behavior for Enter key
                onComplete: function(barcode, qty) {
                    // Prevent default form submission if scanner appends Enter key
                    event.preventDefault();

                    // Your existing code to handle the barcode
                    $('#upc-input').val(barcode);
                    console.log(barcode);
                    // Do something with the barcode
                },
                onError: function(string, qty) {
                    // Handle the error
                }
            });

            // Prevent form submission on Enter keypress in the input field
            $('#upc-input').on('keypress', function(e) {
                if (e.keyCode == 13) {
                    e.preventDefault();
                    // Maybe trigger the onComplete function or other custom handling
                }
            });
        });

        function submitForm(){
            if ($("#inventory-form").valid()) {
                $("#inventory-form").submit();
            }
        }
        $('#item_name').blur(function (){
            var $name = $(this).val()
            $("#matrix_table tbody tr").each(function() {
                $(this).children("td:eq(1)").empty().append(`
                        <span class="text-xs">${$name}</span>
                `);
            });
        });
        $('body').on('click', '.add-another-row',  function (){
            var $closestRow = $(this).closest('tr');
            // Clone the closest <tr> element.
            var $clone = $closestRow.clone();
            // Append the cloned <tr> after the original <tr>.
            $closestRow.after($clone);
        });

        $('body').on('click', '.remove-row',  function (){
           $(this).closest('tr').remove();
        });

        function addMatrixAttribute(){
            let attribute_val = $('#attribute_input').val().trim().toLowerCase();
            if(validateSpecialCharacters(attribute_val)){
                $('#attribute_input_error').removeClass('d-none');
                return;
            }else{
                $('#attribute_input_error').addClass('d-none');
            }

            if(attribute_val === '') return;
            if(checkElementExist(attribute_val)) {
                $('#attribute_input').val('');
                return;
            }
            let position = $("#matrix_table th").length - 2;
            attribute = attribute_val.replaceAll(" ", "_");
            $('#matrix_table thead th:nth-child(' + position + ')').before(`<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">${attribute_val}</th>`);

            // Add new cells before the last 4 columns of each row
            $("#matrix_table tbody tr").each(function() {
                var cellsCount = $(this).children("td").length;
                var cellPosition = cellsCount - 2; // Adjusted to target the correct position before the last 4 columns

                $(this).children("td:nth-child(" + cellPosition + ")").before(`
                        <td class="text-secondary text-xs font-weight-bolder" style="min-width: 100px">
                            <select class="form-control form-control-sm w-100 border-right-corner discount_type" id="${attribute}_select_input"></select>
                        </td>
                `);
            });

            $('#attributes_values_section').append(`
                <div class="w-100" id="${attribute}_section">
                    <label class="col-form-label-sm">${ucfirst(attribute_val)} Variants</label><span class="error d-none text-xs" id="${attribute}_input_error">* Special Characters not allowed</span>
                    <div class="d-flex justify-content-start align-items-center px-2 py-0 checklist-row mb-1 border-secondary">
                        <a class="me-2" onclick="removeAttributeSection('${attribute}')" style="padding: 6px !important;" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                            <i id="checklist-action-danger" class="fas fa-times bn btn-sm btn-round text-xs text-secondary"></i>
                        </a>
                        <input type="text" class="form-control form-control-sm w-20 me-1" id="${attribute}_input">
                        <button type="button" onclick="addMatrixAttributeValues('${attribute}')" class="btn btn-sm bg-primary text-white p-2 py-1 text-end mb-1 rounded-0"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Add</span></button>
                        <div id="${attribute}_values_section" class="d-flex flex-wrap"></div>
                    </div>
                </div>
            `);

            $('#attribute_input').val('');
        }

        function checkElementExist(attribute){
            var checked = false;
            $('#matrix_table th').each(function() {
                if ($(this).text().trim() === attribute){
                    checked = true;
                    return true; // Break out of the loop
                }
            });
            return checked;
        }

        function validateSpecialCharacters(value){
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return specialChars.test(value);
        }

        function addMatrixAttributeValues(attribute){
            let attribute_val = $('#'+attribute+'_input').val().trim().toLowerCase();
            if(validateSpecialCharacters(attribute_val)){
                $('#'+attribute+'_input_error').removeClass('d-none');
                return;
            }else{
                $('#'+attribute+'_input_error').addClass('d-none');
            }
            if(attribute_val === '') return;
            $('#'+attribute+'_values_section').append(`
                <div class="d-flex justify-content-between align-items-center px-1 py-0 mx-2" style="border: 1px solid #d2d6da; border-radius: 2px" id="${attribute}_${attribute_val.replaceAll(" ", "_")}">
                    <span class="text-dark text-xs">${ucfirst(attribute_val)}</span>
                    <a onclick="removeAttributeValue('${attribute}', '${attribute_val.replaceAll(" ", "_")}')" class="ms-2 px-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                        <i class="fas fa-times text-xs text-secondary"></i>
                    </a>
                </div>
            `);

            var attributeColumnIndex = -1;
            $('#matrix_table th').each(function(index) {
                if ($(this).text().trim() === attribute.replaceAll("_", " ")) {
                    attributeColumnIndex = index;
                    return false; // Break out of the loop
                }
            });
            if (attributeColumnIndex !== -1) {
                $('#matrix_table tbody tr').each(function() {
                    var $td = $(this).find('td').eq(attributeColumnIndex); // Find the <td> in the correct column
                    var $select = $td.find('select'); // Find the <select> input within this <td>

                    // Append a new <option> to the <select>
                    if ($select.length) {
                        $select.append($('<option>',{
                            value: `${attribute_val}`,
                            text : `${ucfirst(attribute_val)}`
                        }));
                    }
                });
            }
            $('#'+attribute+'_input').val('')
        }

        function removeAttributeValue(attribute, val){
            $('#'+`${attribute}_${val}`).remove();
            var attributeColumnIndex = -1;
            $('#matrix_table th').each(function(index) {
                if ($(this).text().trim().replaceAll(" ", "_") === attribute) {
                    attributeColumnIndex = index;
                    return false; // Break out of the loop
                }
            });
            if (attributeColumnIndex !== -1) {
                $('#matrix_table tbody tr').each(function() {
                    var $td = $(this).find('td').eq(attributeColumnIndex); // Find the <td> in the correct column
                    var $select = $td.find('select'); // Find the <select> input within this <td>
                    if ($select.length) {
                        $select.find('option[value="' + val.replaceAll("_", " ") + '"]').remove(); // Remove <option> to the <select>
                    }
                });
            }
        }

        function removeAttributeSection(attribute){
            $('#'+attribute+'_section').remove();
            var attributeColumnIndex = -1;
            $('#matrix_table th').each(function(index) {
                if ($(this).text().trim().replaceAll(" ", "_") === attribute) {
                    attributeColumnIndex = index;
                    return false; // Break out of the loop
                }
            });
            if (attributeColumnIndex !== -1) {
                $('#matrix_table th').eq(attributeColumnIndex).remove();
                // Remove the rest of the cells in the 'Color' column
                $('#matrix_table tr').each(function() {
                    $(this).find('td').eq(attributeColumnIndex).remove();
                });
            }
        }

        function getQuantity(){
            var quantityData = {};

            $("#quantity_table tbody tr").each(function() {
                var row = $(this);
                var shopName = row.find("td:first-child span").text().trim().toLowerCase();
                var point = parseFloat(row.find("td:nth-child(2) input").val());
                var level = parseFloat(row.find("td:nth-child(3) input").val());
                var in_stock = parseFloat(row.find("td:nth-child(4) input").val());

                quantityData[shopName] = {
                    point: point,
                    level: level,
                    in_stock: in_stock,
                };
            });
            console.log(quantityData);
            return JSON.stringify(quantityData);
        }

        function getPricing(){
            var tableData = {};

            $("#pricing_table tbody tr").each(function() {
                var row = $(this);
                var shopName = row.find("td:first-child span").text().trim().toLowerCase();
                var price = parseFloat(row.find("td:nth-child(2) input").val());
                var markup = parseFloat(row.find("td:nth-child(3) input").val());
                var margin = parseFloat(row.find("td:nth-child(4) span").text());

                tableData[shopName] = {
                    price: price,
                    markup: markup,
                    margin: margin
                };
            });
            return JSON.stringify(tableData);
        }

        function getMatrixData(){
            var matrix = {};
            var data = [];
            var headers = [];
            $("#matrix_table thead th").each(function(index, item) {
                headers[index] = $(item).text().trim().toLowerCase().replaceAll(" ", '_');
            });

            // Iterate over each row in the table body.
            $("#matrix_table tbody tr").each(function() {
                var row = {};
                var item_id = $(this).find('input[type="hidden"][name="item_id"]').val();
                row['id'] = item_id == undefined ? '' : parseInt(item_id);
                // Iterate over each cell in the row.
                $(this).find('td').each(function(index) {
                    var cell = $(this);
                    // Check if the cell contains an input or select.
                    if (cell.find('input').length > 0) {
                        // If it's an input, get the value.
                        row[headers[index]] = cell.find('input').val()?.trim();
                    } else if (cell.find('select').length > 0) {
                        // If it's a select, get the selected option's value.
                        row[headers[index]] = cell.find('select').val()?.trim();
                    } else {
                        // If no special input or select, just grab the cell text.
                        row[headers[index]] = cell.text()?.trim();
                    }
                });
                // Add this row to the main data array.
                data.push(row);
            });

            matrix['attributes'] = getAttributes();
            matrix['data'] = data;

            return JSON.stringify(matrix);
        }

        function getAttributes() {
            var data = {};
            var attributes = []; // Array to store label texts.
            // Select all <label> elements inside child <div> elements of the parent <div>.
            $("#attributes_values_section > div > label").each(function() {
                // Get the text of the current <label> and add it to the array.
                var lastSpaceIndex = $(this).text().lastIndexOf(' ');
                var labelText = $(this).text().substring(0, lastSpaceIndex).replaceAll(" ", "_").toLowerCase();
                attributes.push(labelText);
            });
            $.each(attributes, function(index, value) {
                var attribute_values = [];
                $(`#${value.replaceAll(" ", "_")}_values_section > div > span`).each(function() {
                    var attribute_value = $(this).text()?.toLowerCase();
                    attribute_values.push(attribute_value);
                });
                data[value] = attribute_values;
            });
            return data;
        }

        $("#inventory_choice input[name='inventory_type']").on('change', function () {
            let inventory_type_val = $("#inventory_choice input[name='inventory_type']:checked").val();
            switch (inventory_type_val) {
                case "inventory_item":
                    $('#inventory_item_section').removeClass('d-none');
                    $('#matrix_item_section').addClass('d-none');
                    break;
                case "matrix_item":
                    $('#inventory_item_section').addClass('d-none');
                    $('#matrix_item_section').removeClass('d-none');
                    break;
            }
        });

        // imgInp.onchange = evt => {
        //     const [file] = imgInp.files
        //     if (file) {
        //         imgInp_preview.src = URL.createObjectURL(file)
        //     }
        // }

        $('#other_input').on('change', function () {
            if ($(this).is(':checked')) {
                $('#other_section').removeClass('d-none');
            } else {
                $('#other_section').addClass('d-none');
            }
        });
        $('#serialized_sku').on('change', function () {
            if ($('#serialized_sku').is(':checked')) {
                $('#serialized_sku_input').prop('disabled', true);
            }else {
                $('#serialized_sku_input').prop('disabled', false);
            }
        });

        $('#taxable').on('change', function () {
            if ($('#taxable').is(':checked')) {
                $('#taxclass').prop('disabled', false);
                $('#inclusive_tax').text('{{ formatNumber($tax_amount) }}');
            }else {
                $('#taxclass').prop('disabled', true);
                $('#inclusive_tax').text('0.00');
            }
        });

        jQuery.validator.addMethod("special_char",function(value,element,param)
        {
            if(this.optional(element))
            {//This is not a 'required' element and the input is empty
                return true;
            }
            const specialChars = /[`!@#$%^&*()+=\[\]{};':"\\|,.<>\/?~]/;
            return !specialChars.test(value);
        },"Special Characters not allowed");

        $('form[id="inventory-form"]').validate({
            rules: {
                name: { required: true },
                attribute_values: { special_char: true },
                serial: { special_char: true },
                category_id: { required: true },
                brand: { required: true },
                item_type: { required: true },
                condition: { required: true },
                upc: { required: true, digits: true },
                in_stock_quantity: { digits: true },
                min_quantity: { digits: true },
                purchase_price: { number: true },
                sale_price: { number: true }
            }
        });

        $("form").submit(function() {
            var $matrix_data = $("<input/>", {
                type: 'hidden',
                name: 'matrix_data',
                value: getMatrixData()
            });
            var $pricing = $("<input/>", {
                type: 'hidden',
                name: 'pricing',
                value: getPricing()
            });
            var $quantity = $("<input/>", {
                type: 'hidden',
                name: 'quantities',
                value: getQuantity()
            });
            $(this).append($matrix_data);
            $(this).append($pricing);
            $(this).append($quantity);
            this.submit();
        });

    </script>
@endsection
