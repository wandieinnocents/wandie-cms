<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteProjectActivity extends Model
{
    protected $table = 'project_activities';

    protected $fillable = ['website_project_id', 'title', 'description', 'activity_date', 'sort_order'];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(WebsiteProject::class, 'website_project_id');
    }
}
