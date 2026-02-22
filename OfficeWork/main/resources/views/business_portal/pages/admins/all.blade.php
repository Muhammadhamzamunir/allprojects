@extends('business_portal.main')
@section('page-action', 'All')
@section('page-title', 'Users')
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-6 col-xl-6 d-flex align-items-center">
                            <i class="fas fa-users me-2" style="font-size: 34px"></i>
                            <h4 class="text-dark font-weight-bolder">Business Users</h4>
                        </div>
                        <div class="col-sm-3 col-lg-2 col-xl-2">
                            <a class="btn bg-gradient-primary w-100" href="{{ route('business-portal.admins.create') }}"><i class="fa fa-plus text-xs"></i> Add User</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    @if(count($users) != 0)
                        <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0" id="work-requests-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Name</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Role</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Email</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2">Phone</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder ps-2 text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold"> {{ $user->full_name }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold"> {{ ucwords($user->roles->pluck('name')->first()) }}</span>
                                        </td>
                                        <td class="align-middle text-sm">
                                            <span class="text-xs font-weight-bold"> {{ $user->email }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold"> {{ $user->phone }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown show">
                                                <a class="btn btn-link btn-round btn-icon text-secondary mb-0" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v text-xs"></i>
                                                </a>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" style="min-width: 0px !important;">
                                                    <a class="dropdown-item" style="padding: 6px !important;">
                                                        <form  action="{{ route('admins.edit', $user->id) }}" method="get">
                                                            <button type="submit" data-toggle="tooltip" data-placement="top" title="Edit" class="btn btn-link text-success text-gradient px-3 mb-0 pb-0">
                                                                <i class="fa fa-edit text-xs" aria-hidden="true"></i>
                                                                <span class="ms-1">Edit</span>
                                                            </button>
                                                        </form>
                                                    </a>
                                                    <a class="dropdown-item" style="padding: 6px !important;">
                                                        <form action="{{ route('admins.destroy', $user->id) }}" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" data-toggle="tooltip" data-placement="top" title="Archive" class="btn btn-link text-danger text-gradient px-3 mb-0 pb-0">
                                                                <i class="fas fa-trash text-xs"></i>
                                                                <span class="ms-1">Archive</span>
                                                            </button>
                                                        </form>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-dark font-weight-bolder mt-3 mb-3 text-center">No User Available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });
    </script>
@endsection

