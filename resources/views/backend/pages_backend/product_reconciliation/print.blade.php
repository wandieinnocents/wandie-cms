<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Reconciliation Report</title>
    @include('backend.includes.print_styles')
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Stock Reconciliation Report</div>

        <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                {{-- <th>Branch</th> --}}
                <th>Adjustment Type</th>
                <th>New System Stock</th>
                <th>Variance</th>
                <th>Reconciled On</th>
            </tr>
        </thead>
        <tbody>
            @if($products && $products->count() > 0)
                @foreach ($products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            {{ $product->product->product_name ?? 'N/A' }}
                            @if($product->variant)
                                <br>
                                <small>
                                    @if($product->variant->size)
                                        Size: {{ $product->variant->size->size_name }}
                                    @endif
                                    @if($product->variant->color)
                                        @if($product->variant->size), @endif
                                        Color: {{ $product->variant->color->color_name }}
                                    @endif
                                </small>
                            @endif
                        </td>
                        {{-- Branch cell: Branches are out of the product/stock workflow for now --}}
                        <td>
                            @if ($product->adjustment_type == '1')
                                Addition
                            @elseif($product->adjustment_type == '2')
                                Subtraction
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($product->variant)
                                {{ $product->variant->stock_quantity ?? 'N/A' }}
                            @else
                                {{ $product->product->product_stock_quantity ?? 'N/A' }}
                            @endif
                        </td>
                        <td>{{ $product->variance ?? 'N/A' }}</td>
                        <td>{{ $product->reconciliation_date ? short_date($product->reconciliation_date) : 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="7" class="center"><strong>Total Records: {{ $products->count() }}</strong></td>
                </tr>
            @else
                <tr>
                    <td colspan="7" class="center">No stock reconciliation records found</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
