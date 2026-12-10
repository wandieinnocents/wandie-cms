@extends('backend.layouts_backend.master2')

@section('title')
    Blogs
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Blogs</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('blog-create')
                <a href="{{ route('cms.blogs.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Blog
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.blog_categories.id')) && Auth::user()->can('blog-category-create'))
                <a href="{{ route('cms.blog_categories.create') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Category
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.blog_categories.id')) && Auth::user()->can('blog-category-list'))
                <a href="{{ route('cms.blog_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Categories
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.blog_sub_categories.id')) && Auth::user()->can('blog-sub-category-list'))
                <a href="{{ route('cms.blog_sub_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Sub Categories
                </a>
            @endif
            @canany(['blog-restore', 'blog-force-delete'])
                <a href="{{ route('cms.blogs.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.blogs.index') }}" class="row mb-3">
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
                        <a href="{{ route('cms.blogs.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.blogs.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
