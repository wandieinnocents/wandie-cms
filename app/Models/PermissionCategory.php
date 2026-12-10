<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermissionCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'is_module_active',
        'created_by',
        'updated_by',
    ];

    public function permissions()
    {
        return $this->hasMany(\Spatie\Permission\Models\Permission::class);
    }
}
