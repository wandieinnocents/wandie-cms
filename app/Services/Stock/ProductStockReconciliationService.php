<?php  

namespace App\Services\Stock;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductStockReconciliation;


class ProductStockReconciliationService {

    public function stock_reconciliation_products(){
        $products = ProductStockReconciliation::with(/* 'branch', */ 'product','variant','variant.size','variant.color','reconciled_by','created_by','updated_by')->orderBy('id','desc')->get();
        return $products;
    }

    public function create_reconciliation(Request $request){

        $validatedData = $request->validate([

            'product_id' => 'required|exists:products,id',
            'adjusted_stock' => 'required|numeric|min:0',
            // 'branch_id' => 'required', // Branches are out of the product/stock workflow for now
            'variant_id' => 'nullable',
            'adjustment_type' => 'nullable',
            'system_stock' => 'nullable',
            'physical_stock' => 'nullable',
            'variance' => 'nullable',
            'adjustment_reason' => 'nullable',
            'reconciliation_notes' => 'nullable',
            'reconciliation_date' => 'nullable',
            ]);
    
            $product = Product::find($request->product_id);
            if (!$product) {
                throw new \Exception('Product not found');
            }

            $product_reconciliation = new ProductStockReconciliation();
            $product_reconciliation->product_id    = $request->product_id;
            // $product_reconciliation->branch_id    = $request->branch_id; // Branches are out of the product/stock workflow for now
            $product_reconciliation->variant_id    = $request->variant_id ?? null;
            $product_reconciliation->adjustment_type    = $request->adjustment_type;
            $product_reconciliation->system_stock    = $request->system_stock;
            $product_reconciliation->physical_stock    = $request->physical_stock;
            $product_reconciliation->variance    = $request->variance;
            $product_reconciliation->adjusted_stock    = $request->adjusted_stock;
            $product_reconciliation->adjustment_reason    = $request->adjustment_reason;
            $product_reconciliation->reconciliation_notes    = $request->reconciliation_notes;
            $product_reconciliation->reconciliation_date    = $request->reconciliation_date;
            $product_reconciliation->reconciled_by    = Auth::user()->id;
            $product_reconciliation->created_by    = Auth::user()->id;
            $product_reconciliation->updated_by    = Auth::user()->id;
            $product_reconciliation->save();
    
            // Adjust stock based on whether variant_id is provided
            if ($request->variant_id) {
                // Update variant stock
                $variant = ProductVariant::find($request->variant_id);
                if ($variant && $variant->product_id == $request->product_id) {
                    $variant->stock_quantity = $request->adjusted_stock;
                    $variant->save();
                }
            } else {
                // Update product stock only if product has no variants
                if (!$product->hasVariants()) {
                    $product->product_stock_quantity = $request->adjusted_stock;
                    $product->updated_by = Auth::user()->id;
                    $product->updated_at = now();
                    $product->save();
                }
            }
    
            return $product_reconciliation;
    }

    //delete
    public function delete_product_reconciliation($id){
        $product_reconciliation = ProductStockReconciliation::find($id);
        $product_reconciliation->delete();
        return $product_reconciliation;
    }
    
}
?>