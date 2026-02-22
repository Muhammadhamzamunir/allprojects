@extends('dashboard.main')
@section('page-action', 'Create')
@section('page-title', 'Utilities')
@section('page-content')
    <div class="row justify-content-around">
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    @php
                        $action = (isset($utility) && get_class($utility) == 'App\Models\Admin\Service') ? route('services.update', ['service' => $utility->id]) : route('services.store');
                    @endphp

                    <form class="user" method="post" action="{{ $action }}">
                        @csrf
                        @if(isset($utility))
                            @method('PATCH')
                        @endif
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="text" class="form-control form-control-user"
                                       name="name" required
                                       value="{{ (isset($utility) && get_class($utility) == 'App\Models\Admin\Service') ? $utility->name : ''}}"
                                       placeholder="Service">
                            </div>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    {{ (isset($utility) && get_class($utility) == 'App\Models\Admin\Service') ? 'Update' : 'Create' }}
                                    Service
                                </button>
                            </div>
                        </div>
                    </form>
                    <h6>Services</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0">
                            @if(count($services) != 0)
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Services</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ">Action</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($services as $key => $service)
                                <tr>
                                    <td class="text-center">
                                        <div class="px-2">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">{{$key + 1}}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="px-2">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">{{ $service->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center d-flex justify-content-around">
                                        <form
                                            action="{{ route('utilities.edit', ['utility' => 'Service', 'id' => $service->id]) }}"
                                            method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-link text-secondary mb-0">
                                                <i class="fa fa-pencil text-xs"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('services.destroy', $service->id) }}"
                                              method="post">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-link text-danger mb-0">
                                                <i class="fa fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @else
                                <div class="text-center">
                                    <p>No Service</p>
                                </div>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    @php
                        $action = (isset($utility) && get_class($utility) == 'App\Models\Admin\Category') ? route('categories.update', ['category' => $utility->id]) : route('categories.store');
                    @endphp

                    <form class="user" method="post" action="{{ $action }}">
                        @csrf
                        @if(isset($utility))
                            @method('PATCH')
                        @endif
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="text" class="form-control form-control-user"
                                       name="name" required
                                       value="{{ (isset($utility) && get_class($utility) == 'App\Models\Admin\Category') ? $utility->name : ''}}"
                                       placeholder="Category">
                            </div>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    {{ (isset($utility) && get_class($utility) == 'App\Models\Admin\Category') ? 'Update' : 'Create' }}
                                    Category
                                </button>
                            </div>
                        </div>
                    </form>
                    <h6>Categories</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center justify-content-center mb-0">
                            @if(count($categories) != 0)
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Categories</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ">Action</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $key => $category)
                                <tr>
                                    <td class="text-center">
                                        <div class="px-2">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">{{$key + 1}}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="px-2">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">{{ $category->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center d-flex justify-content-around">
                                        <form
                                            action="{{ route('utilities.edit', ['utility' => 'Category', 'id' => $category->id]) }}"
                                            method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-link text-secondary mb-0">
                                                <i class="fa fa-pencil text-xs"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="post">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-link text-danger mb-0">
                                                <i class="fa fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @else
                                <div class="text-center">
                                    <p>No Category</p>
                                </div>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
