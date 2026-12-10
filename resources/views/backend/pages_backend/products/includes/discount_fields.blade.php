{{-- Discount off the selling price. Pass $product on edit. Hidden with the other price fields when the item has variants.
     A discount category is picked first; the discount type and value follow. --}}
@php
    $product = $product ?? null;
    $dCategory = old('discount_category_id', $product->discount_category_id ?? '');
    $dType = old('discount_type', $product->discount_type ?? '');
    $dValue = old('discount_value', $product->discount_value ?? '');
    $dStart = old('discount_starts_at', optional($product->discount_starts_at ?? null)->format('Y-m-d'));
    $dEnd = old('discount_ends_at', optional($product->discount_ends_at ?? null)->format('Y-m-d'));
    $discountCategories = \App\Models\DiscountCategory::query()
        ->where(fn ($q) => $q->where('is_active', true)->when($dCategory, fn ($q2) => $q2->orWhere('id', $dCategory)))
        ->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);
@endphp
{{-- The product form's row uses row-cols-*, which would squeeze this into one column: always span the full row. --}}
<div class="col-12 product-no-variant-field" id="product-discount-field" style="flex: 0 0 100%; width: 100%; max-width: 100%;">
    <div class="card border mb-3">
        <div class="card-body">
            <h6 class="card-title mb-1">Discount <span class="text-muted fw-normal small">(optional)</span></h6>
            <p class="text-muted small mb-3">Choose a discount category, then take a percentage or a fixed amount off the selling price. Leave the dates empty for a discount that runs until you remove it.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="discount_category_id" class="form-label">Discount Category</label>
                    <select name="discount_category_id" id="discount_category_id" class="form-select select_searchable">
                        <option value="">No discount</option>
                        @foreach ($discountCategories as $category)
                            <option value="{{ $category->id }}" @selected((string) $dCategory === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @if ($discountCategories->isEmpty())
                        <small class="text-muted">No discount categories yet.
                            @can('discount-category-create')<a href="{{ route('discount_categories.create') }}" target="_blank" rel="noopener">Add one</a> first.@endcan
                        </small>
                    @endif
                    @error('discount_category_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="discount_type" class="form-label">Discount Type</label>
                    <select name="discount_type" id="discount_type" class="form-select">
                        <option value="">Choose a type</option>
                        @foreach (\App\Models\Product::DISCOUNT_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected($dType === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('discount_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="discount_value" class="form-label">Discount Value</label>
                    <input type="number" min="1" step="1" name="discount_value" id="discount_value" value="{{ $dValue }}" class="form-control">
                    @error('discount_value')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="discount_starts_at" class="form-label">Starts On</label>
                    <input type="date" name="discount_starts_at" id="discount_starts_at" value="{{ $dStart }}" class="form-control">
                    @error('discount_starts_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="discount_ends_at" class="form-label">Ends On</label>
                    <input type="date" name="discount_ends_at" id="discount_ends_at" value="{{ $dEnd }}" class="form-control">
                    @error('discount_ends_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <p class="small mb-0 mt-3" id="discount_preview" aria-live="polite"></p>
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var category = document.getElementById('discount_category_id');
            var type = document.getElementById('discount_type');
            var value = document.getElementById('discount_value');
            var start = document.getElementById('discount_starts_at');
            var end = document.getElementById('discount_ends_at');
            var price = document.querySelector('input[name="product_selling_price"]');
            var preview = document.getElementById('discount_preview');
            if (!category || !type || !value || !preview) return;
            var money = function (n) { return 'UGX ' + Math.round(n).toLocaleString(); };

            function refresh() {
                // No category means no discount: the other fields wait for a category.
                var hasCategory = category.value !== '';
                type.disabled = !hasCategory;
                if (!hasCategory) { type.value = ''; }
                var on = hasCategory && type.value !== '';
                value.disabled = !on; start.disabled = !on; end.disabled = !on;
                value.max = type.value === 'percent' ? 100 : '';
                var p = parseFloat(price && price.value) || 0, v = parseFloat(value.value) || 0;
                if (!on || !p || !v) { preview.textContent = ''; return; }
                var off = type.value === 'percent' ? p * Math.min(v, 100) / 100 : Math.min(v, p);
                preview.innerHTML = 'Customers pay <strong>' + money(p - off) + '</strong> instead of ' + money(p) + ' (' + money(off) + ' off).';
            }
            $(category).on('change', refresh);
            [type, value].forEach(function (el) { el.addEventListener('input', refresh); el.addEventListener('change', refresh); });
            if (price) price.addEventListener('input', refresh);
            refresh();
        });
    </script>
@endonce
