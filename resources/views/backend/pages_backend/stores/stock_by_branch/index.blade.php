@extends('backend.layouts_backend.master2')

@section('title')
    Stock by Branch
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Stock by Branch Report</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('stock_by_branch.print', request()->all()) }}" target="_blank">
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
            <form method="GET" action="{{ route('stock_by_branch.index') }}">
                <div class="row">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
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
                    <div class="col-md-4">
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
                        <a href="{{ route('stock_by_branch.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- end filters --}}

    <div class="card">
        <div class="card-body">
            <div class="table-responsive" style="overflow-x: auto;">
                <table id="stockByBranchTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2" style="vertical-align: middle;">#</th>
                            <th rowspan="2" style="vertical-align: middle;">Product Code</th>
                            <th rowspan="2" style="vertical-align: middle;">Name</th>
                            <th rowspan="2" style="vertical-align: middle;">Category</th>
                            <th rowspan="2" style="vertical-align: middle;">Brand</th>
                            <th colspan="{{ $branches->count() }}" class="text-center">Stock by Branch</th>
                            <th rowspan="2" style="vertical-align: middle;">Total</th>
                        </tr>
                        <tr>
                            @foreach($branches as $branch)
                                <th class="text-center">{{ $branch->branch_name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockData as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $row['product_code'] ?? 'N/A' }}</td>
                                <td>
                                    {{ $row['product_name'] ?? 'N/A' }}
                                    @if($row['has_variants'])
                                        <br><small class="text-muted">({{ $row['variant_count'] }} variants)</small>
                                    @endif
                                </td>
                                <td>{{ $row['category_name'] ?? 'N/A' }}</td>
                                <td>{{ $row['brand_name'] ?? 'N/A' }}</td>
                                @foreach($branches as $branch)
                                    @php
                                        $stock = isset($row['branch_stocks'][$branch->id]) ? (int)$row['branch_stocks'][$branch->id] : 0;
                                    @endphp
                                    <td class="text-center">
                                        @if($stock > 0)
                                            <span class="badge bg-success">{{ $stock }}</span>
                                        @elseif($stock == 0)
                                            <span class="badge bg-danger">0</span>
                                        @else
                                            <span class="badge bg-warning" title="Negative stock - data issue">{{ $stock }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    @php
                                        // Calculate total - exclude negative values from totals
                                        $rowTotal = 0;
                                        foreach($row['branch_stocks'] as $branchId => $stockValue) {
                                            // Only add positive values to total, negatives are excluded
                                            $rowTotal += max(0, (int)($stockValue ?? 0));
                                        }
                                    @endphp
                                    <strong>{{ $rowTotal }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end"><strong>Branch Totals:</strong></td>
                            @foreach($branches as $branch)
                                <td class="text-center">
                                    <strong style="color: #28a745;">{{ number_format($branchTotals[$branch->id] ?? 0, 0) }}</strong>
                                </td>
                            @endforeach
                            <td class="text-center">
                                <strong style="color: #007bff; font-size: 1.1em;">
                                    {{ number_format(array_sum($branchTotals), 0) }}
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
        // Wait a bit to ensure global DataTable script has finished
        setTimeout(function() {
            // Check if DataTable is already initialized
            if ($.fn.DataTable.isDataTable('#stockByBranchTable')) {
                $('#stockByBranchTable').DataTable().destroy();
            }
            
            // Initialize DataTable with proper options for complex table structure
            // Note: DataTables has limitations with rowspan/colspan, so we use basic features
            try {
                $('#stockByBranchTable').DataTable({
                    order: [[2, 'asc']], // Sort by product name (column index 2)
                    pageLength: 25,
                    scrollX: true,
                    paging: true,
                    searching: true,
                    info: true,
                    autoWidth: false,
                    // Disable sorting on header row columns (they have colspan)
                    columnDefs: [
                        { orderable: false, targets: [0] }, // # column
                    ],
                    // Handle the complex header structure
                    initComplete: function() {
                        // Table initialized successfully
                    }
                });
            } catch(e) {
                console.log('DataTable initialization error:', e);
                // If DataTables fails, the table will still be functional
            }
        }, 100);
    });
</script>
@endsection

