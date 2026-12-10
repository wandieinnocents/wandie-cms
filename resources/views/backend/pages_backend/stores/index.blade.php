@extends('backend.layouts_backend.master2')

@section('title')
    Stores Management
@endsection

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">Stores Management</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @include('backend.pages_backend.menu.partials.stores_navigation')
        </div>
    </div>
    {{-- End Header --}}

    <div class="row">
        {{-- Stock Alerts Section --}}
        @if (Auth::user()->can('view-running-out-of-stock-products') || 
             Auth::user()->can('view-out-of-stock-products') ||
             Auth::user()->hasRole('Super Admin'))
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header py-2">
                    <h6 class="mb-0">
                        <i class="link-icon" data-feather="alert-triangle"></i>
                        Stock Alerts
                    </h6>
                </div>
                <div class="card-body py-2">
                    <div class="row g-2">
                        @if (Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6">
                            <a href="/admin/stock/products/running_out_of_stock" class="text-decoration-none">
                                <div class="card border-warning h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="alert-circle" class="text-warning"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Running out of Stock</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if (Auth::user()->can('view-out-of-stock-products') || Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6">
                            <a href="/admin/stock/products/out_of_stock" class="text-decoration-none">
                                <div class="card border-danger h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="x-circle" class="text-danger"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Out of Stock</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Stock Reconciliation Section --}}
        @if (Auth::user()->can('stock-reconciliation-create') || 
             Auth::user()->can('stock-reconciliation-list') ||
             Auth::user()->can('view-product-stock-reconciliations') ||
             Auth::user()->can('edit-product-stock-reconciliation') ||
             Auth::user()->can('view-product-stock-reconciliation-details') ||
             Auth::user()->can('delete-product-stock-reconciliation') ||
             Auth::user()->hasRole('Super Admin'))
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header py-2">
                    <h6 class="mb-0">
                        <i class="link-icon" data-feather="refresh-cw"></i>
                        Stock Reconciliation
                    </h6>
                </div>
                <div class="card-body py-2">
                    <div class="row g-2">
                        @if (Auth::user()->can('stock-reconciliation-create') || Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6">
                            <a href="/admin/product_stock_reconciliation/create" class="text-decoration-none">
                                <div class="card border-success h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="plus" class="text-success"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Reconcile Stock</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if (Auth::user()->can('stock-reconciliation-list') || 
                             Auth::user()->can('stock-reconciliation-create') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6">
                            <a href="/admin/product_stock_reconciliation" class="text-decoration-none">
                                <div class="card border-info h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="list" class="text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">View All Reconciliations</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Reports Section --}}
        @if (Auth::user()->can('view-running-out-of-stock-products') || 
             Auth::user()->can('view-out-of-stock-products') || 
             Auth::user()->can('stock-reconciliation-create') || 
             Auth::user()->can('stock-reconciliation-list') ||
             Auth::user()->can('view-product-stock-reconciliations') ||
             Auth::user()->can('edit-product-stock-reconciliation') ||
             Auth::user()->can('view-product-stock-reconciliation-details') ||
             Auth::user()->can('delete-product-stock-reconciliation') ||
             Auth::user()->can('view-stock-sheets') ||
             Auth::user()->can('view-stock-movements') ||
             Auth::user()->can('view-stock-valuation') ||
             Auth::user()->can('view-stock-by-branch') ||
             Auth::user()->hasRole('Super Admin'))
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header py-2">
                    <h6 class="mb-0">
                        <i class="link-icon" data-feather="file-text"></i>
                        Reports
                    </h6>
                </div>
                <div class="card-body py-2">
                    <div class="row g-2">
                        {{-- Stock Sheets --}}
                        @if (Auth::user()->can('view-running-out-of-stock-products') || 
                             Auth::user()->can('view-out-of-stock-products') || 
                             Auth::user()->can('stock-reconciliation-create') || 
                             Auth::user()->can('stock-reconciliation-list') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->can('view-stock-sheets') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6 col-lg-4">
                            <a href="/admin/stores/stock_sheets" class="text-decoration-none">
                                <div class="card border-primary h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="file-text" class="text-primary"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Stock Sheets</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        {{-- Stock Movements: hidden for now.
                        @if (Auth::user()->can('view-running-out-of-stock-products') || 
                             Auth::user()->can('view-out-of-stock-products') || 
                             Auth::user()->can('stock-reconciliation-create') || 
                             Auth::user()->can('stock-reconciliation-list') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->can('view-stock-movements') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6 col-lg-4">
                            <a href="/admin/stores/stock_movements" class="text-decoration-none">
                                <div class="card border-secondary h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="activity" class="text-secondary"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Stock Movements</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif--}}

                        {{-- Stock Valuation: hidden for now.
                        @if (Auth::user()->can('view-running-out-of-stock-products') || 
                             Auth::user()->can('view-out-of-stock-products') || 
                             Auth::user()->can('stock-reconciliation-create') || 
                             Auth::user()->can('stock-reconciliation-list') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->can('view-stock-valuation') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6 col-lg-4">
                            <a href="/admin/stores/stock_valuation" class="text-decoration-none">
                                <div class="card border-warning h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="dollar-sign" class="text-warning"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Stock Valuation</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif--}}

                        {{-- Branches are out of the product/stock workflow for now.
                        @if (Auth::user()->can('view-running-out-of-stock-products') || 
                             Auth::user()->can('view-out-of-stock-products') || 
                             Auth::user()->can('stock-reconciliation-create') || 
                             Auth::user()->can('stock-reconciliation-list') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->can('view-stock-by-branch') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6 col-lg-4">
                            <a href="/admin/stores/stock_by_branch" class="text-decoration-none">
                                <div class="card border-info h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="map-pin" class="text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Stock by Branch</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif--}}

                        {{-- Product Expiry --}}
                        @if (Auth::user()->can('view-running-out-of-stock-products') || 
                             Auth::user()->can('view-out-of-stock-products') || 
                             Auth::user()->can('stock-reconciliation-create') || 
                             Auth::user()->can('stock-reconciliation-list') ||
                             Auth::user()->can('view-product-stock-reconciliations') ||
                             Auth::user()->can('edit-product-stock-reconciliation') ||
                             Auth::user()->can('view-product-stock-reconciliation-details') ||
                             Auth::user()->can('delete-product-stock-reconciliation') ||
                             Auth::user()->can('view-stock-sheets') ||
                             Auth::user()->hasRole('Super Admin'))
                        <div class="col-md-6 col-lg-4">
                            <a href="/admin/stores/product_expiry" class="text-decoration-none">
                                <div class="card border-danger h-100 hover-shadow mb-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i data-feather="clock" class="text-danger"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">Product Expiry</h6>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i data-feather="chevron-right" class="text-muted"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection

@section('extra_styles')
<style>
    .hover-shadow {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .hover-shadow:hover {
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important;
        transform: translateY(-1px);
    }
    .card-header h6 {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
    }
</style>
@endsection

@section('extra_scripts')
<script>
    // Initialize Feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>
@endsection
