{{-- @extends('layouts.app') --}}
@extends('backend.layouts_backend.master2')

@section('title')
    All Roles
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Roles</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('role-create'))
                <a href="/admin/roles/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Role
                    </button>
                </a>
            @endif


        </div>
    </div>

    {{-- end header --}}

    {{-- alert add item --}}
    @if (session('messagesave'))
        {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
        <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show  mb-3" role="alert">
            <i class="mdi mdi-check-all label-icon"></i>
            {{ session('messagesave') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- alert delete item --}}
    @if (session('messagedelete'))
        <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show  mb-3" role="alert">
            <i class="mdi mdi-block-helper label-icon"></i>
            {{ session('messagedelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        {{-- <div class="alert alert-danger" > {{ session('messagedelete')}} </div> --}}
    @endif

    {{-- alert update item --}}
    @if (session('messageupdate'))
        <div class="alert alert-success alert-dismissible alert-label-icon label-arrow show mb-3" role="alert">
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
                                    <th>Role Name</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($roles as $key => $role)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $role->name ?? '' }}</td>
                                        <td>
                                            {{ $users_array[$role->created_by]->first_name ?? '' }}
                                            {{ $users_array[$role->created_by]->last_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $users_array[$role->updated_by]->first_name ?? '' }}
                                            {{ $users_array[$role->updated_by]->last_name ?? '' }}
                                        </td>
                                        <td>

                                            <div class="d-flex align-items-center flex-wrap text-nowrap">

                                                @if (Auth::user()->can('role-show'))
                                                    <a href="{{ route('roles.show', $role->id) }}"><button type="button"
                                                            class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="eye"></i>
                                                            Details
                                                        </button>
                                                    </a>
                                                @endif

                                                @if (Auth::user()->can('role-edit'))
                                                    <a href="{{ route('roles.edit', $role->id) }}"><button type="button"
                                                            class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="edit"></i>
                                                            Edit
                                                        </button> </a>
                                                @endif

                                                @if (Auth::user()->can('role-delete'))
                                                    <form action="{{ route('roles.destroy', $role->id) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                                Delete
                                                            </button> </a>
                                                    </form>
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
