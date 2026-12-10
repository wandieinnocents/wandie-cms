@extends('backend.layouts_backend.master2')

@section('title')
    SEO Management
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">SEO Management</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('seo-create')
                <a href="{{ route('cms.seo.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add SEO Details
                </a>
            @endcan
            @canany(['seo-restore', 'seo-force-delete'])
                <a href="{{ route('cms.seo.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0"><i class="btn-icon-prepend" data-feather="trash"></i> Trash</a>
            @endcanany
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card mb-3">
        <div class="card-body">
            <h6 class="card-title">Site-wide Defaults</h6>
            <form action="{{ route('cms.seo.defaults') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="default_meta_title" class="form-label">Default Title</label>
                        <input type="text" id="default_meta_title" name="default_meta_title" value="{{ old('default_meta_title', $defaults['default_meta_title'] ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="default_meta_description" class="form-label">Default Description</label>
                        <input type="text" id="default_meta_description" name="default_meta_description" value="{{ old('default_meta_description', $defaults['default_meta_description'] ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="default_meta_keywords" class="form-label">Default Keywords</label>
                        <input type="text" id="default_meta_keywords" name="default_meta_keywords" value="{{ old('default_meta_keywords', $defaults['default_meta_keywords'] ?? '') }}" class="form-control">
                    </div>
                </div>
                @can('seo-edit')
                    <button type="submit" class="btn btn-primary">Save Defaults</button>
                @endcan
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('cms.seo.index') }}" class="row mb-3">
                <div class="col-md-8 mb-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search meta title" aria-label="Search" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
                <div class="col-md-2 mb-2">
                    <a href="{{ route('cms.seo.index') }}" class="btn btn-secondary w-100">Clear</a>
                </div>
            </form>

            @include('backend.pages_backend.seo.includes.table')

            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
