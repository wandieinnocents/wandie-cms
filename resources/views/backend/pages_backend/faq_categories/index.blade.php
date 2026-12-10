@extends('backend.layouts_backend.master2')

@section('title')
    FAQ Categories
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">FAQ Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('faq-category-create')
                <a href="{{ route('cms.faq_categories.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add FAQ Category
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.faqs.id')) && Auth::user()->can('faq-create'))
                <a href="{{ route('cms.faqs.create') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add FAQ
                </a>
            @endif
            @if (is_module_active_or_super_admin(config('website_modules.modules.faqs.id')) && Auth::user()->can('faq-list'))
                <a href="{{ route('cms.faqs.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="help-circle"></i>
                    View FAQs
                </a>
            @endif
            @canany(['faq-category-restore', 'faq-category-force-delete'])
                <a href="{{ route('cms.faq_categories.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.faq_categories.index') }}" class="row mb-3">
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
                        <a href="{{ route('cms.faq_categories.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.faq_categories.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
