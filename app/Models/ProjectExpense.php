<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectExpense extends Model
{
    use HasFactory;
    public function project_expense_category()
    {
        return $this->belongsTo(ProjectExpenseCategory::class, 'project_expense_category_id');
    }
}
