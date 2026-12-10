@extends('backend.layouts_backend.master2')

@section('title')
    Inactive Sub Categories
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Inactive Sub Categories</h4>
            <p class="text-muted mb-0 small">Parent Category &rsaquo; Category &rsaquo; <strong>Sub Category</strong></p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('product-sub-category-create')
                <a href="{{ route('product_sub_categories.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i> Add
                </a>
            @endcan
            @if (true)
                @can('product-sub-category-list')
                    <a href="{{ route('product_sub_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="list"></i> Active
                    </a>
                @endcan
            @else
                @can('view-inactive-product-sub-categories')
                    <a href="{{ route('pscategory.inactive_product_sub_categories') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i> InActive
                    </a>
                @endcan
            @endif
            @include('backend.pages_backend.menu.partials.product_navigation')
        </div>
    </div>

    @include('backend.pages_backend.product_sub_categories.includes.alerts')

    <div class="card">
        <div class="card-body">
            @include('backend.pages_backend.product_sub_categories.includes.table', ['product_sub_categories' => $product_sub_categories, 'inactive' => true])
        </div>
    </div>
@endsection
