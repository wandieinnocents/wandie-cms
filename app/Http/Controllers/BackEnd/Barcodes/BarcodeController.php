<?php

namespace App\Http\Controllers\BackEnd\Barcodes;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Product;

class BarcodeController extends Controller
{
    use RequiresPermissions;

    public function __construct()
    {
        $this->requirePermissions([
            'product-list' => ['product_bar_codes_list'],
        ]);
    }

    public function product_bar_codes_list()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $data = [
            'products' => $products,
        ];

        return view('backend.pages_backend.barcodes.product_barcodes_list', $data);

    }
}
