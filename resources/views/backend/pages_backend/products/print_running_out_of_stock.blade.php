<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Running Out of Stock Report</title>
    @include('backend.includes.print_styles')
</head>

<body>
    @include('backend.includes.print_header')

    <div class="content-wrapper">
        <div class="report-title">Running Out of Stock Report</div>

        <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product Code</th>
                <th>Name</th>
                <th>Status</th>
                <th>Stock Quantity</th>
                <th>Stock Alert</th>
            </tr>
        </thead>
        <tbody>
            @if($products && $products->count() > 0)
                @foreach ($products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $product->product_code ?? 'N/A' }}</td>
                        <td>{{ $product->product_name ?? 'N/A' }}</td>
                        <td>
                            @if ($product->product_status == '1')
                                Active
                            @else
                                In Active
                            @endif
                        </td>
                        <td>{{ $product->product_stock_quantity ?? 'N/A' }}</td>
                        <td>{{ $product->product_stock_alert ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="6" class="center"><strong>Total Products: {{ $products->count() }}</strong></td>
                </tr>
            @else
                <tr>
                    <td colspan="6" class="center">No products running out of stock</td>
                </tr>
            @endif
        </tbody>
        </table>
    </div>

    @include('backend.includes.print_footer')

</body>

</html>
