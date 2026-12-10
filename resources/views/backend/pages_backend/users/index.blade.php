{{-- @extends('layouts.app') --}}
@extends('backend.layouts_backend.master2')

@section('title')
    View Users
@endsection
@section('content')
    {{-- title --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> View Users</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('user-create'))
                <a href="/admin/users/create">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        Add User
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('user-list'))
                <a href="/admin/users"> <button type="button" class="btn btn-success btn-icon-text mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
                        View Users
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end title --}}


    {{-- alert add item --}}
    @if (session('messagesave'))
        {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
        <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            <i class="mdi mdi-check-all label-icon"></i>
            {{ session('messagesave') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- alert delete item --}}
    @if (session('messagedelete'))
        <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            <i class="mdi mdi-block-helper label-icon"></i>
            {{ session('messagedelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        {{-- <div class="alert alert-danger" > {{ session('messagedelete')}} </div> --}}
    @endif

    {{-- alert update item --}}
    @if (session('messageupdate'))
        <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            <i class="mdi mdi-check-all label-icon"></i>
            {{ session('messageupdate') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif



    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Roles</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data as $key => $user)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if (!empty($user->getRoleNames()))
                                                @foreach ($user->getRoleNames() as $role_name)
                                                    <div style="margin-right:15px; padding:8px; font-size:11; background-color:gray;"
                                                        class="badge badge-uccess"> {{ $role_name }} </div>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            {{ $users_array[$user->created_by]->first_name ?? '' }}
                                            {{ $users_array[$user->created_by]->last_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $users_array[$user->updated_by]->first_name ?? '' }}
                                            {{ $users_array[$user->updated_by]->last_name ?? '' }}
                                        </td>
                                        <td>

                                            <div class="d-flex align-items-center flex-wrap text-nowrap">

                                                @if (Auth::user()->can('user-show'))
                                                    <a href="{{ route('users.show', $user->id) }}"><button type="button"
                                                            class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="eye"></i>

                                                        </button> </a>
                                                @endif

                                                @if (Auth::user()->can('user-edit'))
                                                    @if (!$user->hasRole('Super Admin') || Auth::user()->hasRole('Super Admin'))
                                                        <a href="{{ route('users.edit', $user->id) }}"><button
                                                                type="button"
                                                                class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="edit"></i>

                                                            </button> </a>
                                                    @else
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0"
                                                            disabled>
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                            Cant Edit
                                                        </button>
                                                    @endif
                                                @endif

                                                {{-- @can('user-delete')
                                                    <form action="{{ route('users.destroy', $user->id) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                                Delete
                                                            </button> </a>
                                                    </form>
                                                @endcan --}}

                                                @if (Auth::user()->can('user-delete'))
                                                    @if (!$user->hasRole('Super Admin'))
                                                        <!-- Check if user does not have 'super admin' role -->
                                                        <form action="{{ route('users.destroy', $user->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                            </button>
                                                        </form>
                                                    @else
                                                        <button type="button"
                                                            class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0" disabled>
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                            Cant Delete
                                                        </button>
                                                    @endif
                                                @endif

                                            </div>

                                            <br>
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
@endsection
