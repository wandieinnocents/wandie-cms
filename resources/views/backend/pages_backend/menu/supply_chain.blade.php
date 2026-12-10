@extends('backend.layouts_backend.master2')

@section('title')
    Supply Chain
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">Supply Chain</h4>
        </div>
    </div>

    <div class="row">
        @if (is_module_active(10) && (Auth::user()->can('brand-create') || Auth::user()->can('brand-list')))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="link-icon" data-feather="tag"></i>
                            @include('backend.pages_backend.menu.partials.section_info', [
                                'label' => 'Brands',
                                'tip' => 'Manufacturer or product labels used to identify and filter products.',
                            ])
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('brand-create'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => '/admin/brands/create',
                                    'label' => 'Add Brand',
                                    'icon' => 'plus',
                                    'tip' => 'Create a new brand for your products.',
                                ])
                            @endif
                            @if (Auth::user()->can('brand-list'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => '/admin/brands',
                                    'label' => 'View Brands',
                                    'icon' => 'list',
                                    'tip' => 'Browse and manage all product brands.',
                                ])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(10) && (Auth::user()->can('unit-create') || Auth::user()->can('unit-list')))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="link-icon" data-feather="box"></i>
                            @include('backend.pages_backend.menu.partials.section_info', [
                                'label' => 'Units',
                                'tip' => 'Measurement units used when buying, stocking, and selling products (for example pcs, kg, litre).',
                            ])
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('unit-create'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => '/admin/units/create',
                                    'label' => 'Add Unit',
                                    'icon' => 'plus',
                                    'tip' => 'Create a new unit of measure.',
                                ])
                            @endif
                            @if (Auth::user()->can('unit-list'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => '/admin/units',
                                    'label' => 'View Units',
                                    'icon' => 'list',
                                    'tip' => 'Browse and manage all units of measure.',
                                ])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(10) && (
            Auth::user()->can('parent-product-category-create') || Auth::user()->can('parent-product-category-list') ||
            Auth::user()->can('product-category-create') || Auth::user()->can('product-category-list') ||
            Auth::user()->can('product-create') || Auth::user()->can('product-list')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="link-icon" data-feather="package"></i>
                            @include('backend.pages_backend.menu.partials.section_info', [
                                'label' => 'Inventory',
                                'tip' => 'Product catalog setup: parent categories, categories, and products.',
                            ])
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        @if (Auth::user()->can('parent-product-category-create') || Auth::user()->can('parent-product-category-list'))
                            <h6 class="text-muted text-uppercase small mb-2">
                                @include('backend.pages_backend.menu.partials.section_info', [
                                    'label' => 'Parent Categories',
                                    'tip' => 'Top-level groupings that organize your product categories (for example Electronics or Clothing).',
                                ])
                            </h6>
                            <div class="row g-2 mb-3">
                                @if (Auth::user()->can('parent-product-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/parent_product_categories/create',
                                        'label' => 'Add Parent Category',
                                        'icon' => 'plus',
                                        'tip' => 'Create a new top-level product grouping.',
                                    ])
                                @endif
                                @if (Auth::user()->can('parent-product-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/parent_product_categories',
                                        'label' => 'View Parent Categories',
                                        'icon' => 'list',
                                        'tip' => 'Browse and manage parent categories.',
                                    ])
                                @endif
                            </div>
                        @endif

                        @if (Auth::user()->can('product-category-create') || Auth::user()->can('product-category-list'))
                            <h6 class="text-muted text-uppercase small mb-2">
                                @include('backend.pages_backend.menu.partials.section_info', [
                                    'label' => 'Categories',
                                    'tip' => 'Sub-groups under a parent category used to classify individual products.',
                                ])
                            </h6>
                            <div class="row g-2 mb-3">
                                @if (Auth::user()->can('product-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/product_categories/create',
                                        'label' => 'Add Category',
                                        'icon' => 'plus',
                                        'tip' => 'Create a new category under a parent category.',
                                    ])
                                @endif
                                @if (Auth::user()->can('product-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/product_categories',
                                        'label' => 'View Categories',
                                        'icon' => 'list',
                                        'tip' => 'Browse and manage product categories.',
                                    ])
                                @endif
                            </div>
                        @endif

                        @if (Auth::user()->can('product-sub-category-create') || Auth::user()->can('product-sub-category-list'))
                            <h6 class="text-muted text-uppercase small mb-2">
                                @include('backend.pages_backend.menu.partials.section_info', [
                                    'label' => 'Sub Categories',
                                    'tip' => 'Finer groups inside a category, e.g. Roofing Nails under Nails.',
                                ])
                            </h6>
                            <div class="row g-2 mb-3">
                                @if (Auth::user()->can('product-sub-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => route('product_sub_categories.create'),
                                        'label' => 'Add Sub Category',
                                        'icon' => 'plus',
                                        'tip' => 'Create a new sub category under a category.',
                                    ])
                                @endif
                                @if (Auth::user()->can('product-sub-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => route('product_sub_categories.index'),
                                        'label' => 'View Sub Categories',
                                        'icon' => 'list',
                                        'tip' => 'Browse and manage product sub categories.',
                                    ])
                                @endif
                            </div>
                        @endif

                        @if (is_price_type_enabled() && (Auth::user()->can('price-type-create') || Auth::user()->can('price-type-list')))
                            <h6 class="text-muted text-uppercase small mb-2">
                                @include('backend.pages_backend.menu.partials.section_info', [
                                    'label' => 'Price Types',
                                    'tip' => 'Customer-tier prices (Retail, Wholesale, ...) products can be sold at.',
                                ])
                            </h6>
                            <div class="row g-2 mb-3">
                                @if (Auth::user()->can('price-type-create'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/price_types/create',
                                        'label' => 'Add Price Type',
                                        'icon' => 'plus',
                                        'tip' => 'Create a new price type.',
                                    ])
                                @endif
                                @if (Auth::user()->can('price-type-list'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/price_types',
                                        'label' => 'View Price Types',
                                        'icon' => 'list',
                                        'tip' => 'Browse and manage price types.',
                                    ])
                                @endif
                            </div>
                        @endif

                        @if (Auth::user()->can('product-create') || Auth::user()->can('product-list'))
                            <h6 class="text-muted text-uppercase small mb-2">
                                @include('backend.pages_backend.menu.partials.section_info', [
                                    'label' => 'Products',
                                    'tip' => 'Items you sell or stock. Each product belongs to a category.',
                                ])
                            </h6>
                            <div class="row g-2 mb-0">
                                @if (Auth::user()->can('product-create'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/products/create',
                                        'label' => 'Add Product',
                                        'icon' => 'plus',
                                        'tip' => 'Create a new product in your catalog.',
                                    ])
                                @endif
                                @if (Auth::user()->can('product-list'))
                                    @include('backend.pages_backend.menu.partials.link', [
                                        'href' => '/admin/products',
                                        'label' => 'View Products',
                                        'icon' => 'list',
                                        'tip' => 'Browse and manage all products.',
                                    ])
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(10) && (
            Auth::user()->can('purchase-create') || Auth::user()->can('purchase-list') ||
            Auth::user()->can('purchase-edit') || Auth::user()->can('purchase-delete') ||
            Auth::user()->can('purchase-view') || Auth::user()->hasRole('Super Admin')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="link-icon" data-feather="truck"></i>
                            @include('backend.pages_backend.menu.partials.section_info', [
                                'label' => 'Purchases',
                                'tip' => 'Record and track stock purchases from suppliers, including payment status.',
                            ])
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('purchase-create'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => route('purchases.create'),
                                    'label' => 'Add Purchase',
                                    'icon' => 'plus',
                                    'tip' => 'Record a new purchase from a supplier.',
                                ])
                            @endif
                            @if (Auth::user()->can('purchase-list'))
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => route('purchases.index'),
                                    'label' => 'View All Purchases',
                                    'icon' => 'list',
                                    'tip' => 'Browse all purchase records.',
                                ])
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => route('purchases.paid'),
                                    'label' => 'Paid Purchases',
                                    'icon' => 'check-circle',
                                    'tip' => 'Purchases that have been fully paid.',
                                ])
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => route('purchases.partial'),
                                    'label' => 'Partial Purchases',
                                    'icon' => 'pie-chart',
                                    'tip' => 'Purchases with only part of the amount paid.',
                                ])
                                @include('backend.pages_backend.menu.partials.link', [
                                    'href' => route('purchases.unpaid'),
                                    'label' => 'Unpaid Purchases',
                                    'icon' => 'alert-circle',
                                    'tip' => 'Purchases that still have no payment recorded.',
                                ])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(10) && (
            Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
            Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
            Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('view-stock-sheets') ||
            Auth::user()->can('view-stock-movements') || Auth::user()->can('view-stock-valuation') ||
            Auth::user()->can('view-stock-by-branch') || Auth::user()->hasRole('Super Admin')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="link-icon" data-feather="archive"></i>
                            @include('backend.pages_backend.menu.partials.section_info', [
                                'label' => 'Stores',
                                'tip' => 'Stock levels, alerts, reconciliations, and store/warehouse reports.',
                            ])
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @include('backend.pages_backend.menu.partials.link', [
                                'href' => route('stores.index'),
                                'label' => 'Stores Management',
                                'icon' => 'layers',
                                'tip' => 'Open stock alerts, reconciliation, and stock reports.',
                            ])
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('extra_styles')
<style>
    .hover-shadow { transition: all 0.2s ease; cursor: pointer; }
    .hover-shadow:hover { box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important; transform: translateY(-1px); }
    .card-header h6 { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; }
    .catalog-section-tip { cursor: help; line-height: 1; }
</style>
@endsection

@section('extra_scripts')
<script>
    if (typeof feather !== 'undefined') { feather.replace(); }
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
            bootstrap.Tooltip.getOrCreateInstance(el);
        });
    }
</script>
@endsection
