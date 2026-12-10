<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Valuation Report</title>
    @include('backend.includes.print_styles')
    <style>
        @page {
            size: A4 landscape;
        }
        .text-end {
            text-align: right;
        }
    </style>
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Stock Valuation Report</div>

        @if($filters['branch_id'] || $filters['parent_category_id'] || $filters['category_id'] || $filters['brand_id'])
        <div style="margin-bottom: 10px; font-size: 10px;">
            <strong>Filters Applied:</strong>
            @if($filters['branch_id'])
                Branch: {{ \App\Models\Branch::find($filters['branch_id'])->branch_name ?? 'N/A' }} |
            @endif
            @if($filters['parent_category_id'])
                Parent Category: {{ \App\Models\ParentProductCategory::find($filters['parent_category_id'])->parent_product_category_name ?? 'N/A' }} |
            @endif
            @if($filters['category_id'])
                Category: {{ \App\Models\ProductCategory::find($filters['category_id'])->product_category_name ?? 'N/A' }} |
            @endif
            @if($filters['brand_id'])
                Brand: {{ \App\Models\Brand::find($filters['brand_id'])->brand_name ?? 'N/A' }}
            @endif
        </div>
        @endif

        <table>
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
            @if($valuationData && $valuationData->count() > 0)
                @foreach ($valuationData as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item['product_code'] ?? 'N/A' }}</td>
                        <td>{{ $item['product_name'] ?? 'N/A' }}</td>
                        <td>
                            @if($item['variant_info'])
                                <small>{{ $item['variant_info'] }}</small>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                        <td>{{ $item['branch_name'] ?? 'N/A' }}</td>
                        <td>{{ $item['category_name'] ?? 'N/A' }}</td>
                        <td>{{ $item['brand_name'] ?? 'N/A' }}</td>
                        <td class="text-end">{{ number_format($item['stock_quantity'], 0) }}</td>
                        <td class="text-end">{{ number_format($item['cost_price'], 2) }} UGX</td>
                        <td class="text-end"><strong>{{ number_format($item['total_value'], 2) }} UGX</strong></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="9" class="text-end"><strong>Total Inventory Value:</strong></td>
                    <td class="text-end">
                        <strong style="font-size: 1.1em;">{{ number_format($totalValue, 2) }} UGX</strong>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="10" class="center">No valuation data found</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
