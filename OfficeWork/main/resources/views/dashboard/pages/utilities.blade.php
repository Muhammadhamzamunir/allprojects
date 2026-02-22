@extends('dashboard.layouts.root')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-xl-12 col-lg-12 col-md-8">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card shadow mb-4 m-lg-5">
                                    <div class="card-header py-3">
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
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered" width="100%" cellspacing="0">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Services</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($services as $key => $service)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $service->name }}</td>
                                                        <td class="text-center d-flex justify-content-around">
                                                            <form
                                                                action="{{ route('utilities.edit', ['utility' => 'Service', 'id' => $service->id]) }}"
                                                                method="post">
                                                                @csrf
                                                                <button type="submit"
                                                                        class="btn btn-info btn-circle btn-sm">
                                                                    <i class="fas fa-pen"></i>
                                                                </button>
                                                            </form>

                                                            <form action="{{ route('services.destroy', $service->id) }}"
                                                                  method="post">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="submit"
                                                                        class="btn btn-danger btn-circle btn-sm">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card shadow mb-4 m-lg-5">
                                    <div class="card-header py-3">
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
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered" width="100%" cellspacing="0">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Categories</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($categories as $key => $category)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $category->name }}</td>
                                                        <td class="text-center d-flex justify-content-around">
                                                            <form
                                                                action="{{ route('utilities.edit', ['utility' => 'Category', 'id' => $category->id]) }}"
                                                                method="post">
                                                                @csrf
                                                                <button type="submit"
                                                                        class="btn btn-info btn-circle btn-sm">
                                                                    <i class="fas fa-pen"></i>
                                                                </button>
                                                            </form>

                                                            <form
                                                                action="{{ route('categories.destroy', $category->id) }}"
                                                                method="post">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="submit"
                                                                        class="btn btn-danger btn-circle btn-sm">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!-- DataTales Example -->


    </div>
@endsection
