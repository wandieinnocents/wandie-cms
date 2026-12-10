<?php

namespace App\Services\Website\Projects;

use App\Http\Requests\Cms\WebsiteProjectRequest;
use App\Models\WebsiteProject;
use App\Services\Website\Content\ContentService;

/** Projects (Website Content > Projects). Gallery images and activities are managed in the admin only. */
class ProjectService extends ContentService
{
    protected string $key = 'projects';

    protected string $model = WebsiteProject::class;

    protected string $module = 'projects';

    protected ?string $slug = 'slug';

    protected array $with = ['category:id,name,slug'];

    protected array $detail = ['images:id,website_project_id,file,sort_order', 'activities', 'seo'];

    protected array $filters = ['category' => 'category.slug', 'progress' => 'progress', 'featured' => 'is_featured'];

    protected array $search = ['title', 'summary', 'location'];

    protected array $sortable = ['sort_order', 'title', 'start_date', 'id'];

    protected ?string $request = WebsiteProjectRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'projects';

    protected array $booleans = ['is_featured', 'is_active'];

    protected array $ignore = ['gallery', 'remove_gallery', 'activities'];
}
