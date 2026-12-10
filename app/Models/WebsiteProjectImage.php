<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteProjectImage extends Model
{
    protected $fillable = ['website_project_id', 'file', 'sort_order', 'created_by'];

    public function project()
    {
        return $this->belongsTo(WebsiteProject::class, 'website_project_id');
    }
}
