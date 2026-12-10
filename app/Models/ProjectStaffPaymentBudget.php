<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ProjectStaffPaymentBudget extends Model
{
    use HasFactory;

    public function staff_member(){
        return $this->belongsTo(User::class, 'staff_id', 'id');
    }

    public function project(){
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }
}
