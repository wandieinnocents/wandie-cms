@extends('backend.layouts_backend.master2')

@section('title')
    Areas of Operation
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Areas of Operation</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('area-of-operation-create')
                <a href="{{ route('cms.areas_of_operation.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Area of Operation
                </a>
            @endcan
            @canany(['area-of-operation-restore', 'area-of-operation-force-delete'])
                <a href="{{ route('cms.areas_of_operation.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="trash"></i>
                    Trash
                </a>
            @endcanany
        </div>
    </div>

    <div class="justify-content-center">
        @include('partials.cms.alerts')

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('cms.areas_of_operation.index') }}" class="row mb-3">
                    <div class="col-md-5 mb-2">
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search" class="form-control">
                    </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="{{ route('cms.areas_of_operation.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.areas_of_operation.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
