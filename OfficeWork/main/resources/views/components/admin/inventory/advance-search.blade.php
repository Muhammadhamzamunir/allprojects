@php
    $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
    $categories = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
    $brands = \App\Http\Services\Database\BrandService::query()->get();
    $vendors = \App\Http\Services\Database\VendorService::build()->get();
@endphp
<form name="advanced-filter-form">
        <div class="w-100 d-flex align-items-center flex-wrap filter-panel position-relative">
            <!-- Dropdowns and Buttons -->
            <div class="px-2 text-start">
                <label for="branch">Branch</label>
                <select class="form-control form-control-sm" name="branch" autocomplete="false">
                    @foreach($business_branches as $branch)
                        <option value="{{ $branch->id }}" {{ $branch->id == app('branch')->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="px-2 text-start">
                <label for="category">Category</label>
                <label class="col-form-label-sm float-end">
                    <a id="applyCategory"><u class="opacity-7">+  Apply</u></a>
                </label>
                <input name="category" type="text"
                       class="form-control form-control-sm apply-category" autocomplete="false">
            </div>
            <x-add-category :inventory="null"></x-add-category>

            <div class="px-2 text-start">
                <label for="brand">Brand</label>
                <select class="form-control form-control-sm" name="brand_id" autocomplete="false">
                    <option value="" selected>All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="px-2 text-start">
                <label for="vendor">Vendor</label>
                <select class="form-control form-control-sm" name="vendor" autocomplete="false">
                    <option value="" selected>All Vendors</option>
                    @foreach($vendors AS $vendor)
                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="px-2 text-start">
                <label for="item_type">Item Type</label>
                <select class="form-control form-control-sm" name="item_type" autocomplete="false">
                    <option value="" selected>All Item Types</option>
                    <option value="{{ \App\Enums\InventoryTypesEnum::SINGLE->value }}">
                        Single
                    </option>
                    <option value="{{ \App\Enums\InventoryTypesEnum::BUNDLE->value }}">
                        Bundle
                    </option>
                    <option value="{{ \App\Enums\InventoryTypesEnum::ASSEMBLY->value }}">
                        Assembly
                    </option>
                </select>
            </div>
            <div class="px-2 text-start">
                <label for="status">Status</label>
                <select class="form-control form-control-sm" name="status" autocomplete="false">
                    <option value="" selected>All</option>
                    <option value="{{ \App\Enums\InventoryStatusEnum::IN_STOCK->value }}">
                        In Stock
                    </option>
                    <option value="{{ \App\Enums\InventoryStatusEnum::LOW_STOCK->value }}">
                        Low Stock
                    </option>
                    <option value="{{ \App\Enums\InventoryStatusEnum::OUT_OF_STOCK->value }}">
                        Out of Stock
                    </option>
                </select>
            </div>

            <div class="px-2 text-start">
                <label for="sku">SKU</label>
                <input class="form-control form-control-sm" type="text" name="sku" placeholder="SKU" autocomplete="false">
            </div>
            <div class="px-2 text-start">
                <label for="status">Serialized Type</label>
                <select class="form-control form-control-sm" name="serialized" autocomplete="false">
                    <option value="" selected>All</option>
                    <option value="1">
                        Serialized
                    </option>
                    <option value="0">
                        Non-Serialized
                    </option>
                </select>
            </div>
            <div class="position-absolute top-0 right-0">
                <button type="button" onclick="resetForm()" class="close" aria-label="Close">
                    <i class="fas fa-redo"></i>
                </button>
            </div>
        </div>
    </div>
</form>
<script>
    $('#applyCategory').on('click', function (){
        $('#newCategoryModal').modal('show');
    });

    function resetForm() {
        document.getElementsByName('advanced-filter-form')[0].reset();
        search();
    }
</script>
