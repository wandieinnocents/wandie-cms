@extends('backend.layouts_backend.master2')

@section('title')
    Project & Task Statuses
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Project &amp; Task Statuses</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('project-status-manage')
            <a href="{{ route('statuses.create') }}"><button type="button"
                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Status
                </button>
            </a>
            @endcan
            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        All Projects
                    </button>
                </a>
            @endif
        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">
        @if (session('messagesave'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messagesave') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('messagedelete'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-block-helper label-icon"></i>
                {{ session('messagedelete') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('messagedelete_error'))
            <div class="alert alert-warning alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-alert label-icon"></i>
                {{ session('messagedelete_error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#Id</th>
                                <th>Type</th>
                                <th>Name</th>
                                <th>Order</th>
                                <th>Default</th>
                                <th>Terminal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($statuses as $status)
                                <tr>
                                    <td>{{ $status->id }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($status->type) }}</span></td>
                                    <td>{!! get_dynamic_status_badge($status) !!}</td>
                                    <td>{{ $status->sort_order }}</td>
                                    <td>{!! get_yes_or_no_badge($status->is_default ? 1 : 2) !!}</td>
                                    <td>{!! get_yes_or_no_badge($status->is_terminal ? 1 : 2) !!}</td>
                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @can('project-status-manage')
                                            <a href="{{ route('statuses.edit', $status->id) }}">
                                                <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                                </button>
                                            </a>
                                            <form action="{{ route('statuses.destroy', $status->id) }}" method="post"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
