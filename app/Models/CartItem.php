<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One product in a cart. The price is not kept: it is always the product's price today. */
class CartItem extends Model
{
    protected $fillable = ['product_id', 'quantity'];

    protected $casts = ['product_id' => 'integer', 'quantity' => 'integer'];
}
