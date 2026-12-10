@extends('backend.layouts_backend.master2')

@section('title')
    Product Expiry
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Product Expiry</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('product_expiry.print', request()->all()) }}" target="_blank">
                <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="printer"></i>
                    Print PDF
                </button>
            </a>

            @include('backend.pages_backend.menu.partials.stores_navigation')
        </div>
    </div>

    {{-- end header --}}

    {{-- filters --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('product_expiry.index') }}">
                <div class="row">
{{-- Branches are out of the product/stock workflow for now.
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Branch</label>
                            <select name="branch_id" id="branch_id" class="form-select select_searchable">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
--}}                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="parent_category_id" class="form-label">Parent Category</label>
                            <select name="parent_category_id" id="parent_category_id" class="form-select select_searchable">
                                <option value="">All Categories</option>
                                @foreach($parent_categories as $category)
                                    <option value="{{ $category->id }}" {{ request('parent_category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->parent_product_category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select select_searchable">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->product_category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="brand_id" class="form-label">Brand</label>
                            <select name="brand_id" id="brand_id" class="form-select select_searchable">
                                <option value="">All Brands</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="{{ route('product_expiry.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- end filters --}}

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="productExpiryTable" class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Code</th>
                            <th>Name</th>
                            {{-- <th>Branch</th> --}}
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Expiry Date</th>
                            <th>Days Until Expiry</th>
                            <th>Status</th>
                            <th>Stock Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $key => $product)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $product->product_code ?? 'N/A' }}</td>
                                <td>{{ $product->product_name ?? 'N/A' }}</td>
                                {{-- Branch cell: Branches are out of the product/stock workflow for now --}}
                                <td>{{ $product->product_category->product_category_name ?? 'N/A' }}</td>
                                <td>{{ $product->brand->brand_name ?? 'N/A' }}</td>
                                <td>{{ short_date($product->product_expiry_date) ?? 'N/A' }}</td>
                                <td>
                                    @if($product->is_expired)
                                        <span class="badge bg-danger">Expired {{ abs($product->days_until_expiry) }} days ago</span>
                                    @elseif($product->is_expiring_soon)
                                        <span class="badge bg-warning">{{ $product->days_until_expiry }} days</span>
                                    @else
                                        <span class="badge bg-info">{{ $product->days_until_expiry }} days</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->is_expired)
                                        <span class="badge bg-danger">Expired</span>
                                    @elseif($product->is_expiring_soon)
                                        <span class="badge bg-warning">Expiring Soon</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->hasVariants())
                                        <span class="badge bg-info">{{ $product->calculated_stock }}</span>
                                        <small class="text-muted d-block">({{ $product->product_variants->count() }} variants)</small>
                                    @else
                                        <span class="badge {{ $product->calculated_stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $product->calculated_stock }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No products with expiry dates found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
<script>
    $(document).ready(function() {
        // Wait a bit to ensure any global scripts have finished
        setTimeout(function() {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#productExpiryTable')) {
                $('#productExpiryTable').DataTable().destroy();
            }
            
            // Initialize DataTable - sort by expiry date (column 6)
            $('#productExpiryTable').DataTable({
                order: [[6, 'asc']], // Sort by expiry date (ascending - soonest first)
                pageLength: 25
            });
        }, 100);
    });
</script>
@endsection
