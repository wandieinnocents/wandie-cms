@extends('backend.layouts_backend.master2')

@section('title')
    Resources
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Resources</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('resource-create')
                <a href="{{ route('cms.resources.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Resource
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.resource_categories.id')) && Auth::user()->can('resource-category-create'))
                <a href="{{ route('cms.resource_categories.create') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Category
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.resource_categories.id')) && Auth::user()->can('resource-category-list'))
                <a href="{{ route('cms.resource_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Categories
                </a>
            @endif
            @canany(['resource-restore', 'resource-force-delete'])
                <a href="{{ route('cms.resources.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.resources.index') }}" class="row mb-3">
                    <div class="col-md-4 mb-2">
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search" class="form-control">
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="category" class="form-select" aria-label="Filter by category">
                            <option value="">All categories</option>
                            @foreach ($resourceCategories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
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
                        <a href="{{ route('cms.resources.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.resources.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
