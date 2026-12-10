@extends('backend.layouts_backend.master2')

@section('title')
    Blog Sub Categories
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Blog Sub Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('blog-sub-category-create')
                <a href="{{ route('cms.blog_sub_categories.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Blog Sub Category
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.blogs.id')) && Auth::user()->can('blog-create'))
                <a href="{{ route('cms.blogs.create') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Blog
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.blogs.id')) && Auth::user()->can('blog-list'))
                <a href="{{ route('cms.blogs.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    View Blogs
                </a>
            @endif
            @canany(['blog-sub-category-restore', 'blog-sub-category-force-delete'])
                <a href="{{ route('cms.blog_sub_categories.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.blog_sub_categories.index') }}" class="row mb-3">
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
                        <a href="{{ route('cms.blog_sub_categories.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.blog_sub_categories.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
