<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ProductCategory extends Model
{
    use HasFactory,SoftDeletes;

    public function parent_product_category(){
        return $this->belongsTo(ParentProductCategory::class, 'parent_product_category_id');
    }

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function product_sub_categories(){
        return $this->hasMany(ProductSubCategory::class);
    }
}
