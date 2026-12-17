<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Turn Data Into Growth">
    <meta name="author" content="Wandie Global Inc">
    <meta name="keywords" content="">

    <title>@yield('title')</title>
    @include('partials.favicon')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&amp;display=swap"
        rel="stylesheet">
    <!-- End fonts -->

    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/iconfont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/wanran.css') }}?v={{ filemtime(public_path('assets/backend_assets/css/wanran.css')) }}">

    {{-- <link rel="shortcut icon" href="https://www.nobleui.com/html/template/assets/images/favicon.png" /> --}}
    {{-- <link rel="stylesheet" href="https://www.nobleui.com/html/template/assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css"> --}}
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/dataTables.bootstrap5.css') }}">

    {{-- select 2 --}}
    <link href="{{ asset('assets/backend_assets/bower_components/select2/select2.min.css') }}" rel="stylesheet" />

    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: #000000 !important;
        }
    </style>



    <style>
        .page-content {
            max-width: 100%;
        }
        .page-content .table-responsive {
            max-width: 100%;
        }
        @media (max-width: 991px) {
            .sidebar {
                z-index: 1040;
            }
            .page-content {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
            .navbar,
            .page-content .card,
            .page-content .row {
                max-width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/responsive.css') }}?v={{ @filemtime(public_path('assets/backend_assets/css/responsive.css')) }}">
    @yield('extra_styles')
</head>

<body class="sidebar-dark">
    <div class="main-wrapper">

        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <a href="{{ url('/admin/dashboard') }}" class="sidebar-brand">
                    WANDIE<span> CMS</span>
                </a>
                <div class="sidebar-toggler not-active">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="sidebar-body">
                <ul class="nav">
                    @if (Auth::user()->can('admin-dashboard-list'))
                        <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <a href="/admin/dashboard" class="nav-link">
                                <i class="link-icon" data-feather="home"></i>
                                <span class="link-title">Dashboard</span>
                            </a>
                        </li>
                    @endif

                    @php $websiteModules = app(\App\Services\Modules\WebsiteModules::class); @endphp
                    @foreach ($websiteModules->sidebarGroups(Auth::user()) as $groupKey => $group)
                        @php $groupIsCurrent = $websiteModules->sidebarGroupIsCurrent($group); @endphp
                        @if (count($group['items']) === 1)
                            @php $module = reset($group['items']); @endphp
                            <li class="nav-item {{ $groupIsCurrent ? 'active' : '' }}">
                                <a href="{{ $module['url'] }}" class="nav-link">
                                    <i class="link-icon" data-feather="{{ $group['icon'] }}"></i>
                                    <span class="link-title">{{ $group['label'] }}</span>
                                </a>
                            </li>
                        @else
                            <li class="nav-item {{ $groupIsCurrent ? 'active' : '' }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#sidebar-{{ $groupKey }}" role="button"
                                   aria-expanded="{{ $groupIsCurrent ? 'true' : 'false' }}" aria-controls="sidebar-{{ $groupKey }}">
                                    <i class="link-icon" data-feather="{{ $group['icon'] }}"></i>
                                    <span class="link-title">{{ $group['label'] }}</span>
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ $groupIsCurrent ? 'show' : '' }}" id="sidebar-{{ $groupKey }}">
                                    <ul class="nav sub-menu">
                                        @foreach ($group['items'] as $moduleKey => $module)
                                            <li class="nav-item">
                                                <a href="{{ $module['url'] }}"
                                                   class="nav-link {{ $websiteModules->moduleIsCurrent($moduleKey) ? 'active' : '' }}">{{ $module['label'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif
                    @endforeach

                    {{-- Product workflow (Inventory, module 10) and stock management (Stores, module 19).
                         Items run in the order a product is set up: brands, units and categories first.
                         'show' => false hides an item for now; remove it to bring the item back. --}}
                    @php
                        $user = Auth::user();
                        $can = fn (array $permissions) => $user->canAny($permissions);
                        $reconciliationPermissions = ['stock-reconciliation-create', 'stock-reconciliation-list', 'view-product-stock-reconciliations', 'edit-product-stock-reconciliation', 'view-product-stock-reconciliation-details', 'delete-product-stock-reconciliation'];
                        $stockReportPermissions = ['view-running-out-of-stock-products', 'view-out-of-stock-products', 'view-stock-sheets', 'view-stock-movements', 'view-stock-valuation', 'view-stock-by-branch'];
                        $inventoryMenus = [
                            'products' => [
                                'label' => 'Products',
                                'icon' => 'package',
                                'module' => 10,
                                'items' => [
                                    ['label' => 'Brands', 'route' => 'brands.index', 'can' => ['brand-list', 'brand-create'], 'active' => ['admin/brands*', 'admin/inactive_brands*']],
                                    ['label' => 'Units', 'route' => 'units.index', 'can' => ['unit-list', 'unit-create'], 'active' => ['admin/units*', 'admin/inactive_units*']],
                                    ['label' => 'Parent Categories', 'route' => 'parent_product_categories.index', 'can' => ['parent-product-category-list', 'parent-product-category-create'], 'active' => ['admin/parent_product_categories*', 'admin/inactive_parent_product_categories*']],
                                    ['label' => 'Product Categories', 'route' => 'product_categories.index', 'can' => ['product-category-list', 'product-category-create'], 'active' => ['admin/product_categories*', 'admin/inactive_product_categories*']],
                                    ['label' => 'Sub Categories', 'route' => 'product_sub_categories.index', 'can' => ['product-sub-category-list'], 'active' => ['admin/product_sub_categories*', 'admin/inactive_product_sub_categories*']],
                                    // Price Types are not used in this project: ['label' => 'Price Types', 'route' => 'price_types.index', 'can' => ['price-type-list', 'price-type-create'], 'active' => ['admin/price_types*'], 'show' => is_price_type_enabled()],
                                    ['label' => 'Add Product', 'route' => 'products.create', 'can' => ['product-create'], 'active' => ['admin/products/create']],
                                    ['label' => 'All Products', 'route' => 'products.index', 'can' => ['product-list'], 'active' => ['admin/products', 'admin/products/*', 'admin/inactive_products*'], 'except' => ['admin/products/create', 'admin/products/barcodes*', 'admin/products/discounts*']],
                                    ['label' => 'Discounts', 'route' => 'products.discounts.index', 'can' => ['product-list'], 'active' => ['admin/products/discounts*']],
                                    ['label' => 'Discount Categories', 'route' => 'discount_categories.index', 'can' => ['discount-category-list', 'discount-category-create'], 'active' => ['admin/discount_categories*']],
                                    ['label' => 'Barcodes', 'show' => false, 'route' => 'products.product_bar_codes_list', 'can' => ['product-list'], 'active' => ['admin/products/barcodes*']],
                                ],
                            ],
                            // Website checkout orders and quote requests, right after Products (one link each).
                            'orders' => [
                                'label' => 'Orders',
                                'icon' => 'shopping-cart',
                                'module' => 77,
                                'items' => [
                                    ['label' => 'Orders', 'route' => 'orders.index', 'can' => ['order-list'], 'active' => ['admin/orders*']],
                                ],
                            ],
                            'quotations' => [
                                'label' => 'Quotations',
                                'icon' => 'file-text',
                                'module' => 78,
                                'items' => [
                                    ['label' => 'Quotations', 'route' => 'quotations.index', 'can' => ['quotation-list'], 'active' => ['admin/quotations*']],
                                ],
                            ],
                            'stock' => [
                                'label' => 'Stock Management',
                                'icon' => 'archive',
                                'module' => 19,
                                'items' => [
                                    ['label' => 'Stock Overview', 'route' => 'stores.index', 'can' => array_merge($reconciliationPermissions, $stockReportPermissions), 'active' => ['admin/stores']],
                                    ['label' => 'Purchases (Stock In)', 'show' => false, 'route' => 'purchases.index', 'can' => ['purchase-list', 'purchase-create'], 'active' => ['admin/purchases*'], 'module' => 10],
                                    ['label' => 'Stock Reconciliation', 'route' => 'product_stock_reconciliation.index', 'can' => $reconciliationPermissions, 'active' => ['admin/product_stock_reconciliation*']],
                                    ['label' => 'Running Out of Stock', 'route' => 'products.running_out_of_stock', 'can' => ['view-running-out-of-stock-products'], 'active' => ['admin/stock/products/running_out_of_stock*']],
                                    ['label' => 'Out of Stock', 'route' => 'products.out_of_stock', 'can' => ['view-out-of-stock-products'], 'active' => ['admin/stock/products/out_of_stock*']],
                                    ['label' => 'Stock Sheets', 'route' => 'stock_sheets.index', 'can' => ['view-stock-sheets'], 'active' => ['admin/stores/stock_sheets*']],
                                    ['label' => 'Stock Movements', 'show' => false, 'route' => 'stock_movements.index', 'can' => ['view-stock-movements'], 'active' => ['admin/stores/stock_movements*']],
                                    ['label' => 'Stock Valuation', 'show' => false, 'route' => 'stock_valuation.index', 'can' => ['view-stock-valuation'], 'active' => ['admin/stores/stock_valuation*']],
                                    ['label' => 'Stock by Branch', 'show' => false, 'route' => 'stock_by_branch.index', 'can' => ['view-stock-by-branch'], 'active' => ['admin/stores/stock_by_branch*']],
                                    ['label' => 'Product Expiry', 'route' => 'product_expiry.index', 'can' => $stockReportPermissions, 'active' => ['admin/stores/product_expiry*']],
                                ],
                            ],
                        ];
                    @endphp
                    @foreach ($inventoryMenus as $menuKey => $menu)
                        @php
                            $menuItems = array_filter($menu['items'], fn ($item) => ($item['show'] ?? true)
                                && is_module_active($item['module'] ?? $menu['module'])
                                && $can($item['can']));
                            $itemIsCurrent = fn ($item) => request()->is(...$item['active']) && ! (isset($item['except']) && request()->is(...$item['except']));
                            $menuIsCurrent = collect($menuItems)->contains($itemIsCurrent);
                        @endphp
                        @if (count($menu['items']) === 1 && $menuItems !== [])
                            {{-- A one-item menu is a plain link. --}}
                            @php $item = reset($menuItems); @endphp
                            <li class="nav-item {{ $menuIsCurrent ? 'active' : '' }}">
                                <a href="{{ route($item['route']) }}" class="nav-link">
                                    <i class="link-icon" data-feather="{{ $menu['icon'] }}"></i>
                                    <span class="link-title">{{ $menu['label'] }}</span>
                                </a>
                            </li>
                        @elseif ($menuItems !== [])
                            <li class="nav-item {{ $menuIsCurrent ? 'active' : '' }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#sidebar-{{ $menuKey }}" role="button"
                                   aria-expanded="{{ $menuIsCurrent ? 'true' : 'false' }}" aria-controls="sidebar-{{ $menuKey }}">
                                    <i class="link-icon" data-feather="{{ $menu['icon'] }}"></i>
                                    <span class="link-title">{{ $menu['label'] }}</span>
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ $menuIsCurrent ? 'show' : '' }}" id="sidebar-{{ $menuKey }}">
                                    <ul class="nav sub-menu">
                                        @foreach ($menuItems as $item)
                                            <li class="nav-item">
                                                <a href="{{ route($item['route']) }}" class="nav-link {{ $itemIsCurrent($item) ? 'active' : '' }}">{{ $item['label'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif
                    @endforeach

                    {{-- Existing Business Operations menus, commented out for now.
                    <li class="nav-item nav-category">Existing Business Operations</li>

                    @if (is_module_active(10) && (
                            Auth::user()->can('brand-create') || Auth::user()->can('brand-list') ||
                            Auth::user()->can('unit-create') || Auth::user()->can('unit-list') ||
                            Auth::user()->can('parent-product-category-create') || Auth::user()->can('parent-product-category-list') ||
                            Auth::user()->can('product-category-create') || Auth::user()->can('product-category-list') ||
                            Auth::user()->can('product-create') || Auth::user()->can('product-list') ||
                            Auth::user()->can('purchase-create') || Auth::user()->can('purchase-list') ||
                            Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
                            Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
                            Auth::user()->can('view-stock-sheets') || Auth::user()->can('view-stock-movements') ||
                            Auth::user()->can('view-stock-valuation') || Auth::user()->can('view-stock-by-branch')))
                        <li class="nav-item {{ request()->is('admin/menu/supply-chain*') || request()->is('admin/menu/inventory*') || request()->is('admin/brands*') || request()->is('admin/units*') || request()->is('admin/products*') || request()->is('admin/parent_product_categories*') || request()->is('admin/product_categories*') || request()->is('admin/purchases*') || request()->is('admin/stores*') || request()->is('admin/stock*') || request()->is('admin/product_stock_reconciliation*') ? 'active' : '' }}">
                            <a href="{{ route('menu.supply_chain') }}" class="nav-link">
                                <i class="link-icon" data-feather="truck"></i>
                                <span class="link-title">Supply Chain</span>
                            </a>
                        </li>
                    @endif

                    @if (is_module_active(17) && (
                            Auth::user()->can('project-category-create') || Auth::user()->can('project-category-list') ||
                            Auth::user()->can('project-create') || Auth::user()->can('project-list') ||
                            Auth::user()->can('view-kanban-board') || Auth::user()->can('projects-dashboard') ||
                            Auth::user()->can('project-task-category-create') || Auth::user()->can('project-task-category-list') ||
                            Auth::user()->can('project-expense-category-create') || Auth::user()->can('project-expense-category-list')))
                        <li class="nav-item {{ request()->is('admin/menu/projects*') || request()->is('admin/projects*') || request()->is('admin/project_*') ? 'active' : '' }}">
                            <a href="{{ route('menu.projects') }}" class="nav-link">
                                <i class="link-icon" data-feather="briefcase"></i>
                                <span class="link-title">Projects</span>
                            </a>
                        </li>
                    @endif

                    --}}

                    @if (
                        Auth::user()->isAdmin()
                        || ((Auth::user()->can('staff-position-create') || Auth::user()->can('staff-position-list') || Auth::user()->can('branch-create') || Auth::user()->can('branch-list') || Auth::user()->can('supplier-create') || Auth::user()->can('supplier-list') || Auth::user()->can('client-create') || Auth::user()->can('client-list') || Auth::user()->can('payment-method-create')))
                        || (is_module_active(3) && (Auth::user()->can('role-create') || Auth::user()->can('role-list') || Auth::user()->can('user-create') || Auth::user()->can('user-list') || Auth::user()->can('activity_log-list')))
                        || (is_module_active(7) && (Auth::user()->can('general-settings') || Auth::user()->can('activate-modules')))
                        || (is_module_active(6) && (Auth::user()->can('district-create') || Auth::user()->can('district-list') || Auth::user()->can('county-create') || Auth::user()->can('county-list') || Auth::user()->can('sub-county-create') || Auth::user()->can('sub-county-list') || Auth::user()->can('parish-create') || Auth::user()->can('parish-list')))
                        || Auth::user()->can('view-super-admin-settings')
                        || Auth::user()->can('activate-modules')
                    )
                        <li class="nav-item {{ request()->is('admin/menu/administration*') || request()->is('admin/branches*') || request()->is('admin/suppliers*') || request()->is('admin/clients*') || request()->is('admin/staff_positions*') || request()->is('admin/payment_methods*') || request()->is('admin/roles*') || request()->is('admin/users*') || request()->is('admin/user-activity*') || request()->is('admin/general_settings*') || request()->is('admin/company_information*') || request()->is('admin/settings*') || request()->is('admin/districts*') || request()->is('admin/counties*') || request()->is('admin/sub_counties*') || request()->is('admin/parishes*') ? 'active' : '' }}">
                            <a href="{{ route('menu.administration') }}" class="nav-link">
                                <i class="link-icon" data-feather="settings"></i>
                                <span class="link-title">Administration</span>
                            </a>
                        </li>
                    @endif

                    {{-- Super Admin: pages only a Super Admin may open --}}
                    @if (Auth::user()->isSuperAdmin())
                        <li class="nav-item {{ request()->is('admin/menu/super-admin*') || request()->is('admin/api-access*') || request()->is('admin/api-docs*') ? 'active' : '' }}">
                            <a href="{{ route('menu.super_admin') }}" class="nav-link">
                                <i class="link-icon" data-feather="shield"></i>
                                <span class="link-title">Super Admin</span>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link" data-logout>
                            <i class="link-icon" data-feather="log-out"></i>
                            <span class="link-title">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>


<!-- partial -->

<div class="page-wrapper">

<nav class="navbar">
<a href="#" class="sidebar-toggler">
    <i data-feather="menu"></i>
</a>
<div class="navbar-content">
    @hasSection('navbar_left')
        <div class="navbar-page-greeting me-auto">
            @yield('navbar_left')
        </div>
    @endif
    <ul class="navbar-nav">

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                @php
                    $company_info = company_profile();
                @endphp
                <b> <span
                        style="text-transform:uppercase;">{{ $company_info->company_name ?? '' }}</span></b>
            </a>
            {{-- <div class="dropdown-menu p-0" aria-labelledby="messageDropdown">
                                <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                                    <p>9 New Messages</p>
                                    <a href="javascript:;" class="text-muted">Clear all</a>
                                </div>
                                <div class="p-1">
                                    <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                        <div class="me-3">
                                            <img class="wd-30 ht-30 rounded-circle"
                                                src="https://www.nobleui.com/html/template/assets/images/faces/face2.jpg"
                                                alt="userr">
                                        </div>
                                        <div class="d-flex justify-content-between flex-grow-1">
                                            <div class="me-4">
                                                <p>Leonardo Payne</p>
                                                <p class="tx-12 text-muted">Project status</p>
                                            </div>
                                            <p class="tx-12 text-muted">2 min ago</p>
                                        </div>
                                    </a>
                                    <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                        <div class="me-3">
                                            <img class="wd-30 ht-30 rounded-circle"
                                                src="https://www.nobleui.com/html/template/assets/images/faces/face3.jpg"
                                                alt="userr">
                                        </div>
                                        <div class="d-flex justify-content-between flex-grow-1">
                                            <div class="me-4">
                                                <p>Carl Henson</p>
                                                <p class="tx-12 text-muted">Client meeting</p>
                                            </div>
                                            <p class="tx-12 text-muted">30 min ago</p>
                                        </div>
                                    </a>
                                    <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                        <div class="me-3">
                                            <img class="wd-30 ht-30 rounded-circle"
                                                src="https://www.nobleui.com/html/template/assets/images/faces/face4.jpg"
                                                alt="userr">
                                        </div>
                                        <div class="d-flex justify-content-between flex-grow-1">
                                            <div class="me-4">
                                                <p>Jensen Combs</p>
                                                <p class="tx-12 text-muted">Project updates</p>
                                            </div>
                                            <p class="tx-12 text-muted">1 hrs ago</p>
                                        </div>
                                    </a>
                                    <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                        <div class="me-3">
                                            <img class="wd-30 ht-30 rounded-circle"
                                                src="https://www.nobleui.com/html/template/assets/images/faces/face5.jpg"
                                                alt="userr">
                                        </div>
                                        <div class="d-flex justify-content-between flex-grow-1">
                                            <div class="me-4">
                                                <p>Amiah Burton</p>
                                                <p class="tx-12 text-muted">Project deatline</p>
                                            </div>
                                            <p class="tx-12 text-muted">2 hrs ago</p>
                                        </div>
                                    </a>
                                    <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                        <div class="me-3">
                                            <img class="wd-30 ht-30 rounded-circle"
                                                src="https://www.nobleui.com/html/template/assets/images/faces/face6.jpg"
                                                alt="userr">
                                        </div>
                                        <div class="d-flex justify-content-between flex-grow-1">
                                            <div class="me-4">
                                                <p>Yaretzi Mayo</p>
                                                <p class="tx-12 text-muted">New record</p>
                                            </div>
                                            <p class="tx-12 text-muted">5 hrs ago</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                                    <a href="javascript:;">View all</a>
                                </div>
                            </div> --}}
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="wd-30 ht-30 rounded-circle"
                    src="{{ asset('assets/backend_assets/assets/images/users/user.png') }}"
                    alt="profile">
            </a>
            <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                    <div class="mb-3">
                        <img class="wd-80 ht-80 rounded-circle"
                            src="{{ asset('assets/backend_assets/assets/images/users/user.png') }}"
                            alt="">
                    </div>
                    @php
                        $logged_user_id = Auth::user()->id;
                        $user_details = App\Models\User::find($logged_user_id);

                    @endphp

                    <div class="text-center">
                        <p class="tx-16 fw-bolder">{{ $user->first_name ?? '' }}
                            {{ $user->last_name ?? '' }}</p>
                        <p class="tx-12 text-muted">{{ $user_details->email ?? '' }}</p>
                    </div>
                </div>
                <ul class="list-unstyled p-1">
                    {{-- <li class="dropdown-item py-2">
                                        <a href="pages/general/profile.html" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="user"></i>
                                            <span>Profile</span>
                                        </a>
                                    </li>
                                    <li class="dropdown-item py-2">
                                        <a href="javascript:;" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="edit"></i>
                                            <span>Edit Profile</span>
                                        </a>
                                    </li> --}}


                    <li class="dropdown-item py-2">
                        <a href="{{ route('logout') }}" class="text-body ms-0" data-logout>
                            <i class="me-2 icon-md" data-feather="log-out"></i>
                            <span>Log Out</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</div>
</nav>
<!-- partial -->

<div class="page-content">

@yield('content')

</div>

<!-- partial:partials/_footer.html -->
<footer
class="footer d-flex flex-column flex-md-row align-items-center justify-content-between px-4 py-3 border-top small">
<p class="text-muted mb-1 mb-md-0">Copyright © {{ date('Y') }}. Software created by Wandie Global Inc. Call : +256706382817 / WhatsApp: +256790022849</p>
<p class="text-muted">Handcrafted With <i class="mb-1 text-primary ms-1 icon-sm"
        data-feather="heart"></i></p>
</footer>
<!-- partial -->

</div>

</div>

<!-- core:js -->
<script src="{{ asset('assets/backend_assets/js/core.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<!-- endinject -->

<!-- Plugin js for this page -->
<script src="{{ asset('assets/backend_assets/js/flatpickr.min.js') }}"></script>


<script src="{{ asset('assets/backend_assets/js/apexcharts.min.js') }}"></script>

<script src="{{ asset('assets/backend_assets/bower_components/select2/select2.min.js') }}"></script>


<!-- inject:js -->
<script src="{{ asset('assets/backend_assets/js/feather.min.js') }}"></script>


<script src="{{ asset('assets/backend_assets/js/template.js') }}"></script>

<!-- endinject -->

<script src="{{ asset('assets/backend_assets/js/dashboard-light.js') }}"></script>

{{-- <script src="https://www.nobleui.com/html/template/assets/vendors/datatables.net/jquery.dataTables.js"></script> --}}
<script src="{{ asset('assets/backend_assets/js/jquery.dataTables.js') }}"></script>
{{-- <script src="https://www.nobleui.com/html/template/assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script> --}}
<script src="{{ asset('assets/backend_assets/js/dataTables.bootstrap5.js') }}"></script>
<script src="{{ asset('assets/backend_assets/assets/js/sweetalert.js') }}"></script>

<script src="{{ asset('assets/backend_assets/js/data-table.js') }}"></script>
{{-- Admin lists: select all + delete selected, and the duplicate (copy) icon. --}}
<script>
    window.BM_LIST = {
        duplicate: @json(app(\App\Services\Records\RecordDuplicator::class)->allowedFor(Auth::user())),
        duplicateUrl: @json(route('records.duplicate', ['resource' => '__RESOURCE__', 'id' => 0])).replace(/\/0$/, '/__ID__'),
        csrf: @json(csrf_token())
    };
</script>
<script src="{{ asset('assets/backend_assets/js/list-actions.js') }}?v={{ @filemtime(public_path('assets/backend_assets/js/list-actions.js')) }}"></script>
<script>
    // all select2 ids
    $('.select_searchable').select2({
        width: '100%',
    });

    $('.modal').on('shown.bs.modal', function() {
        $(this).find('.select_searchable').select2({
            dropdownParent: $(this)
        });
    });

    // Select2 height and alignment match the normal inputs: see .select2-container in wanran.css.
</script>

{{-- sweet alert global delete alert --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.delete-prompt-form');
        forms.forEach(function(form) {
            const btn = form.querySelector('.delete-prompt-btn-class');
            if (!btn) return;
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#00c194',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        const restoreForms = document.querySelectorAll('.restore-prompt-form');
        restoreForms.forEach(function(form) {
            const btn = form.querySelector('.restore-prompt-btn-class');
            if (!btn) return;
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Restore this record?',
                    text: "It will be moved back out of the trash.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#00c194',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, restore it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Re-run feather for dashboard icons injected in page content
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        // Enable Bootstrap tooltips (e.g. period filter tip icon)
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                new bootstrap.Tooltip(el);
            });
        }
    });
</script>

@include('partials.remove_service_worker')

@yield('extra_scripts')
@include('partials.sweetalert')
{{-- @include('partials.mobile_bottom_nav') --}}
@include('partials.page_loader')
@include('partials.logout_form')
</body>


</html>
