{{-- Shared Catalog menu links. Pass $catalogGroup: brands|units|inventory|purchases|stores --}}
@php
    $catalogGroup = $catalogGroup ?? 'inventory';
@endphp

@if ($catalogGroup === 'brands' && is_module_active(10) && (Auth::user()->can('brand-create') || Auth::user()->can('brand-list')))
    <h6 class="text-muted text-uppercase small mb-2">
        @include('backend.pages_backend.menu.partials.section_info', [
            'label' => 'Brands',
            'tip' => 'Manufacturer or product labels used to identify and filter products.',
        ])
    </h6>
    <div class="row g-2 mb-0">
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
@endif

@if ($catalogGroup === 'units' && is_module_active(10) && (Auth::user()->can('unit-create') || Auth::user()->can('unit-list')))
    <h6 class="text-muted text-uppercase small mb-2">
        @include('backend.pages_backend.menu.partials.section_info', [
            'label' => 'Units',
            'tip' => 'Measurement units used when buying, stocking, and selling products (for example pcs, kg, litre).',
        ])
    </h6>
    <div class="row g-2 mb-0">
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
@endif

@if ($catalogGroup === 'inventory' && is_module_active(10) && (
    Auth::user()->can('parent-product-category-create') || Auth::user()->can('parent-product-category-list') ||
    Auth::user()->can('product-category-create') || Auth::user()->can('product-category-list') ||
    Auth::user()->can('product-create') || Auth::user()->can('product-list') ||
    (is_price_type_enabled() && (Auth::user()->can('price-type-create') || Auth::user()->can('price-type-list')))
))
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
@endif

{{-- Purchases: hidden for now.
@if ($catalogGroup === 'purchases' && is_module_active(10) && (
    Auth::user()->can('purchase-create') || Auth::user()->can('purchase-list') ||
    Auth::user()->can('purchase-edit') || Auth::user()->can('purchase-delete') ||
    Auth::user()->can('purchase-view') || Auth::user()->hasRole('Super Admin')
))
    <h6 class="text-muted text-uppercase small mb-2">
        @include('backend.pages_backend.menu.partials.section_info', [
            'label' => 'Purchases',
            'tip' => 'Record and track stock purchases from suppliers, including payment status.',
        ])
    </h6>
    <div class="row g-2 mb-0">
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
@endif
--}}

@if ($catalogGroup === 'stores' && is_module_active(10) && (
    Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
    Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
    Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
    Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
    Auth::user()->can('view-stock-sheets') || Auth::user()->can('view-stock-movements') ||
    Auth::user()->can('view-stock-valuation') || Auth::user()->can('view-stock-by-branch') ||
    Auth::user()->hasRole('Super Admin')
))
    <div class="row g-2 mb-3">
        @include('backend.pages_backend.menu.partials.link', [
            'href' => route('stores.index'),
            'label' => 'Stores Management',
            'icon' => 'layers',
            'tip' => 'Open the stores hub for stock alerts, reconciliation, and reports.',
        ])
    </div>

    @if (Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') || Auth::user()->hasRole('Super Admin'))
        <h6 class="text-muted text-uppercase small mb-2">
            @include('backend.pages_backend.menu.partials.section_info', [
                'label' => 'Stock Alerts',
                'tip' => 'Products that are low on stock or completely out of stock.',
            ])
        </h6>
        <div class="row g-2 mb-3">
            @if (Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->hasRole('Super Admin'))
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stock/products/running_out_of_stock',
                    'label' => 'Running out of Stock',
                    'icon' => 'alert-circle',
                    'tip' => 'Products that are below the stock alert level.',
                ])
            @endif
            @if (Auth::user()->can('view-out-of-stock-products') || Auth::user()->hasRole('Super Admin'))
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stock/products/out_of_stock',
                    'label' => 'Out of Stock',
                    'icon' => 'x-circle',
                    'tip' => 'Products with zero available stock.',
                ])
            @endif
        </div>
    @endif

    @if (
        Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
        Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
        Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
        Auth::user()->hasRole('Super Admin')
    )
        <h6 class="text-muted text-uppercase small mb-2">
            @include('backend.pages_backend.menu.partials.section_info', [
                'label' => 'Stock Reconciliation',
                'tip' => 'Count and adjust physical stock against system quantities.',
            ])
        </h6>
        <div class="row g-2 mb-3">
            @if (Auth::user()->can('stock-reconciliation-create') || Auth::user()->hasRole('Super Admin'))
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/product_stock_reconciliation/create',
                    'label' => 'Reconcile Stock',
                    'icon' => 'plus',
                    'tip' => 'Start a new stock reconciliation.',
                ])
            @endif
            @if (
                Auth::user()->can('stock-reconciliation-list') || Auth::user()->can('stock-reconciliation-create') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/product_stock_reconciliation',
                    'label' => 'View All Reconciliations',
                    'icon' => 'list',
                    'tip' => 'Browse past and current stock reconciliations.',
                ])
            @endif
        </div>
    @endif

    @if (
        Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
        Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
        Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
        Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
        Auth::user()->can('view-stock-sheets') || Auth::user()->can('view-stock-movements') ||
        Auth::user()->can('view-stock-valuation') || Auth::user()->can('view-stock-by-branch') ||
        Auth::user()->hasRole('Super Admin')
    )
        <h6 class="text-muted text-uppercase small mb-2">
            @include('backend.pages_backend.menu.partials.section_info', [
                'label' => 'Reports',
                'tip' => 'Stock sheets, movements, valuation, branch stock, and product expiry reports.',
            ])
        </h6>
        <div class="row g-2 mb-0">
            @if (
                Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->can('view-stock-sheets') || Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stores/stock_sheets',
                    'label' => 'Stock Sheets',
                    'icon' => 'file-text',
                    'tip' => 'View current stock sheet quantities.',
                ])
            @endif
            {{-- Hidden for now.
            @if (
                Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->can('view-stock-movements') || Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stores/stock_movements',
                    'label' => 'Stock Movements',
                    'icon' => 'activity',
                    'tip' => 'Track stock in and out movements.',
                ])
            @endif --}}
            {{-- Hidden for now.
            @if (
                Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->can('view-stock-valuation') || Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stores/stock_valuation',
                    'label' => 'Stock Valuation',
                    'icon' => 'dollar-sign',
                    'tip' => 'Value of stock on hand.',
                ])
            @endif --}}
            {{-- Hidden for now.
            @if (
                Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->can('view-stock-by-branch') || Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stores/stock_by_branch',
                    'label' => 'Stock by Branch',
                    'icon' => 'map-pin',
                    'tip' => 'Stock quantities broken down by branch.',
                ])
            @endif --}}
            @if (
                Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
                Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
                Auth::user()->can('view-stock-sheets') || Auth::user()->hasRole('Super Admin')
            )
                @include('backend.pages_backend.menu.partials.link', [
                    'href' => '/admin/stores/product_expiry',
                    'label' => 'Product Expiry',
                    'icon' => 'clock',
                    'tip' => 'Products nearing or past expiry.',
                ])
            @endif
        </div>
    @endif
@endif
