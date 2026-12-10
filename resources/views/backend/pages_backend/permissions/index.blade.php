@extends('backend.layouts_backend.master2')

@section('title')
    All Permission
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Permissions</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/permissions/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Permission
                </button> </a>
            <a href="/permissions"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Permissions
                </button> </a>


        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">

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

        <div class="card">

            <div class="card-body">

                <div class="table-responsive">
                    <table id="dataTableExample" class="table">
                        <thead>
                            <tr>
                                <th >#</th>
                                <th >Name</th>
                                <th >Description</th>
                                <th >Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($data as $key => $permission)
                                <tr>
                                    <td>{{ $permission->id }}</td>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->description }}</td>
                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">

                                            <a href="{{ route('permissions.show', $permission->id) }}"><button type="button"
                                                    class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                    Details
                                                </button> </a>

                                            @can('role-edit')
                                                <a href="{{ route('permissions.edit', $permission->id) }}"><button type="button"
                                                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                        Edit
                                                    </button> </a>
                                            @endcan

                                            @can('role-delete')
                                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a>
                                                        <button type="submit"
                                                            class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                            Delete
                                                        </button> </a>
                                                </form>
                                            @endcan
                                        </div>

                                        <br>
                                    </td>
                                    {{-- <td>
                                        <a class="btn btn-success"
                                            href="{{ route('permissions.show', $permission->id) }}">Show</a>
                                            
                                        @can('role-edit')
                                            <a class="btn btn-primary"
                                                href="{{ route('permissions.edit', $permission->id) }}">Edit</a>
                                        @endcan
                                        @can('role-delete')
                                            {!! Form::open([
                                                'method' => 'DELETE',
                                                'route' => ['permissions.destroy', $permission->id],
                                                'style' => 'display:inline',
                                            ]) !!}
                                            {!! Form::submit('Delete', ['class' => 'btn btn-danger']) !!}
                                            {!! Form::close() !!}
                                        @endcan
                                    </td> --}}
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>




            </div>
        </div>
    </div>
@endsection
