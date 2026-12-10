@extends('backend.layouts_backend.master2')

@section('title')
    {{ $product->product_name }} | Product Details
@endsection

@php
    $dash = '—';
    $missing = asset('assets/backend_assets/assets/images/nodata/missing.png');
    $currency = config('shop.currency', 'UGX');
    $money = fn ($v) => $v === null || $v === '' ? $dash : $currency.' '.number_format((float) $v);
    $isService = ($product->product_type ?? 'product') === 'service';

    // Images: the main image is a JSON-encoded URL, the gallery a JSON list of URLs.
    $mainImage = $product->product_image ? json_decode($product->product_image, true) : null;
    $mainImage = is_string($mainImage) ? $mainImage : null;
    $gallery = $product->product_image_gallery ? json_decode($product->product_image_gallery, true) : [];
    $gallery = is_array($gallery) ? array_values(array_filter($gallery, 'is_string')) : [];
    $photos = array_values(array_unique(array_merge($mainImage ? [$mainImage] : [], $gallery)));

    // Status
    if ($product->trashed()) {
        [$statusText, $statusClass] = ['Inactive (deleted)', 'pd-pill-muted'];
    } elseif ($product->product_status == 1) {
        [$statusText, $statusClass] = ['Active', 'pd-pill-success'];
    } else {
        [$statusText, $statusClass] = ['In Active', 'pd-pill-danger'];
    }

    // Margin on the regular selling price.
    $cost = (float) $product->product_cost_price;
    $selling = (float) $product->product_selling_price;
    $margin = $cost > 0 && $selling > 0 ? $selling - $cost : null;
    $marginPct = $margin !== null ? round($margin / $selling * 100, 1) : null;

    // Stock level
    $qty = (int) ($product->product_stock_quantity ?? 0);
    $alert = $product->product_stock_alert;
    if ($isService) {
        [$stockText, $stockClass] = ['Not tracked', 'pd-pill-muted'];
    } elseif ($qty <= 0) {
        [$stockText, $stockClass] = ['Out of stock', 'pd-pill-danger'];
    } elseif ($alert !== null && $alert !== '' && $qty <= (int) $alert) {
        [$stockText, $stockClass] = ['Running low', 'pd-pill-warning'];
    } else {
        [$stockText, $stockClass] = ['In stock', 'pd-pill-success'];
    }

    $hasDiscount = $product->hasDiscount();
    $discountStatus = $hasDiscount ? $product->discount_status : null;
    $discountClass = ['running' => 'pd-pill-success', 'scheduled' => 'pd-pill-info', 'ended' => 'pd-pill-muted'][$discountStatus] ?? 'pd-pill-muted';

    $userName = fn ($id) => $id ? (get_user_fullname_temporary($id) ?: $dash) : $dash;
    $prices = $product->product_prices ?? collect();
@endphp

