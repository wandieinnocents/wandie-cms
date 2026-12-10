<head>
    <meta charset="UTF-8">
    <title>Product Expiry Report</title>
    @include('backend.includes.print_styles')
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Product Expiry Report</div>

        @if($filters['branch_id'] || $filters['parent_category_id'] || $filters['category_id'] || $filters['brand_id'])
        <div style="margin-bottom: 10px; font-size: 10px;">
            <strong>Filters Applied:</strong>
            {{-- Branch filter: Branches are out of the product/stock workflow for now --}}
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
        <tbody>
            <tr class="table-header-row">
                <th>#</th>
                <th>Product Code</th>
                <th>Name</th>
                {{-- <th>Branch</th> --}}
                <th>Category</th>
                <th>Brand</th>
                <th class="center">Expiry Date</th>
                <th class="center">Days Until Expiry</th>
                <th class="center">Status</th>
                <th class="center">Stock Qty</th>
            </tr>
            @if($products && $products->count() > 0)
                @foreach ($products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $product->product_code ?? 'N/A' }}</td>
                        <td>{{ $product->product_name ?? 'N/A' }}</td>
                        {{-- Branch cell: Branches are out of the product/stock workflow for now --}}
                        <td>{{ $product->product_category->product_category_name ?? 'N/A' }}</td>
                        <td>{{ $product->brand->brand_name ?? 'N/A' }}</td>
                        <td class="center">{{ short_date($product->product_expiry_date) ?? 'N/A' }}</td>
                        <td class="center">
                            @if($product->is_expired)
                                <span style="color: red; font-weight: bold;">Expired {{ abs($product->days_until_expiry) }} days ago</span>
                            @elseif($product->is_expiring_soon)
                                <span style="color: orange; font-weight: bold;">{{ $product->days_until_expiry }} days</span>
                            @else
                                {{ $product->days_until_expiry }} days
                            @endif
                        </td>
                        <td class="center">
                            @if($product->is_expired)
                                <span style="color: red; font-weight: bold;">Expired</span>
                            @elseif($product->is_expiring_soon)
                                <span style="color: orange; font-weight: bold;">Expiring Soon</span>
                            @else
                                Active
                            @endif
                        </td>
                        <td class="center">
                            @if($product->hasVariants())
                                {{ $product->calculated_stock }}
                                <small>({{ $product->product_variants->count() }} variants)</small>
                            @else
                                {{ $product->calculated_stock }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="10" class="center"><strong>Total Products: {{ $products->count() }}</strong></td>
                </tr>
            @else
                <tr>
                    <td colspan="10" class="center">No products with expiry dates found</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
