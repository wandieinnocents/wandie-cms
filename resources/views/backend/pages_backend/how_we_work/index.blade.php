@extends('backend.layouts_backend.master2')

@section('title')
    How We Work
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">How We Work</h4>
            <p class="text-muted mb-0">The steps shown in the About page's How We Work section</p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('how-we-work-create')
                <a href="{{ route('cms.how_we_work.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Step
                </a>
            @endcan
            @canany(['how-we-work-restore', 'how-we-work-force-delete'])
                <a href="{{ route('cms.how_we_work.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="trash"></i>
                    Trash
                </a>
            @endcanany
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('cms.how_we_work.index') }}" class="row mb-3">
                <div class="col-md-6 mb-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
                <div class="col-md-2 mb-2"><a href="{{ route('cms.how_we_work.index') }}" class="btn btn-secondary w-100">Clear</a></div>
            </form>

            @include('backend.pages_backend.how_we_work.includes.table')

            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
