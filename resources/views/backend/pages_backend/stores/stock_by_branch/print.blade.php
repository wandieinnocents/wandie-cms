<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock by Branch Report</title>
    @include('backend.includes.print_styles')
    <style>
        @page {
            size: A4 landscape;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Stock by Branch Report</div>

        @if($filters['parent_category_id'] || $filters['category_id'] || $filters['brand_id'])
        <div style="margin-bottom: 10px; font-size: 10px;">
            <strong>Filters Applied:</strong>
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
            @if($stockData && $stockData->count() > 0)
                @foreach($stockData as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row['product_code'] ?? 'N/A' }}</td>
                        <td>
                            {{ $row['product_name'] ?? 'N/A' }}
                            @if($row['has_variants'])
                                <br><small>({{ $row['variant_count'] }} variants)</small>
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
                                    {{ $stock }}
                                @elseif($stock == 0)
                                    0
                                @else
                                    {{ $stock }}
                                @endif
                            </td>
                        @endforeach
                        <td class="text-center">
                            @php
                                $rowTotal = 0;
                                foreach($row['branch_stocks'] as $branchId => $stockValue) {
                                    $rowTotal += max(0, (int)($stockValue ?? 0));
                                }
                            @endphp
                            <strong>{{ $rowTotal }}</strong>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-end"><strong>Branch Totals:</strong></td>
                    @foreach($branches as $branch)
                        <td class="text-center">
                            <strong>{{ number_format($branchTotals[$branch->id] ?? 0, 0) }}</strong>
                        </td>
                    @endforeach
                    <td class="text-center">
                        <strong>{{ number_format(array_sum($branchTotals), 0) }}</strong>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="{{ 5 + $branches->count() + 1 }}" class="center">No stock data found</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
