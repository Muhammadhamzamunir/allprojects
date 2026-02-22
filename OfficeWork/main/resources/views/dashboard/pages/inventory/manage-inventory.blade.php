@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>Inventory</b></li>
@endsection
@section('page-content')
    <div class="min-height-full-body">
        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('inventory.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Search Inventory
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-search text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('inventory.create') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Add Inventory
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-plus text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" id="importInventoryAction">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Import Inventory
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-file-import text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('settings.inventory-category.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Categories
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-sitemap text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('transfer.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Transfer Inventory
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-exchange-alt text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('inventory.need_to_order') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Need to Order
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('purchase-order.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Purchase Orders
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('special-order.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Special Orders
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('brands.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Brands
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('vendor.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Vendors
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('services.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Services
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-4 {{ app('branch')->main ? '' : 'd-none' }}">
                        <div class="card cursor-pointer" onclick="javascript:window.location = '{{ route('after-sale.index') }}';">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="numbers">
                                            <h6 class="font-weight-bolder mb-0">
                                                Post Sales Actions
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-dolly-flatbed text-lg opacity-10" aria-hidden="true"></i>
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
    <div class="modal fade" id="importInventoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="position-relative">
                        <button type="button" class="close position-absolute" style="right: 0" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="text-dark font-weight-bolder">Import Inventory in Bulk</h4>
                        <form id="inventory-import-form" name="inventory-import-form" action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="col-lg-12 py-3">
                                <label for="users">Upload Excel Sheet</label>
                                <input type="file" class="form-control" style="padding: 3px;" accept=".xls,.xlsx" name="inventory" required />
                                <small class="error text-xs" id="import-error"></small>
                            </div>
                            <div class="text-end">
                                <button type="button" id="btn-submit" class="btn btn-sm btn-success" name="upload">
                                    <i class="fas fa-upload" style="font-size: 12px"></i> upload
                                </button>
                            </div>
                        </form>
                        <form action="{{ route('download.sample') }}" method="get"> @csrf
                            <button type="submit" id="importInventoryAction" class="btn btn-sm btn-primary"><i class="fas fa-download"></i> <u class="opacity-7">Download Sample Sheet</u></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $('#importInventoryAction').on('click', function (){
            $('#importInventoryModal').modal('show');
        });

        $('#btn-submit').on('click', function (){
            if($("#inventory-import-form").valid()){
                var form = document.forms.namedItem("inventory-import-form");
                var formData = new FormData(form);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('inventory.upload') }}',
                    processData: false,
                    contentType: false,
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    beforeSend: function(){
                        $('#btn-submit').empty().html(`Uploading
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                        `);
                    },
                    success: function (xhr) {
                        showSuccess();
                        $('#importInventoryModal').modal('hide');
                        $('#import-error').addClass('d-none');
                        location.reload();
                    },
                    error: function (xhr){
                        showError();
                        // $('#import-error').text(xhr.responseJSON.message)
                        $('#btn-submit').empty().html(`
                            <i class="fas fa-upload" style="font-size: 12px"></i> upload
                        `);
                    }
                });
            }
        });
    </script>
@endsection

