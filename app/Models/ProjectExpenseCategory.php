<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectExpenseCategory extends Model
{
    use HasFactory;

    public function project_expenses()
    {
        return $this->hasMany(ProjectExpense::class);
    }
    
}
