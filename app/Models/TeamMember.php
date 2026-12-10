<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'team_members';

    protected $fillable = [
        'name',
        'position',
        'team_member_category_id',
        'department_id',
        'staff_position_id',
        'bio',
        'photo',
        'email',
        'phone',
        'social_links',
        'is_leadership',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'social_links' => 'array',
        'is_leadership' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(TeamMemberCategory::class, 'team_member_category_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function staffPosition()
    {
        return $this->belongsTo(StaffPosition::class, 'staff_position_id');
    }
}
