<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory,SoftDeletes;

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function product_stock_reconciliations(){
        return $this->hasMany(ProductStockReconciliation::class);
    }
}
