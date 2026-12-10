<?php

namespace App\Services\Website\Blog;

use App\Http\Requests\Cms\BlogRequest;
use App\Models\Blog;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Blog posts (Website Content > Blogs). */
class BlogService extends ContentService
{
    protected string $key = 'blogs';

    protected string $model = Blog::class;

    protected string $module = 'blogs';

    protected ?string $slug = 'slug';

    protected array $with = ['category:id,name,slug', 'subCategory:id,name,slug,blog_category_id', 'author:id,first_name,last_name'];

    protected array $detail = ['seo'];

    protected array $filters = ['category' => 'category.slug', 'sub_category' => 'subCategory.slug', 'featured' => 'is_featured'];

    protected array $search = ['title', 'excerpt', 'content'];

    protected array $sort = ['published_at' => 'desc', 'id' => 'desc'];

    protected array $sortable = ['published_at', 'sort_order', 'title', 'id'];

    protected ?string $request = BlogRequest::class;

    protected array $uploads = ['featured_image'];

    protected string $folder = 'blogs';

    protected array $booleans = ['is_featured', 'is_active'];

    /** Published posts whose publish date has come. */
    protected function publicScope(Builder $query): void
    {
        $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }
}
