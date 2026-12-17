<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A visitor's cart. Whoever has the key may read and change it; it holds no personal details. */
class Cart extends Model
{
    protected $fillable = ['key'];

    protected $casts = ['ordering_at' => 'datetime'];

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class)->orderBy('id');
    }
}
