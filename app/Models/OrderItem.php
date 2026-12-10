<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One line of an order, with the product's details as they were when it was ordered. */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'product_code', 'unit',
        'unit_price', 'original_price', 'quantity', 'line_total',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
