<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Movement Report</title>
    @include('backend.includes.print_styles')
    <style>
        @page {
            size: A4 landscape;
        }
    </style>
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Stock Movement History Report</div>

        @if($filters['branch_id'] || $filters['product_id'] || $filters['movement_type'] || $filters['date_from'] || $filters['date_to'])
        <div style="margin-bottom: 10px; font-size: 10px;">
            <strong>Filters Applied:</strong>
            @if($filters['branch_id'])
                Branch: {{ \App\Models\Branch::find($filters['branch_id'])->branch_name ?? 'N/A' }} |
            @endif
            @if($filters['product_id'])
                Product: {{ \App\Models\Product::find($filters['product_id'])->product_name ?? 'N/A' }} |
            @endif
            @if($filters['movement_type'])
                Type: {{ ucfirst($filters['movement_type']) }} |
            @endif
            @if($filters['date_from'])
                From: {{ $filters['date_from'] }} |
            @endif
            @if($filters['date_to'])
                To: {{ $filters['date_to'] }}
            @endif
        </div>
        @endif

        <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Branch</th>
                <th>Type</th>
                <th>Product</th>
                <th>Variant</th>
                <th>Quantity Change</th>
            </tr>
        </thead>
        <tbody>
            @if($movements && $movements->count() > 0)
                @foreach ($movements as $key => $movement)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $movement['date'] ? \Carbon\Carbon::parse($movement['date'])->format('d-m-Y') : 'N/A' }}</td>
                        <td>{{ $movement['branch_name'] ?? 'N/A' }}</td>
                        <td>{{ $movement['type_label'] ?? 'N/A' }}</td>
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
                                +{{ $movement['quantity'] }}
                            @else
                                {{ $movement['quantity'] }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="7" class="center"><strong>Total Records: {{ $movements->count() }}</strong></td>
                </tr>
            @else
                <tr>
                    <td colspan="7" class="center">No stock movement records found</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
