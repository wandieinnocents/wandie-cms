<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Sheet - Print</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 1cm;
            }
            .no-print {
                display: none;
            }
            .page-break {
                page-break-after: always;
            }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
        }
        .print-button {
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="no-print print-button">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Print</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14px; cursor: pointer; margin-left: 10px;">Close</button>
    </div>

    <div class="header">
        <div class="company-name">{{ $company_info->company_name ?? 'Company Name' }}</div>
        <div>{{ $company_info->company_address ?? '' }}</div>
        <div>{{ $company_info->company_phones ?? '' }}</div>
        <div class="report-title">STOCK SHEET</div>
        <div style="font-size: 11px; margin-top: 5px;">
            Printed on: {{ date('d-m-Y H:i:s') }}
        </div>
    </div>

    @if($filters['branch_id'] || $filters['parent_category_id'] || $filters['category_id'] || $filters['brand_id'])
    <div style="margin-bottom: 15px; font-size: 11px;">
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
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 12%;">Product Code</th>
                <th style="width: 25%;">Name</th>
                {{-- <th>Branch</th> --}}
                <th style="width: 12%;">Category</th>
                <th style="width: 10%;">Brand</th>
                <th style="width: 8%;" class="text-center">Stock Qty</th>
                <th style="width: 16%;">Remarks</th>
            </tr>
        <tbody>
            @foreach($products as $key => $product)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $product->product_code ?? 'N/A' }}</td>
                    <td>{{ $product->product_name ?? 'N/A' }}</td>
                    {{-- Branch cell: Branches are out of the product/stock workflow for now --}}
                    <td>{{ $product->product_category->product_category_name ?? 'N/A' }}</td>
                    <td>{{ $product->brand->brand_name ?? 'N/A' }}</td>
                    <td class="text-center">
                        @if($product->hasVariants())
                            {{ $product->calculated_stock }}
                            <small>({{ $product->product_variants->count() }} variants)</small>
                        @else
                            {{ $product->calculated_stock }}
                        @endif
                    </td>
                    <td>
                        @if($product->hasVariants())
                            @foreach($product->product_variants as $variant)
                                @if($variant->size || $variant->color)
                                    {{ $variant->size->size_name ?? '' }}{{ $variant->size && $variant->color ? '/' : '' }}{{ $variant->color->color_name ?? '' }}: {{ $variant->stock_quantity }};
                                @endif
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div>Total Products: {{ $products->count() }}</div>
        <div style="margin-top: 5px;">End of Report</div>
    </div>

    <script>
        window.onload = function() {
            // Auto print if needed (optional)
            // window.print();
        };
    </script>
</body>
</html>

