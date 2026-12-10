@extends('backend.layouts_backend.master2')

@section('title')
    Stock Valuation Report
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Stock Valuation Report</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('stock_valuation.print', request()->all()) }}" target="_blank">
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
            <form method="GET" action="{{ route('stock_valuation.index') }}">
                <div class="row">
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
                    <div class="col-md-3">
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
                        <a href="{{ route('stock_valuation.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- end filters --}}

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="stockValuationTable" class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Code</th>
                            <th>Name</th>
                            <th>Variant</th>
                            <th>Branch</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th class="text-end">Stock Qty</th>
                            <th class="text-end">Cost Price</th>
                            <th class="text-end">Total Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($valuationData as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item['product_code'] ?? 'N/A' }}</td>
                                <td>{{ $item['product_name'] ?? 'N/A' }}</td>
                                <td>
                                    @if($item['variant_info'])
                                        <small class="text-muted">{{ $item['variant_info'] }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $item['branch_name'] ?? 'N/A' }}</td>
                                <td>{{ $item['category_name'] ?? 'N/A' }}</td>
                                <td>{{ $item['brand_name'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($item['stock_quantity'], 0) }}</td>
                                <td class="text-end">{{ number_format($item['cost_price'], 2) }} UGX</td>
                                <td class="text-end">
                                    <strong>{{ number_format($item['total_value'], 2) }} UGX</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="9" class="text-end"><strong>Total Inventory Value:</strong></td>
                            <td class="text-end">
                                <strong style="font-size: 1.2em; color: #28a745;">
                                    {{ number_format($totalValue, 2) }} UGX
                                </strong>
                            </td>
                        </tr>
                    </tfoot>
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
            if ($.fn.DataTable.isDataTable('#stockValuationTable')) {
                $('#stockValuationTable').DataTable().destroy();
            }
            
            // Initialize DataTable
            $('#stockValuationTable').DataTable({
                order: [[9, 'desc']], // Sort by total value
                pageLength: 25,
                footerCallback: function (row, data, start, end, display) {
                    // Footer is handled in the view
                }
            });
        }, 100);
    });
</script>
@endsection

