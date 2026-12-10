<?php

namespace App\Services\Stock;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\ProductStockReconciliation;
use Carbon\Carbon;

class StockMovementService
{
    /**
     * Get stock movements from all sources
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function getStockMovements(Request $request)
    {
        $movements = collect();

        // Get movements from Purchases
        $purchaseMovements = $this->getPurchaseMovements($request);
        $movements = $movements->merge($purchaseMovements);

        // Get movements from Stock Reconciliations
        $reconciliationMovements = $this->getReconciliationMovements($request);
        $movements = $movements->merge($reconciliationMovements);

        // Sort by date (newest first)
        return $movements->sortByDesc('date')->values();
    }

    /**
     * Get stock movements from purchases
     */
    private function getPurchaseMovements(Request $request)
    {
        $query = Purchase::with(['supplier']);

        // Only get received purchases
        $query->where('purchase_status', 2); // Assuming 2 = received

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date_to);
        }

        $purchases = $query->get();
        $movements = collect();

        foreach ($purchases as $purchase) {
            $products = json_decode($purchase->products, true);
            if (!$products) continue;

            foreach ($products as $product) {
                if ($request->filled('product_id') && $product['product_id'] != $request->product_id) {
                    continue;
                }

                if ($request->filled('movement_type') && $request->movement_type != 'purchase') {
                    continue;
                }

                // Get branch from product if available, or use a default
                $branch_id = $product['branch_id'] ?? null;

                $movements->push([
                    'id' => $purchase->id . '_purchase_' . ($product['product_id'] ?? '') . '_' . ($product['variant_id'] ?? ''),
                    'date' => $purchase->purchase_date,
                    'type' => 'purchase',
                    'type_label' => 'Purchase',
                    'product_id' => $product['product_id'] ?? null,
                    'variant_id' => $product['variant_id'] ?? null,
                    'quantity' => abs($product['quantity'] ?? 0), // Positive for addition
                    'branch_id' => $branch_id,
                    'branch_name' => $branch_id ? \App\Models\Branch::find($branch_id)->branch_name ?? 'N/A' : 'N/A',
                    'reference' => $purchase->purchase_reference ?? 'Purchase #' . $purchase->id,
                    'user_id' => $purchase->created_by,
                    'user_name' => get_user_fullname($purchase->created_by) ?? 'N/A',
                    'notes' => $purchase->notes,
                ]);
            }
        }

        return $movements;
    }

    /**
     * Get stock movements from reconciliations
     */
    private function getReconciliationMovements(Request $request)
    {
        $query = ProductStockReconciliation::with(['branch', 'product', 'variant']);

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('reconciliation_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('reconciliation_date', '<=', $request->date_to);
        }

        if ($request->filled('movement_type') && $request->movement_type != 'reconciliation') {
            return collect();
        }

        $reconciliations = $query->get();
        $movements = collect();

        foreach ($reconciliations as $reconciliation) {
            $quantityChange = $reconciliation->variance; // Variance is the change amount

            $movements->push([
                'id' => $reconciliation->id . '_reconciliation',
                'date' => $reconciliation->reconciliation_date,
                'type' => 'reconciliation',
                'type_label' => 'Reconciliation',
                'product_id' => $reconciliation->product_id,
                'variant_id' => $reconciliation->variant_id,
                'quantity' => $quantityChange, // Can be positive or negative
                'branch_id' => $reconciliation->branch_id,
                'branch_name' => $reconciliation->branch->branch_name ?? 'N/A',
                'reference' => 'Reconciliation #' . $reconciliation->id,
                'user_id' => $reconciliation->reconciled_by,
                'user_name' => get_user_fullname($reconciliation->reconciled_by) ?? 'N/A',
                'notes' => $reconciliation->reconciliation_notes,
                'adjustment_reason' => $reconciliation->adjustment_reason,
            ]);
        }

        return $movements;
    }
}

