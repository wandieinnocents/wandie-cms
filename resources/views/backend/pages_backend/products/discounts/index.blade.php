@extends('backend.layouts_backend.master2')

@section('title')
    Product Discounts
@endsection

@section('content')
    @php
        $statusBadge = ['running' => 'bg-success', 'scheduled' => 'bg-info', 'ended' => 'bg-secondary'];
        $statusLabel = ['running' => 'Running', 'scheduled' => 'Scheduled', 'ended' => 'Ended'];
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Product Discounts</h4>
            <p class="text-muted mb-0">{{ $counts['running'] }} running · {{ $counts['all'] }} in total</p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('product-edit')
                <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#discountModal" data-discount-new>
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Discount
                </button>
            @endcan
            @can('product-list')
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="package"></i>
                    All Products
                </a>
            @endcan
        </div>
    </div>

    @include('partials.cms.alerts')
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('products.discounts.index') }}" class="row mb-3">
                <div class="col-md-3 mb-2">
                    <select name="category" class="form-select select_searchable" aria-label="Filter by discount category">
                        <option value="">All categories</option>
                        @foreach ($discountCategories as $dc)
                            <option value="{{ $dc->id }}" @selected($categoryId === $dc->id)>{{ $dc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search by product name or code" aria-label="Search" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All discounts</option>
                        @foreach ($statusLabel as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
                <div class="col-md-2 mb-2"><a href="{{ route('products.discounts.index') }}" class="btn btn-secondary w-100">Clear</a></div>
            </form>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th class="text-end">Price</th>
                            <th>Discount Category</th>
                            <th>Discount</th>
                            <th class="text-end">Sale Price</th>
                            <th>Runs</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $product)
                            @php $state = $product->discount_status; @endphp
                            <tr>
                                <td>{{ $records->firstItem() + $loop->index }}</td>
                                <td style="white-space:normal;">
                                    <strong>{{ $product->product_name }}</strong>
                                    <br><small class="text-muted">{{ $product->product_code }}@if ($product->unit) · {{ $product->unit->unit_name }}@endif</small>
                                </td>
                                <td>{{ $product->product_category->product_category_name ?? '' }}</td>
                                <td class="text-end">{{ number_format((int) $product->product_selling_price) }}</td>
                                <td>{{ $product->discountCategory->name ?? '' }}</td>
                                <td>{{ $product->discount_label }}</td>
                                <td class="text-end fw-semibold">{{ number_format((int) $product->product_selling_price - $product->discount_amount) }}</td>
                                <td class="small">
                                    {{ $product->discount_starts_at ? $product->discount_starts_at->format('d M Y') : 'Now' }}
                                    to {{ $product->discount_ends_at ? $product->discount_ends_at->format('d M Y') : 'no end date' }}
                                </td>
                                <td><span class="badge {{ $statusBadge[$state] ?? 'bg-secondary' }}">{{ $statusLabel[$state] ?? $state }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @can('product-edit')
                                            <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit discount" aria-label="Edit discount"
                                                data-bs-toggle="modal" data-bs-target="#discountModal"
                                                data-discount-edit="{{ route('products.discounts.update', $product->id) }}"
                                                data-name="{{ $product->product_name }}"
                                                data-price="{{ (int) $product->product_selling_price }}"
                                                data-category="{{ $product->discount_category_id }}"
                                                data-type="{{ $product->discount_type }}"
                                                data-value="{{ $product->discount_value }}"
                                                data-start="{{ optional($product->discount_starts_at)->format('Y-m-d') }}"
                                                data-end="{{ optional($product->discount_ends_at)->format('Y-m-d') }}">
                                                <i class="btn-icon-prepend" data-feather="edit"></i>
                                            </button>
                                            <form action="{{ route('products.discounts.destroy', $product->id) }}" method="POST" class="js-swal-confirm"
                                                data-swal-title="Remove this discount?" data-swal-text="{{ $product->product_name }} goes back to its normal price."
                                                data-swal-confirm="Yes, remove it">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0" title="Remove discount" aria-label="Remove discount">
                                                    <i class="btn-icon-prepend" data-feather="x-circle"></i>
                                                </button>
                                            </form>
                                        @endcan
                                        @can('product-edit')
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-secondary btn-icon mb-2 mb-md-0" title="Open product" aria-label="Open product">
                                                <i class="btn-icon-prepend" data-feather="external-link"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted py-4">No discounted products{{ $status || $search ? ' match this search' : ' yet' }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>

    @can('product-edit')
        {{-- One dialog for adding a discount to a product and for editing an existing one. --}}
        <div class="modal fade" id="discountModal" tabindex="-1" aria-labelledby="discountModalTitle" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('products.discounts.store') }}" class="modal-content" id="discountForm">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="discountMethod">
                    <div class="modal-header">
                        <h5 class="modal-title" id="discountModalTitle">Add Discount</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3" id="discountProductPick">
                            <label for="discount_product_id" class="form-label required">Product</label>
                            <select name="product_id" id="discount_product_id" class="form-select select_searchable">
                                <option value="">Select a product</option>
                                @foreach ($productOptions as $option)
                                    <option value="{{ $option->id }}" data-price="{{ (int) $option->product_selling_price }}">
                                        {{ $option->product_name }} (UGX {{ number_format((int) $option->product_selling_price) }}){{ $option->discount_type ? ' · has a discount' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="fw-semibold mb-3 d-none" id="discountProductName"></p>
                        <div class="mb-3">
                            <label for="m_discount_category_id" class="form-label required">Discount Category</label>
                            <select name="discount_category_id" id="m_discount_category_id" class="form-select" required>
                                <option value="">Select a discount category</option>
                                @foreach ($discountCategories as $dc)
                                    <option value="{{ $dc->id }}" @disabled(! $dc->is_active)>{{ $dc->name }}{{ $dc->is_active ? '' : ' (inactive)' }}</option>
                                @endforeach
                            </select>
                            @if ($discountCategories->isEmpty())
                                <small class="text-muted">No discount categories yet.
                                    @can('discount-category-create')<a href="{{ route('discount_categories.create') }}">Add one</a> first.@endcan
                                </small>
                            @endif
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label for="m_discount_type" class="form-label required">Discount Type</label>
                                <select name="discount_type" id="m_discount_type" class="form-select" required>
                                    @foreach (\App\Models\Product::DISCOUNT_TYPES as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="m_discount_value" class="form-label required">Discount Value</label>
                                <input type="number" min="1" step="1" name="discount_value" id="m_discount_value" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label for="m_discount_starts_at" class="form-label">Starts On</label>
                                <input type="date" name="discount_starts_at" id="m_discount_starts_at" class="form-control">
                            </div>
                            <div class="col-6">
                                <label for="m_discount_ends_at" class="form-label">Ends On</label>
                                <input type="date" name="discount_ends_at" id="m_discount_ends_at" class="form-control">
                            </div>
                        </div>
                        <p class="small text-muted mt-3 mb-0" id="m_discount_preview" aria-live="polite"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Discount</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection

@section('extra_scripts')
    <script>
        (function () {
            var form = document.getElementById('discountForm');
            if (!form) return;
            var storeUrl = form.action;
            var title = document.getElementById('discountModalTitle');
            var method = document.getElementById('discountMethod');
            var pick = document.getElementById('discountProductPick');
            var productSelect = document.getElementById('discount_product_id');
            var nameLine = document.getElementById('discountProductName');
            var category = document.getElementById('m_discount_category_id');
            var type = document.getElementById('m_discount_type');
            var value = document.getElementById('m_discount_value');
            var start = document.getElementById('m_discount_starts_at');
            var end = document.getElementById('m_discount_ends_at');
            var preview = document.getElementById('m_discount_preview');
            var price = 0;
            var money = function (n) { return 'UGX ' + Math.round(n).toLocaleString(); };

            function refresh() {
                value.max = type.value === 'percent' ? 100 : (price > 1 ? price - 1 : '');
                var v = parseFloat(value.value) || 0;
                if (!price || !v) { preview.textContent = ''; return; }
                var off = type.value === 'percent' ? price * Math.min(v, 100) / 100 : Math.min(v, price);
                preview.innerHTML = 'Customers pay <strong>' + money(price - off) + '</strong> instead of ' + money(price) + '.';
            }

            document.querySelectorAll('[data-discount-new]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = storeUrl; method.value = 'POST'; title.textContent = 'Add Discount';
                    pick.classList.remove('d-none'); productSelect.required = true; nameLine.classList.add('d-none');
                    category.value = ''; type.value = 'percent'; value.value = ''; start.value = ''; end.value = ''; price = 0; refresh();
                });
            });
            document.querySelectorAll('[data-discount-edit]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = btn.dataset.discountEdit; method.value = 'PUT'; title.textContent = 'Edit Discount';
                    pick.classList.add('d-none'); productSelect.required = false;
                    nameLine.textContent = btn.dataset.name; nameLine.classList.remove('d-none');
                    category.value = btn.dataset.category || ''; type.value = btn.dataset.type; value.value = btn.dataset.value; start.value = btn.dataset.start || ''; end.value = btn.dataset.end || '';
                    price = parseFloat(btn.dataset.price) || 0; refresh();
                });
            });
            $(productSelect).on('change', function () {
                var opt = productSelect.options[productSelect.selectedIndex];
                price = parseFloat(opt && opt.dataset.price) || 0; refresh();
            });
            [type, value].forEach(function (el) { el.addEventListener('input', refresh); el.addEventListener('change', refresh); });
            // Select2 inside the dialog needs the dialog as its parent to be searchable there.
            $('#discountModal').on('shown.bs.modal', function () {
                $(productSelect).select2({ dropdownParent: $('#discountModal'), width: '100%' });
            });
        })();
    </script>
@endsection
