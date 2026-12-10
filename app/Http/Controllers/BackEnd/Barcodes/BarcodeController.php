<?php

namespace App\Http\Controllers\BackEnd\Barcodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class BarcodeController extends Controller
{
    public function product_bar_codes_list(){
        $products = Product::orderBy('created_at', 'desc')->get();
        $data = [
            'products' => $products,
        ];

        return view('backend.pages_backend.barcodes.product_barcodes_list',$data);


    }
}
