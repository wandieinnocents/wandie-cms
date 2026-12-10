{{-- Catalog button + modal. Pass $modalId and $catalogGroup (brands|units|inventory|purchases|stores). --}}
@php
    $modalId = $modalId ?? 'catalogNavigationModal';
    $catalogGroup = $catalogGroup ?? 'inventory';

    $showCatalog = is_module_active(10) && (
        ($catalogGroup === 'brands' && (Auth::user()->can('brand-create') || Auth::user()->can('brand-list'))) ||
        ($catalogGroup === 'units' && (Auth::user()->can('unit-create') || Auth::user()->can('unit-list'))) ||
        ($catalogGroup === 'inventory' && (
            Auth::user()->can('parent-product-category-create') || Auth::user()->can('parent-product-category-list') ||
            Auth::user()->can('product-category-create') || Auth::user()->can('product-category-list') ||
            Auth::user()->can('product-create') || Auth::user()->can('product-list') ||
            (is_price_type_enabled() && (Auth::user()->can('price-type-create') || Auth::user()->can('price-type-list')))
        )) ||
        ($catalogGroup === 'purchases' && (
            Auth::user()->can('purchase-create') || Auth::user()->can('purchase-list') ||
            Auth::user()->can('purchase-edit') || Auth::user()->can('purchase-delete') ||
            Auth::user()->can('purchase-view') || Auth::user()->hasRole('Super Admin')
        )) ||
        ($catalogGroup === 'stores' && (
            Auth::user()->can('view-running-out-of-stock-products') || Auth::user()->can('view-out-of-stock-products') ||
            Auth::user()->can('stock-reconciliation-create') || Auth::user()->can('stock-reconciliation-list') ||
            Auth::user()->can('view-product-stock-reconciliations') || Auth::user()->can('edit-product-stock-reconciliation') ||
            Auth::user()->can('view-product-stock-reconciliation-details') || Auth::user()->can('delete-product-stock-reconciliation') ||
            Auth::user()->can('view-stock-sheets') || Auth::user()->can('view-stock-movements') ||
            Auth::user()->can('view-stock-valuation') || Auth::user()->can('view-stock-by-branch') ||
            Auth::user()->hasRole('Super Admin')
        ))
    );
@endphp

@if ($showCatalog)
    <button type="button" class="btn btn-outline-secondary btn-icon-text me-2 mb-2 mb-md-0"
        data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
        <i class="btn-icon-prepend" data-feather="grid"></i>
        Catalog
    </button>

    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="{{ $modalId }}Label">Catalog</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('backend.pages_backend.menu.partials.catalog_menu_list', ['catalogGroup' => $catalogGroup])
                </div>
            </div>
        </div>
    </div>

    <style>
        #{{ $modalId }} .hover-shadow { transition: all 0.2s ease; cursor: pointer; }
        #{{ $modalId }} .hover-shadow:hover {
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important;
            transform: translateY(-1px);
        }
        .catalog-section-tip { cursor: help; line-height: 1; }
    </style>

    <script>
        document.getElementById(@json($modalId))?.addEventListener('shown.bs.modal', function(modalEl) {
            if (typeof feather !== 'undefined') { feather.replace(); }
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                modalEl.target.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                    bootstrap.Tooltip.getOrCreateInstance(el);
                });
            }
        });
    </script>
@endif
