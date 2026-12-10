<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'size_id',
        'color_id',
        'variant_sku',
        'stock_quantity',
        'cost_price',
        'selling_price',
        'stock_alert',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock_alert' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    /**
     * Get the display name for the variant
     */
    public function getDisplayNameAttribute()
    {
        $parts = [];
        if ($this->size) {
            $parts[] = 'Size: ' . $this->size->size_name;
        }
        if ($this->color) {
            $parts[] = 'Color: ' . $this->color->color_name;
        }
        return $this->product->product_name . ($parts ? ' - ' . implode(', ', $parts) : '');
    }
}
