<?php

namespace App\Services\Purchases;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\PurchaseInstallment;
use App\Models\Supplier;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class PurchaseService
{
    /**
     * Get all purchases
     */
    public function get_all_purchases()
    {
        $purchases = Purchase::with('supplier', 'branch', 'createdBy', 'updatedBy')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(200);
        
        $all_purchases = Purchase::all();
        $suppliers = Supplier::all();
        $branches = Branch::all();
        $products = Product::with('product_variants.size', 'product_variants.color')
            ->where('product_status', 1)
            ->get();
        
        $user_ids = $purchases->pluck('created_by')->merge($purchases->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return [
            'purchases' => $purchases,
            'all_purchases' => $all_purchases,
            'suppliers' => $suppliers,
            'branches' => $branches,
            'products' => $products,
            'users_array' => $users_array,
        ];
    }

    /**
     * Get purchases by payment status
     */
    public function get_purchases_by_payment_status($status)
    {
        $query = Purchase::with('supplier', 'branch', 'createdBy', 'updatedBy');
        
        switch ($status) {
            case 'unpaid':
                $query->where('payment_status', 0)->orWhere(function($q) {
                    $q->where('paid_amount', 0);
                });
                break;
            case 'partial':
                $query->where('payment_status', 1)->orWhere(function($q) {
                    $q->where('paid_amount', '>', 0)
                      ->whereColumn('paid_amount', '<', 'purchase_final_total');
                });
                break;
            case 'paid':
                $query->where('payment_status', 2)->orWhere(function($q) {
                    $q->whereColumn('paid_amount', '>=', 'purchase_final_total');
                });
                break;
        }
        
        $purchases = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(200);
        $all_purchases = Purchase::all();
        $suppliers = Supplier::all();
        $branches = Branch::all();
        
        $user_ids = $purchases->pluck('created_by')->merge($purchases->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return [
            'purchases' => $purchases,
            'all_purchases' => $all_purchases,
            'suppliers' => $suppliers,
            'branches' => $branches,
            'users_array' => $users_array,
            'payment_status' => $status,
        ];
    }

    /**
     * Create purchase record and update stock
     */
    public function create_purchase(Request $request)
    {
        $validatedData = $request->validate([
            'supplier_id' => 'required',
            'branch_id' => 'required',
            'purchase_date' => 'required|date',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',
            'price' => 'required|array',
            'price.*' => 'required|numeric|min:0',
            'discount_type' => 'nullable|in:fixed,percentage',
            'purchase_discount' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->discount_type === 'percentage' && $value > 100) {
                        $fail('The discount percentage cannot exceed 100%.');
                    }
                },
            ],
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $products = [];
        foreach ($request->product_id as $index => $product_id) {
            $variant_id = isset($request->variant_id[$index]) ? $request->variant_id[$index] : null;
            
            $products[] = [
                'product_id' => $product_id,
                'variant_id' => $variant_id,
                'price' => $request->price[$index],
                'quantity' => $request->quantity[$index],
                'subtotal' => $request->price[$index] * $request->quantity[$index],
            ];

            // Add stock to variant or product (only for products, not services)
            if ($variant_id) {
                // Add to variant
                $variant = ProductVariant::find($variant_id);
                if ($variant && $variant->product_id == $product_id) {
                    $product = $variant->product;
                    // Only add stock if product type is 'product', not 'service'
                    if ($product && ($product->product_type ?? 'product') === 'product') {
                        $variant->stock_quantity += $request->quantity[$index];
                        $variant->save();
                    }
                }
            } else {
                // Add to product (backward compatibility)
                $product = Product::find($product_id);
                if ($product && !$product->hasVariants() && ($product->product_type ?? 'product') === 'product') {
                    $product->product_stock_quantity += $request->quantity[$index];
                    $product->save();
                }
            }
        }

        // Calculate totals
        $purchase_total_amount = array_sum(array_column($products, 'subtotal'));
        $discount_type = $request->discount_type ?? 'fixed';
        $purchase_discount = $request->purchase_discount ?? 0;
        
        // Calculate discount amount based on type
        if ($discount_type === 'percentage') {
            $discount_amount = ($purchase_total_amount * $purchase_discount) / 100;
        } else {
            $discount_amount = $purchase_discount;
        }
        
        $purchase_final_total = $purchase_total_amount - $discount_amount;
        $paid_amount = $request->paid_amount ?? 0;
        $balance = $purchase_final_total - $paid_amount;

        // Calculate payment status
        $payment_status = 0; // Unpaid
        if ($paid_amount > 0 && $paid_amount < $purchase_final_total) {
            $payment_status = 1; // Partial
        } elseif ($paid_amount >= $purchase_final_total) {
            $payment_status = 2; // Paid
        }

        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->branch_id = $request->branch_id;
        $purchase->products = json_encode($products);
        $purchase->purchase_date = $request->purchase_date;
        $purchase->purchase_total_amount = $purchase_total_amount;
        $purchase->purchase_discount = $purchase_discount; // Store the original value (fixed amount or percentage)
        $purchase->discount_type = $discount_type;
        $purchase->purchase_final_total = $purchase_final_total;
        $purchase->paid_amount = $paid_amount;
        $purchase->balance = $balance;
        $purchase->payment_status = $payment_status;
        $purchase->purchase_status = $request->purchase_status ?? 1; // Default to received
        $purchase->notes = $request->notes;
        $purchase->created_by = Auth::user()->id;
        $purchase->updated_by = Auth::user()->id;
        $purchase->save();

        // Generate purchase reference in format PUR-0001, PUR-0002, etc.
        $purchase->purchase_reference = 'PUR-' . str_pad($purchase->id, 4, '0', STR_PAD_LEFT);
        $purchase->save();

        return $purchase;
    }

    /**
     * Update purchase record and adjust stock
     */
    public function update_purchase(Request $request, $id)
    {
        $validatedData = $request->validate([
            'supplier_id' => 'required',
            'branch_id' => 'required',
            'purchase_date' => 'required|date',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',
            'price' => 'required|array',
            'price.*' => 'required|numeric|min:0',
            'discount_type' => 'nullable|in:fixed,percentage',
            'purchase_discount' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->discount_type === 'percentage' && $value > 100) {
                        $fail('The discount percentage cannot exceed 100%.');
                    }
                },
            ],
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $existingPurchase = Purchase::findOrFail($id);
        $existingProducts = json_decode($existingPurchase->products, true);
        
        $products = [];
        foreach ($request->product_id as $index => $product_id) {
            $variant_id = isset($request->variant_id[$index]) ? $request->variant_id[$index] : null;
            
            $products[] = [
                'product_id' => $product_id,
                'variant_id' => $variant_id,
                'price' => $request->price[$index],
                'quantity' => $request->quantity[$index],
                'subtotal' => $request->price[$index] * $request->quantity[$index],
            ];

            // Find existing quantity for this product/variant combination
            $existingQuantity = 0;
            $existingVariantId = null;
            foreach ($existingProducts as $existingProduct) {
                if ($existingProduct['product_id'] == $product_id) {
                    $existingVariantId = $existingProduct['variant_id'] ?? null;
                    // Only match if variant_id also matches (or both are null)
                    if (($variant_id && $existingVariantId == $variant_id) || (!$variant_id && !$existingVariantId)) {
                        $existingQuantity = $existingProduct['quantity'];
                        break;
                    }
                }
            }

            $quantityDifference = $request->quantity[$index] - $existingQuantity;

            // Handle stock adjustment (only for products, not services)
            if ($variant_id) {
                // Adjust variant stock
                $variant = ProductVariant::find($variant_id);
                if ($variant && $variant->product_id == $product_id) {
                    $product = $variant->product;
                    // Only adjust stock if product type is 'product', not 'service'
                    if ($product && ($product->product_type ?? 'product') === 'product') {
                        if ($quantityDifference > 0) {
                            $variant->stock_quantity += $quantityDifference;
                        } elseif ($quantityDifference < 0) {
                            $variant->stock_quantity -= abs($quantityDifference);
                            if ($variant->stock_quantity < 0) {
                                $variant->stock_quantity = 0;
                            }
                        }
                        $variant->save();
                    }
                }
            } else {
                // Adjust product stock (backward compatibility)
                $product = Product::find($product_id);
                if ($product && !$product->hasVariants() && ($product->product_type ?? 'product') === 'product') {
                    if ($quantityDifference > 0) {
                        $product->product_stock_quantity += $quantityDifference;
                    } elseif ($quantityDifference < 0) {
                        $product->product_stock_quantity -= abs($quantityDifference);
                        if ($product->product_stock_quantity < 0) {
                            $product->product_stock_quantity = 0;
                        }
                    }
                    $product->save();
                }
            }
        }

        // Calculate totals
        $purchase_total_amount = array_sum(array_column($products, 'subtotal'));
        $discount_type = $request->discount_type ?? 'fixed';
        $purchase_discount = $request->purchase_discount ?? 0;
        
        // Calculate discount amount based on type
        if ($discount_type === 'percentage') {
            $discount_amount = ($purchase_total_amount * $purchase_discount) / 100;
        } else {
            $discount_amount = $purchase_discount;
        }
        
        $purchase_final_total = $purchase_total_amount - $discount_amount;
        $paid_amount = $request->paid_amount ?? 0;
        $balance = $purchase_final_total - $paid_amount;

        // Calculate payment status
        $payment_status = 0; // Unpaid
        if ($paid_amount > 0 && $paid_amount < $purchase_final_total) {
            $payment_status = 1; // Partial
        } elseif ($paid_amount >= $purchase_final_total) {
            $payment_status = 2; // Paid
        }

        $purchase = Purchase::findOrFail($id);
        $purchase->supplier_id = $request->supplier_id;
        $purchase->branch_id = $request->branch_id;
        $purchase->products = json_encode($products);
        $purchase->purchase_date = $request->purchase_date;
        $purchase->purchase_total_amount = $purchase_total_amount;
        $purchase->purchase_discount = $purchase_discount; // Store the original value (fixed amount or percentage)
        $purchase->discount_type = $discount_type;
        $purchase->purchase_final_total = $purchase_final_total;
        $purchase->purchase_status = $request->purchase_status ?? 1;
        $purchase->notes = $request->notes;
        $purchase->updated_by = Auth::user()->id;
        $purchase->save();

        // Handle installment if provided
        if ($request->filled('installment_amount') && $request->installment_amount > 0) {
            if ($request->installment_amount > $purchase->balance) {
                throw new \Exception("Installment amount cannot exceed remaining balance.");
            }

            // Create installment
            $installment = new PurchaseInstallment();
            $installment->purchase_id = $purchase->id;
            $installment->installment_amount = $request->installment_amount;
            $installment->installment_date = $request->installment_date ?? now();
            $installment->created_by = Auth::user()->id;
            $installment->updated_by = Auth::user()->id;

            if ($installment->save()) {
                // Update paid amount and balance
                $purchase->paid_amount += $request->installment_amount;
                $purchase->balance -= $request->installment_amount;
                
                // Recalculate payment status
                if ($purchase->paid_amount >= $purchase->purchase_final_total) {
                    $purchase->payment_status = 2; // Paid
                } elseif ($purchase->paid_amount > 0) {
                    $purchase->payment_status = 1; // Partial
                } else {
                    $purchase->payment_status = 0; // Unpaid
                }
                
                $purchase->save();
            }
        } else {
            // If no installment, update paid_amount and balance from request
            $purchase->paid_amount = $paid_amount;
            $purchase->balance = $balance;
            $purchase->payment_status = $payment_status;
            $purchase->save();
        }

        return $purchase;
    }

    /**
     * Delete purchase and reverse stock additions
     */
    public function delete_purchase($id)
    {
        $purchase = Purchase::findOrFail($id);
        $products = json_decode($purchase->products, true);

        // Reverse stock additions
        foreach ($products as $productData) {
            $product_id = $productData['product_id'];
            $variant_id = $productData['variant_id'] ?? null;
            $quantity = $productData['quantity'];

            if ($variant_id) {
                $variant = ProductVariant::find($variant_id);
                if ($variant && $variant->product_id == $product_id) {
                    $product = $variant->product;
                    if ($product && ($product->product_type ?? 'product') === 'product') {
                        $variant->stock_quantity -= $quantity;
                        if ($variant->stock_quantity < 0) {
                            $variant->stock_quantity = 0;
                        }
                        $variant->save();
                    }
                }
            } else {
                $product = Product::find($product_id);
                if ($product && !$product->hasVariants() && ($product->product_type ?? 'product') === 'product') {
                    $product->product_stock_quantity -= $quantity;
                    if ($product->product_stock_quantity < 0) {
                        $product->product_stock_quantity = 0;
                    }
                    $product->save();
                }
            }
        }

        $purchase->delete();
        return $purchase;
    }

    /**
     * Search purchases
     */
    public function search_purchases($filtered_data)
    {
        $query = Purchase::with('supplier', 'branch', 'createdBy', 'updatedBy');
        $searched_data_string = [];

        // Date Filters
        if (isset($filtered_data['dates']) && $filtered_data['dates']) {
            switch ($filtered_data['dates']) {
                case 'today':
                    $query->whereDate('purchase_date', Carbon::today());
                    $searched_data_string[] = 'of today';
                    break;
                case 'yesterday':
                    $query->whereDate('purchase_date', Carbon::yesterday());
                    $searched_data_string[] = 'of yesterday';
                    break;
                case 'custom_date':
                    if ($filtered_data['custom_date']) {
                        $query->whereDate('purchase_date', $filtered_data['custom_date']);
                        $searched_data_string[] = 'of date: ' . $filtered_data['custom_date'];
                    }
                    break;
                case 'custom_date_range':
                    if ($filtered_data['start_date'] && $filtered_data['end_date']) {
                        $query->whereBetween('purchase_date', [$filtered_data['start_date'], $filtered_data['end_date']]);
                        $searched_data_string[] = 'of date range: ' . $filtered_data['start_date'] . ' to ' . $filtered_data['end_date'];
                    }
                    break;
            }
        }

        // Branch Filter
        if (isset($filtered_data['branch_id']) && $filtered_data['branch_id']) {
            $query->where('branch_id', $filtered_data['branch_id']);
            $branch = Branch::find($filtered_data['branch_id']);
            $searched_data_string[] = 'for branch: ' . ($branch->branch_name ?? 'Unknown Branch');
        }

        // Supplier Filter
        if (isset($filtered_data['supplier_id']) && $filtered_data['supplier_id']) {
            $query->where('supplier_id', $filtered_data['supplier_id']);
            $supplier = Supplier::find($filtered_data['supplier_id']);
            $searched_data_string[] = 'for supplier: ' . ($supplier->supplier_name ?? 'Unknown Supplier');
        }

        // Payment Status Filter
        if (isset($filtered_data['payment_status']) && $filtered_data['payment_status'] !== '') {
            switch ($filtered_data['payment_status']) {
                case '0':
                    $query->where('payment_status', 0)->orWhere('paid_amount', 0);
                    $searched_data_string[] = 'with payment status: Unpaid';
                    break;
                case '1':
                    $query->where('payment_status', 1)->orWhere(function($q) {
                        $q->where('paid_amount', '>', 0)
                          ->whereColumn('paid_amount', '<', 'purchase_final_total');
                    });
                    $searched_data_string[] = 'with payment status: Partial';
                    break;
                case '2':
                    $query->where('payment_status', 2)->orWhereColumn('paid_amount', '>=', 'purchase_final_total');
                    $searched_data_string[] = 'with payment status: Paid';
                    break;
            }
        }

        $count_searched_purchases = count($query->get());
        $purchases = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(100);
        $all_purchases = Purchase::all();
        $searched_data_string = count($searched_data_string) > 0 ? implode(' , ', $searched_data_string) : 'All purchases';
        $branches = Branch::all();
        $suppliers = Supplier::all();
        $users = User::all();

        $user_ids = $purchases->pluck('created_by')->merge($purchases->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return [
            'purchases' => $purchases,
            'all_purchases' => $all_purchases,
            'count_searched_purchases' => $count_searched_purchases,
            'searched_data_string' => "Showing purchases " . $searched_data_string,
            'branches' => $branches,
            'suppliers' => $suppliers,
            'users' => $users,
            'users_array' => $users_array,
        ];
    }
}
