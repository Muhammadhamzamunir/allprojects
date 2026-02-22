@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"
        onclick="javascript:window.location='{{ route('inventory.index') }}';"><b>Inventory</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page"
        onclick="javascript:window.location='{{ route('transfer.index') }}';"><b>Transfer</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
        <b>{{ isset($transfer) ? 'Edit' : 'Add' }}</b></li>
@endsection
@section('page-content')
    <div class="row min-height-full-body">
        @php
            $business_branches = \App\Http\Services\Database\BusinessBranchService::build()->getCurrentBusinessBranches();
            $current_branch = app('branch');
            $items = null;
            $inventory_items = null;

            if(isset($transfer)){
               $items =  json_decode($transfer->inventory);
                 $inventory_items = collect($items)->map(function ($item){
                return \App\Http\Services\Database\InventoryItemService::query()->find($item->item_id);
            });
            }
        @endphp
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="input-group">
                                <span class="input-group-text text-body"><i class="fas fa-search"
                                                                            aria-hidden="true"></i></span>
                                <input id="search" type="text" class="form-control form-control-sm"
                                       placeholder="Type here..." data-bs-toggle="modal"
                                       data-bs-target="#searchInventoryModal">
                            </div>
                        </div>
                        <div class="col-lg-1 text-bold">OR</div>
                        <div class="col-lg-3">
                            <a type="button" class="btn btn-sm bg-gradient-primary w-100" data-bs-toggle="modal"
                               data-bs-target="#addItem"><i class="fa fa-plus text-xs"></i> Add Manually</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0" id="inventory-table">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">#</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder">Item</th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Type
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">
                                    Status
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">Qty
                                </th>
                                <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">
                                    Actions
                                </th>
                            </tr>
                            </thead>
                            <tbody id="inventory-table-body">
                            @if(isset($inventory_items))
                                @foreach($inventory_items as $key => $item)
                                    @php
                                        $branch_inventory = $item->branch_inventory->where('business_branch_id',app('branch')->id)->first()
                                    @endphp
                                    <tr class="data-row">
                                        <input type="hidden" value="{{ $item->id }}" name="item_id">
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ $key+1 }}
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ $item->inventory->name }}
                                            @foreach( $item->item_attributes as $attr)
                                                {{ $attr->attr_val }}
                                            @endforeach
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            {{ $item->inventory->type }}
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder">
                                            @php
                                                $text_color = 'success';
                                                switch ($branch_inventory?->status){
                                                    case 'Out of Stock':
                                                        $text_color = 'danger';
                                                        break;
                                                    case 'Need to Order':
                                                        $text_color = 'warning';
                                                        break;
                                                }
                                            @endphp
                                            <span class="text-xs font-weight-bolder">
                                                    <span
                                                        class="text-xxs font-weight-bolder text-{{ $text_color }}">{{ $branch_inventory?->status }}</span>
                                                </span>
                                        </td>
                                        <td class="text-secondary text-xs font-weight-bolder"
                                            style="width: 10% !important;">
                                            <input type="number" min="1" name="qty-input"
                                                   class="form-control form-control-sm qty-input"
                                                   value="{{ $items[$key]->qty }}">
                                        </td>
                                        <td>
                                            <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#"
                                               role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v text-xs"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink"
                                                 style="min-width: 0px !important;">

                                                <a class="dropdown-item row-remove-btn {{ $transfer->business_branch_id ==  app('branch')?->id ? '' : 'disabled' }}"
                                                   style="padding: 6px !important;">
                                                    <button data-toggle="tooltip" data-placement="top" title="Remove"
                                                            class="btn btn-link text-danger text-gradient px-3 mb-0 pb-0">
                                                        <i class="fa fa-trash text-xs" aria-hidden="true"></i>
                                                        <span class="ms-1">Remove</span>
                                                    </button>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr id="table-empty-notice-input">
                                    <td colspan="9" class="text-center">
                                        <div class="text-uppercase text-secondary text-xs font-weight-bolder">No Data
                                            Available
                                        </div>
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <div class="row mx-2">
                        <div class="col-3 text-secondary text-xs font-weight-bolder text-start">
                            <label class="col-form-label-sm">Stock Transferred From</label>
                            <select class="form-control form-control-sm" name="from">
                                @foreach($business_branches as $branch)
                                    <option
                                        value="{{ $branch->uid }}" {{ $branch->id == (isset($transfer) ? $transfer->from : app('branch')->uid) ? 'selected' : '' }}>{{ucfirst($branch->branch_name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3 text-secondary text-xs font-weight-bolder text-start">
                            <label class="col-form-label-sm">Stock Transferred To</label>
                            <select class="form-control form-control-sm" name="to">
                                @foreach($business_branches as $branch)
                                    <option
                                        value="{{ $branch->uid }}" {{ $branch->id == (isset($transfer) ? $transfer->to : '') ? 'selected' : '' }}>{{ ucfirst($branch->branch_name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="d-flex justify-content-end w-lg-90 w-sm-100">
                        <a href="{{ route('transfer.index') }}" data-toggle="tooltip" data-placement="top" title="Edit"
                           class="btn btn-sm btn-secondary bg-secondary d-flex align-items-center">
                            <span class="ms-1">Cancel</span>
                        </a>
                        <button onclick="transferInventory()" data-toggle="tooltip" data-placement="top" title="Edit" class="btn btn-sm btn-success bg-success ms-2 @if(isset($transfer) && $transfer->status == 'received') disabled @endif">
                            <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                            <span class="ms-1">Save</span>
                        </button>
                        @if(isset($transfer))
                            <div class="dropup show ms-2" id="more-action-dropdown">
                                <button class="btn bg-gradient-faded-primary text-white" href="#" role="button"
                                        id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                    <span class="ms-1">More Actions... </span>
                                    <i class="fas fa-caret-down text-xs"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <span class="dropdown-item font-weight-bolder text-xs mb-1">Save and ..</span>
                                    @if(($transfer->business_branch_id ==  app('branch')?->id))
                                        <a href="{{ route('transfer.edit', $transfer).'?status=received' }}"
                                           class="dropdown-item click-once {{ $transfer->status == 'in transit' ? '' : 'disabled' }}">
                                            <i class="far fa-check-circle text-xs text-dark"></i>
                                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Mark as Received</span>
                                        </a>
                                    @else
                                        <a href="{{ route('transfer.edit', $transfer).'?status=approve' }}"
                                           class="dropdown-item click-once {{ $transfer->status == 'pending approval' ? '' : 'disabled' }}">
                                            <i class="far fa-check-circle text-xs text-dark"></i>
                                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Approve</span>
                                        </a>
                                        <a href="{{ route('transfer.edit', $transfer).'?status=reject' }}"
                                           class="dropdown-item click-once {{ $transfer->status == 'pending approval' ? '' : 'disabled' }}">
                                            <i class="fas fa-times text-xs text-dark"></i>
                                            <span class="ms-1 font-weight-bolder text-xs text-secondary">Reject</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-search-inventory></x-search-inventory>
    <x-search-service></x-search-service>
    <x-add-service-inventory></x-add-service-inventory>
    <x-add-item-inventory></x-add-item-inventory>
    <script type="text/javascript">
        function rowNumber() {
            let count = 1;
            $("#inventory-table-body tr").each(function () {
                if ($(this).hasClass('data-row')) {
                    count++;
                }
            });
            return count;
        }

        $("#inventory-table").on("click", ".row-remove-btn", function () {
            $(this).closest("tr").next("tr").remove();
            $(this).closest("tr").remove();
            updateRowNumber();
            calculateTotal();
        });

        function appendData(data) {
            console.log(data);
            $('#table-empty-notice-input').addClass('d-none');
            $('#total-section').removeClass('d-none');
            $("#inventory-table-body").append(`
                    <tr class="data-row">
                        <input type="hidden" value="${data.id}" name="item_id">
                        <td class="text-secondary text-xs font-weight-bolder">
                           ${rowNumber()}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                           ${data.name} <br>
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            ${data.type}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder">
                            ${data.status}
                        </td>
                        <td class="text-secondary text-xs font-weight-bolder" style="width: 10% !important;">
                            <input type="number" min="1" max="${data.qty}" name="qty-input" class="form-control form-control-sm qty-input" value="1">
                        </td>
                        <td>
                           <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v text-xs"></i>
                           </a>
                           <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">

                                <a class="dropdown-item row-remove-btn" style="padding: 6px !important;">
                                    <button data-toggle="tooltip" data-placement="top" title="Remove" class="btn btn-link text-danger text-gradient px-3 mb-0 pb-0">
                                        <i class="fa fa-trash text-xs" aria-hidden="true"></i>
                                        <span class="ms-1">Remove</span>
                                    </button>
                                </a>

                           </div>
                       </td>
                    </tr>
`);
        }

        function inventoryData() {
            var items = [];
            var data = {};
            $("#inventory-table-body tr").each(function () {
                if ($(this).hasClass('data-row')) {
                    $itemData = $(this).find("td:eq(1)").text().trim().split("\n");
                    items.push({
                        'item_id': $(this).closest('tr').find("input[name='item_id']").val(),
                        'qty': $(this).closest('tr').find("input[name='qty-input']").val(),
                    });
                }
            });
            return items;
        }

        function calculateTotal() {
        }

        function transferInventory() {
            var formData = new FormData();
            formData.append('transfer_id', '{{ isset($transfer) ? $transfer->id : '' }}');
            formData.append('items', JSON.stringify(inventoryData()));
            formData.append('from', $("select[name='from']").val());
            formData.append('to', $("select[name='to']").val());
            $.ajax({
                type: 'POST',
                url: '{{ route('transfer.store') }}',
                contentType: false,
                processData: false,
                data: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function () {
                    showSuccess();
                    window.location = '{{ route('transfer.index') }}'
                    $("#submit-btn").html("Update");
                },
                error: function () {
                    showError();
                }
            });
        }
    </script>
@endsection
