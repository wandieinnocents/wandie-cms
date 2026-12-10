<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductStockReconciliation extends Model
{
    use HasFactory,SoftDeletes;

    // protected $fillable = ['product_id']; 


    public function product(){
        // return $this->belongsTo(Product::class);
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function branch(){
        return $this->belongsTo(Branch::class);
    }

    public function reconciled_by(){
        return $this->belongsTo(User::class,'reconciled_by');
    }

    public function created_by(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updated_by(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function variant(){
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    

}
