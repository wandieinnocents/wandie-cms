@extends('backend.layouts_backend.master2')

@section('title')
    Stock Movement History
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Stock Movement History</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('stock_movements.print', request()->all()) }}" target="_blank">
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
            <form method="GET" action="{{ route('stock_movements.index') }}">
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
                            <label for="product_id" class="form-label">Product</label>
                            <select name="product_id" id="product_id" class="form-select select_searchable">
                                <option value="">All Products</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="movement_type" class="form-label">Movement Type</label>
                            <select name="movement_type" id="movement_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="purchase" {{ request('movement_type') == 'purchase' ? 'selected' : '' }}>Purchase</option>
                                <option value="reconciliation" {{ request('movement_type') == 'reconciliation' ? 'selected' : '' }}>Reconciliation</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_from" class="form-label">Date From</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_to" class="form-label">Date To</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="{{ route('stock_movements.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- end filters --}}

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="stockMovementsTable" class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Quantity Change</th>
                            <th>Branch</th>
                            <th>Reference</th>
                            <th>User</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $key => $movement)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $movement['date'] ? \Carbon\Carbon::parse($movement['date'])->format('d-m-Y') : 'N/A' }}</td>
                                <td>
                                    @if($movement['type'] == 'purchase')
                                        <span class="badge bg-success">{{ $movement['type_label'] }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $movement['type_label'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($movement['product_id'])
                                        {{ \App\Models\Product::find($movement['product_id'])->product_name ?? 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($movement['variant_id'])
                                        @php
                                            $variant = \App\Models\ProductVariant::with('size', 'color')->find($movement['variant_id']);
                                        @endphp
                                        @if($variant)
                                            @if($variant->size) Size: {{ $variant->size->size_name }} @endif
                                            @if($variant->color) @if($variant->size), @endif Color: {{ $variant->color->color_name }} @endif
                                        @else
                                            N/A
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($movement['quantity'] > 0)
                                        <span class="badge bg-success">+{{ $movement['quantity'] }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ $movement['quantity'] }}</span>
                                    @endif
                                </td>
                                <td>{{ $movement['branch_name'] ?? 'N/A' }}</td>
                                <td>{{ $movement['reference'] ?? 'N/A' }}</td>
                                <td>{{ $movement['user_name'] ?? 'N/A' }}</td>
                                <td>
                                    {{ $movement['notes'] ?? ($movement['adjustment_reason'] ?? '-') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No stock movements found</td>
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
            if ($.fn.DataTable.isDataTable('#stockMovementsTable')) {
                $('#stockMovementsTable').DataTable().destroy();
            }
            
            // Initialize DataTable
            $('#stockMovementsTable').DataTable({
                order: [[1, 'desc']], // Sort by date (newest first)
                pageLength: 25
            });
        }, 100);
    });
</script>
@endsection

