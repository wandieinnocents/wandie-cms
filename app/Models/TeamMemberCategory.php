<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMemberCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'team_member_categories';

    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'team_member_category_id');
    }
}