@section('content')
    {{-- Header --}}
    <div class="card pd-hero mb-4">
        <div class="card-body d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div class="min-w-0">
                <nav class="pd-crumbs" aria-label="Category">
                    <span>{{ $product->parent_product_category->parent_product_category_name ?? 'No parent category' }}</span>
                    @if ($product->product_category)
                        <i data-feather="chevron-right"></i><span>{{ $product->product_category->product_category_name }}</span>
                    @endif
                    @if ($product->product_sub_category)
                        <i data-feather="chevron-right"></i><span>{{ $product->product_sub_category->product_sub_category_name }}</span>
                    @endif
                </nav>
                <h3 class="pd-title">{{ $product->product_name }}</h3>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="pd-code">{{ $product->product_code ?: $dash }}</span>
                    <span class="pd-pill {{ $statusClass }}">{{ $statusText }}</span>
                    <span class="pd-pill {{ $isService ? 'pd-pill-info' : 'pd-pill-primary' }}">{{ $isService ? 'Service' : 'Product' }}</span>
                    @if ($product->brand)
                        <span class="pd-meta"><i data-feather="tag"></i>{{ $product->brand->brand_name }}</span>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <a href="{{ $product->trashed() ? route('products.inactive_products') : route('products.index') }}" class="btn pd-btn-ghost btn-icon-text">
                    <i class="btn-icon-prepend" data-feather="arrow-left"></i> Back to list
                </a>
                @if (! $product->trashed())
                    @can('product-create')
                        <form action="{{ route('records.duplicate', ['resource' => 'products', 'id' => $product->id]) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn pd-btn-ghost btn-icon-text">
                                <i class="btn-icon-prepend" data-feather="copy"></i> Duplicate
                            </button>
                        </form>
                    @endcan
                    @can('product-edit')
                        <a href="{{ route('products.edit', $product->id) }}" class="btn pd-btn-solid btn-icon-text">
                            <i class="btn-icon-prepend" data-feather="edit-2"></i> Edit product
                        </a>
                    @endcan
                @endif
            </div>
        </div>
    </div>

    {{-- Key figures --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="pd-stat pd-stat-primary">
                <div class="pd-stat-icon pd-tone-primary"><i data-feather="dollar-sign"></i></div>
                <div class="min-w-0">
                    <div class="pd-stat-label">Selling price</div>
                    <div class="pd-figure">{{ $money($product->effective_price) }}</div>
                    @if ($product->discountIsRunning())
                        <div class="pd-stat-note"><s>{{ $money($product->product_selling_price) }}</s> · {{ $product->discount_label }}</div>
                    @else
                        <div class="pd-stat-note">{{ $product->tax_rate ? 'Tax '.rtrim(rtrim(number_format((float) $product->tax_rate, 2), '0'), '.').'%' : 'No tax set' }}</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pd-stat pd-stat-info">
                <div class="pd-stat-icon pd-tone-info"><i data-feather="trending-up"></i></div>
                <div class="min-w-0">
                    <div class="pd-stat-label">Margin</div>
                    <div class="pd-figure {{ $margin !== null && $margin < 0 ? 'text-danger' : '' }}">{{ $margin !== null ? $money($margin) : $dash }}</div>
                    <div class="pd-stat-note">{{ $margin !== null ? $marginPct.'% · cost '.$money($cost) : 'Add a cost price to see it' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pd-stat pd-stat-success">
                <div class="pd-stat-icon pd-tone-success"><i data-feather="package"></i></div>
                <div class="min-w-0">
                    <div class="pd-stat-label">Stock</div>
                    <div class="pd-figure">{{ $isService ? $dash : number_format($qty) }} @unless ($isService)<small>{{ $product->unit->unit_name ?? '' }}</small>@endunless</div>
                    <div class="pd-stat-note"><span class="pd-pill pd-pill-sm {{ $stockClass }}">{{ $stockText }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="pd-stat pd-stat-warning">
                <div class="pd-stat-icon pd-tone-warning"><i data-feather="percent"></i></div>
                <div class="min-w-0">
                    <div class="pd-stat-label">Discount</div>
                    <div class="pd-figure">{{ $hasDiscount ? $product->discount_label : 'None' }}</div>
                    <div class="pd-stat-note">
                        @if ($hasDiscount)
                            <span class="pd-pill pd-pill-sm {{ $discountClass }}">{{ ucfirst($discountStatus) }}</span>
                        @else
                            Sold at full price
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Images --}}
        <div class="col-lg-5 col-xl-4">
            <div class="card pd-card pd-card-pink pd-side">
                <div class="card-body">
                    <div class="pd-section-title"><i data-feather="image"></i> Images
                        @if ($photos)<span class="ms-auto pd-section-count">{{ count($photos) }}</span>@endif
                    </div>
                    <div class="pd-viewer" id="pdViewer">
                        <div class="pd-stage">
                            @if ($photos)
                                <img src="{{ asset($photos[0]) }}" alt="{{ $product->product_name }}" id="pdStageImg"
                                    onerror="this.onerror=null;this.src='{{ $missing }}';" title="Click to view full size">
                                @if (count($photos) > 1)
                                    <button type="button" class="pd-nav pd-prev" aria-label="Previous image"><i data-feather="chevron-left"></i></button>
                                    <button type="button" class="pd-nav pd-next" aria-label="Next image"><i data-feather="chevron-right"></i></button>
                                @endif
                                <span class="pd-counter"><span id="pdIndex">1</span> / {{ count($photos) }}</span>
                                <button type="button" class="pd-zoom" aria-label="View full size" title="View full size"><i data-feather="maximize-2"></i></button>
                            @else
                                <div class="pd-empty">
                                    <i data-feather="image"></i>
                                    <div>No images for this product yet</div>
                                </div>
                            @endif
                        </div>

                        @if (count($photos) > 1)
                            <div class="pd-thumbs" role="list">
                                @foreach ($photos as $i => $photo)
                                    <button type="button" class="pd-thumb {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" role="listitem"
                                        aria-label="Show image {{ $i + 1 }}">
                                        <img src="{{ asset($photo) }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ $missing }}';">
                                        @if ($i === 0 && $mainImage)<span class="pd-thumb-tag">Main</span>@endif
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if ($photos)
                            <div class="pd-stat-note mt-2">
                                {{ $mainImage ? 'Main image' : 'No main image' }} · {{ count($gallery) }} gallery {{ \Illuminate\Support\Str::plural('image', count($gallery)) }}
                            </div>
                        @endif
                    </div>

                    <div class="pd-barcode">
                        @php getDNS1DBarcodePNG($product->id) @endphp
                        <div>{{ sprintf('%04u', $product->id) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Details --}}
        <div class="col-lg-7 col-xl-8 d-flex flex-column gap-4">
            <div class="card pd-card pd-card-violet">
                <div class="card-body">
                    <div class="pd-section-title"><i data-feather="layers"></i> Classification</div>
                    <dl class="pd-fields">
                        <div><dt>Parent category</dt><dd>{{ $product->parent_product_category->parent_product_category_name ?? $dash }}</dd></div>
                        <div><dt>Category</dt><dd>{{ $product->product_category->product_category_name ?? $dash }}</dd></div>
                        <div><dt>Sub category</dt><dd>{{ $product->product_sub_category->product_sub_category_name ?? $dash }}</dd></div>
                        <div><dt>Brand</dt><dd>{{ $product->brand->brand_name ?? $dash }}</dd></div>
                        <div><dt>Unit</dt><dd>{{ $product->unit->unit_name ?? $dash }}</dd></div>
                        <div><dt>Supplier</dt><dd>{{ $product->supplier->supplier_name ?? $dash }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="card pd-card pd-card-green">
                <div class="card-body">
                    <div class="pd-section-title"><i data-feather="credit-card"></i> Pricing</div>
                    <dl class="pd-fields">
                        <div><dt>Cost price</dt><dd class="pd-num">{{ $money($product->product_cost_price) }}</dd></div>
                        <div><dt>Selling price</dt><dd class="pd-num">{{ $money($product->product_selling_price) }}</dd></div>
                        <div><dt>Tax rate</dt><dd>{{ $product->tax_rate !== null && $product->tax_rate !== '' ? rtrim(rtrim(number_format((float) $product->tax_rate, 2), '0'), '.').'%' : $dash }}</dd></div>
                    </dl>
                    @if ($prices->isNotEmpty())
                        <div class="pd-subhead">Prices by price type</div>
                        <div class="pd-price-types">
                            @foreach ($prices as $productPrice)
                                <div><span>{{ $productPrice->priceType->name ?? 'N/A' }}</span><strong class="pd-num">{{ $money($productPrice->price) }}</strong></div>
                            @endforeach
                        </div>
                    @endif

                    @if ($hasDiscount)
                        <div class="pd-subhead">Discount <span class="pd-pill pd-pill-sm {{ $discountClass }} ms-1">{{ ucfirst($discountStatus) }}</span></div>
                        <dl class="pd-fields">
                            <div><dt>Type</dt><dd>{{ \App\Models\Product::DISCOUNT_TYPES[$product->discount_type] ?? $product->discount_type }}</dd></div>
                            <div><dt>Value</dt><dd>{{ $product->discount_type === 'percent' ? (int) $product->discount_value.'%' : $money($product->discount_value) }}</dd></div>
                            <div><dt>Discount category</dt><dd>{{ $product->discountCategory->name ?? $dash }}</dd></div>
                            <div><dt>Starts</dt><dd>{{ $product->discount_starts_at ? short_date($product->discount_starts_at) : 'Immediately' }}</dd></div>
                            <div><dt>Ends</dt><dd>{{ $product->discount_ends_at ? short_date($product->discount_ends_at) : 'No end date' }}</dd></div>
                            <div><dt>Price after discount</dt><dd class="pd-num">{{ $money($product->effective_price) }}</dd></div>
                        </dl>
                    @endif
                </div>
            </div>

            @unless ($isService)
                <div class="card pd-card pd-card-amber">
                    <div class="card-body">
                        <div class="pd-section-title"><i data-feather="box"></i> Stock</div>
                        <dl class="pd-fields">
                            <div><dt>Quantity in stock</dt><dd class="pd-num">{{ number_format($qty) }} {{ $product->unit->unit_name ?? '' }}</dd></div>
                            <div><dt>Alert level</dt><dd>{{ $alert !== null && $alert !== '' ? number_format((int) $alert) : $dash }}</dd></div>
                            <div><dt>Expiry date</dt><dd>{{ $product->product_expiry_date ? short_date($product->product_expiry_date) : $dash }}</dd></div>
                        </dl>
                    </div>
                </div>
            @endunless

            <div class="card pd-card pd-card-sky">
                <div class="card-body">
                    <div class="pd-section-title"><i data-feather="align-left"></i> Description</div>
                    @if ($product->product_description)
                        <div class="pd-description">{!! nl2br(e($product->product_description)) !!}</div>
                    @else
                        <p class="text-muted mb-0">No description yet.</p>
                    @endif
                </div>
            </div>

            <div class="card pd-card pd-card-slate">
                <div class="card-body">
                    <div class="pd-section-title"><i data-feather="clock"></i> Record</div>
                    <dl class="pd-fields">
                        <div><dt>Registered on</dt><dd>{{ $product->product_created_date ? short_date($product->product_created_date) : $dash }}</dd></div>
                        <div><dt>Created by</dt><dd>{{ $userName($product->created_by) }}</dd></div>
                        <div><dt>Created at</dt><dd>{{ $product->created_at ? $product->created_at->format('d M Y, H:i') : $dash }}</dd></div>
                        <div><dt>Last updated by</dt><dd>{{ $userName($product->updated_by) }}</dd></div>
                        <div><dt>Last updated at</dt><dd>{{ $product->updated_at ? $product->updated_at->format('d M Y, H:i') : $dash }}</dd></div>
                        @if ($product->trashed())
                            <div><dt>Deleted at</dt><dd class="text-danger">{{ $product->deleted_at->format('d M Y, H:i') }}</dd></div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>

    @if ($photos)
        {{-- Full size view --}}
        <div class="modal fade pd-lightbox" id="pdLightbox" tabindex="-1" aria-label="Product images" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header py-2">
                        <span class="small text-muted"><span id="pdLbIndex">1</span> / {{ count($photos) }} · {{ $product->product_name }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ asset($photos[0]) }}" id="pdLbOpen" target="_blank" rel="noopener" class="btn btn-sm btn-light">Open original</a>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body p-0 position-relative">
                        <img src="{{ asset($photos[0]) }}" alt="" id="pdLbImg" onerror="this.onerror=null;this.src='{{ $missing }}';">
                        @if (count($photos) > 1)
                            <button type="button" class="pd-nav pd-prev" aria-label="Previous image"><i data-feather="chevron-left"></i></button>
                            <button type="button" class="pd-nav pd-next" aria-label="Next image"><i data-feather="chevron-right"></i></button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('extra_scripts')
    @if ($photos)
        <script>
            (function () {
                var photos = @json(array_map(fn ($photo) => asset($photo), $photos));
                var current = 0;
                var stage = document.getElementById('pdStageImg');
                var lbImg = document.getElementById('pdLbImg');
                var lbEl = document.getElementById('pdLightbox');
                var thumbs = document.querySelectorAll('.pd-thumb');

                function show(i) {
                    current = (i + photos.length) % photos.length;
                    stage.src = lbImg.src = photos[current];
                    document.getElementById('pdLbOpen').href = photos[current];
                    document.getElementById('pdIndex').textContent = document.getElementById('pdLbIndex').textContent = current + 1;
                    thumbs.forEach(function (t) { t.classList.toggle('active', +t.dataset.index === current); });
                    var active = document.querySelector('.pd-thumb.active');
                    if (active) active.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
                }
                function openLightbox() { bootstrap.Modal.getOrCreateInstance(lbEl).show(); }

                thumbs.forEach(function (t) { t.addEventListener('click', function () { show(+t.dataset.index); }); });
                document.querySelectorAll('.pd-prev').forEach(function (b) { b.addEventListener('click', function (e) { e.stopPropagation(); show(current - 1); }); });
                document.querySelectorAll('.pd-next').forEach(function (b) { b.addEventListener('click', function (e) { e.stopPropagation(); show(current + 1); }); });
                stage.addEventListener('click', openLightbox);
                document.querySelector('.pd-zoom').addEventListener('click', openLightbox);

                // Arrow keys move between images, on the page and in the full size view.
                document.addEventListener('keydown', function (e) {
                    if (photos.length < 2 || /input|textarea|select/i.test(e.target.tagName)) return;
                    if (e.key === 'ArrowLeft') show(current - 1);
                    if (e.key === 'ArrowRight') show(current + 1);
                });
            })();
        </script>
    @endif
@endsection
