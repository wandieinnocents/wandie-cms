<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ParentProductCategory extends Model
{
    use HasFactory,SoftDeletes;
    public function product_categories(){
        return $this->hasMany(ProductCategory::class);
    }

    public function products(){
        return $this->hasMany(Product::class);
    }
}
