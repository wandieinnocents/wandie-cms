@extends('backend.layouts_backend.master2')

@section('title')
    Programs
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Programs</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('program-create')
                <a href="{{ route('cms.programs.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Program
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.program_categories.id')) && Auth::user()->can('program-category-create'))
                <a href="{{ route('cms.program_categories.create') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Category
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.program_categories.id')) && Auth::user()->can('program-category-list'))
                <a href="{{ route('cms.program_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Categories
                </a>
            @endif
            @canany(['program-restore', 'program-force-delete'])
                <a href="{{ route('cms.programs.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.programs.index') }}" class="row mb-3">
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
                        <a href="{{ route('cms.programs.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.programs.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
