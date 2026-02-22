@extends('dashboard.main')
@section('page-action')
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('inventory.manage') }}';"><b>Manage</b></li>
    <li class="breadcrumb-item text-sm cursor-pointer" aria-current="page" onclick="javascript:window.location='{{ route('settings.inventory-category.index') }}';"><b>Categories</b></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><b>All</b></li>
@endsection
@section('page-content')
    <!-- categories-inventory-component-->
    <div class="card min-height-full-body">
        <div class="card-body px-0 pt-0 pb-2">
            <div class="row m-4">
                <div class="col-12 text-end">
                    <a href="{{ route('settings.inventory-category.create') }}" class="btn btn-sm bg-gradient-primary text-white text-end mb-1"><i class="fa fa-plus text-xs"></i><span class="ms-1">New Category</span></a>
                </div>
            </div>
            <div class="row m-4">
                <div class="col-12">
                    @foreach($categories as $category)
                        <x-inventory-category :category="$category"></x-inventory-category>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    <script>
    </script>
    <!-- end-categories-inventory-component-->
@endsection
