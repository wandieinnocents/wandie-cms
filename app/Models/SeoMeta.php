<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeoMeta extends Model
{
    use SoftDeletes;

    /** Content types that can carry SEO details: form key => [model, title column, label]. */
    public const TARGETS = [
        'service' => [Service::class, 'title', 'Service'],
        'blog' => [Blog::class, 'title', 'Blog'],
        'program' => [Program::class, 'title', 'Program'],
        'event' => [Event::class, 'title', 'Event'],
        'project' => [WebsiteProject::class, 'title', 'Project'],
        'team_member' => [TeamMember::class, 'name', 'Team Member'],
        'partner' => [Partner::class, 'name', 'Partner'],
        'testimonial' => [Testimonial::class, 'name', 'Testimonial'],
        'faq' => [Faq::class, 'question', 'FAQ'],
        'announcement' => [Announcement::class, 'title', 'Announcement'],
        'resource' => [Resource::class, 'title', 'Resource'],
    ];

    protected $fillable = ['seoable_type', 'seoable_id', 'meta_title', 'meta_description', 'meta_keywords', 'og_image', 'canonical_url', 'robots'];

    public function seoable()
    {
        return $this->morphTo()->withTrashed();
    }

    public function targetLabel(): string
    {
        foreach (self::TARGETS as [$class, $column, $label]) {
            if ($class === $this->seoable_type) {
                return $label.': '.($this->seoable->{$column} ?? 'Deleted record');
            }
        }

        return 'Unknown';
    }
}
