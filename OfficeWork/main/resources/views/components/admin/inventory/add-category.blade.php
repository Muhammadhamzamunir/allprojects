@php
    $categories = \App\Http\Services\Database\InventoryCategoryService::build()->get();
     $inventory_categories = isset($inventory) ? $inventory?->categories : collect([]);
    $parent = $inventory_categories->first();
//    dd($inventoryCategories->first());
@endphp
<div class="modal fade" id="newCategoryModal" tabindex="-1" role="dialog" aria-labelledby="newItemModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <h6 class="ms-2 modal-title font-weight-bolder">Select Category</h6>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="row">
                    <div class="col-12 px-4">
                        <label class="col-form-label-sm"> Selected: <span class="text-xs" id="selected-text">{{ isset($inventory) ? $inventory->category : 'None' }}</span></label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 px-4" id="categories-section">
                        <div class="d-flex justify-content-between align-items-center px-2 py-0 category-row mb-1">
                            <div class="form-group m-0 w-100">
                                <select class="form-control form-control-sm border-right-corner" onchange="addSubcategory(this, false)" style="line-height: 1.0rem !important;">
                                    <option value="" disabled="" selected="">Choose Category</option>
                                    @foreach($categories AS $category)
                                        @php
                                            $count = $category->children->count();
                                        @endphp
                                        <option value="{{ $category->id }}|{{ $category->name }}|{{$count}}" {{ $parent?->id == $category->id ? 'selected' : '' }}>{{ $category->name }} @if($count > 0) ({{ $count }}) @endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <a class="ms-2" style="padding: 6px !important;">
                                <i class="fas fa-circle text-xs text-secondary" aria-hidden="true"></i>
                            </a>
                        </div>
                        @foreach($inventory_categories as $key => $inventoryCategory)
                            @continue($key == 0)
                            <div class="d-flex justify-content-between align-items-center px-2 py-0 category-row mb-1">
                                <div class="form-group m-0 w-100">
                                    <select class="form-control form-control-sm border-right-corner" onchange="addSubcategory(this, false)" style="line-height: 1.0rem !important;">
                                        <option value="" disabled="" selected="">Choose Category</option>
                                        @foreach($parent->children AS $category)
                                            @php
                                                $count = $category->children->count();
                                            @endphp
                                            <option value="{{ $category->id }}|{{ $category->name }}|{{$count}}" {{ $inventoryCategory?->id == $category->id ? 'selected' : '' }}>{{ $category->name }} @if($count > 0) ({{ $count }}) @endif</option>
                                        @endforeach
                                    </select>
                                </div>
                                <a onclick="removeSubcategory(this)" class="ms-2" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                                    <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                                </a>
                            </div>
                            @php $parent = $inventoryCategory @endphp
                        @endforeach
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 px-5 text-end">
                        <button type="button" onclick="applyCategory()" id="applyButton" class="btn btn-sm bg-gradient-primary text-white p-2 py-1 text-end mb- disabled"><i class="fa fa-plus text-xs"></i><span class="text-xxs ms-1">Apply</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
   function addSubcategory(element, isChild=false){
       let [id, name, count] = element.value.split('|');
       let closestCategoryRow = $(element).closest('.category-row');
       closestCategoryRow.nextAll('.category-row').remove();
       selectedCategories();
       if (parseInt(count) > 0){
           getSubcategoriesAjax(id).then(function (data) {
               // Use the retrieved data here
               let options = '<option value="" disabled="" selected="">Choose Subcategory</option>';
               $.each(data, function(key, val) {
                   options += `<option value="${val.id}|${val.name}|${val.count}">${val.name} ${val.count > 0 ? '('+val.count+')' : ''}</option>`;
               });
               // Create new subcategory section and append it after the closest category row
               let subCategoryHtml = `
                <div class="d-flex justify-content-between align-items-center px-2 py-0 category-row mb-1 text-danger">
                    <div class="form-group m-0 w-100">
                        <select class="form-control form-control-sm border-right-corner" onchange="addSubcategory(this, true)" style="line-height: 1.0rem !important;">
                            ${options}
                        </select>
                    </div>
                    <a onclick="removeSubcategory(this)" class="ms-2" style="padding: 6px !important;" data-toggle="tooltip" data-placement="top" title="Remove">
                        <i class="fas fa-minus-circle text-xs text-secondary" aria-hidden="true"></i>
                    </a>
                </div>
            `;
               closestCategoryRow.after(subCategoryHtml);
           }).catch(function (error) {
               // Handle errors here
               console.error("Error:", error);
           });
       }

   }
   function selectedCategories(){
       let selectedText = '';
       $('#categories-section select').each(function () {
           if (this.value) {
               let name = this.value.split('|')[1];
               selectedText += selectedText ? ' / ' + ucfirst(name) : ucfirst(name);
           }
       });
       if (selectedText === ""){
           $('#applyButton').addClass('disabled');
           $('#selected-text').text("None");
       }else{
           $('#selected-text').text(selectedText);
           $('#applyButton').removeClass('disabled');
       }
   }

   function getSubcategoriesAjax(id){
       return new Promise(function (resolve, reject) {
           $.ajax({
               type: 'GET',
               url: `{{ route('settings.inventory-category.index') }}/${id}`,
               headers: {
                   'X-CSRF-TOKEN': '{{ csrf_token() }}'
               },
               success: function (res) {
                   resolve(res.data);
               },
               error: function (){
                   showError();
                   reject("Error occurred during the AJAX request.");
               }
           });
       });

   }

   function removeSubcategory(element){
       let closestCategoryRow = $(element).closest('.category-row');
       closestCategoryRow.prev('.category-row').find('select').val('');
       closestCategoryRow.nextAll('.category-row').remove();
       closestCategoryRow.remove();
       selectedCategories();
   }

   function applyCategory(){
       let text = $('#selected-text').text().trim();
        $('.apply-category').val(text);
       $('#newCategoryModal').modal('hide');
   }
</script>
