<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Services\Website\FrontendContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Public blog: building tips, material guides and news, written in the admin under
 * Blogs. Only published, active posts whose publish date has passed are shown.
 */
class BlogController extends Controller
{
    /** Tags kept when showing a post's rich-text content. */
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><s><h2><h3><h4><h5><h6><ul><ol><li><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td><hr><span><div><pre><code>';

    public function __construct(private FrontendContent $content)
    {
    }

    public function index(Request $request)
    {
        abort_unless($this->content->on('blogs'), 404);

        $categories = $this->categories();
        $active = $categories->firstWhere('slug', (string) $request->query('category'));
        $search = trim((string) $request->query('q'));

        $posts = $this->published()
            ->with('category')
            ->when($active, fn (Builder $q) => $q->where('blog_category_id', $active->id))
            ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('title', 'like', '%'.$search.'%')
                ->orWhere('excerpt', 'like', '%'.$search.'%')
                ->orWhere('content', 'like', '%'.$search.'%')))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.pages_frontend.blog', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $active,
            'search' => $search,
            'totalPosts' => $categories->sum('posts_count'),
        ]);
    }

    public function show(string $slug)
    {
        abort_unless($this->content->on('blogs'), 404);

        $post = $this->published()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();

        $related = $this->published()->with('category')
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn (Builder $q) => $q->orderByRaw('blog_category_id = ? desc', [$post->blog_category_id]))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('frontend.pages_frontend.blog-post', [
            'post' => $post,
            'body' => strip_tags((string) $post->content, self::ALLOWED_TAGS),
            'readMinutes' => max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 200)),
            'related' => $related,
            'categories' => $this->categories(),
            'recent' => $this->published()->where('id', '!=', $post->id)->orderByDesc('published_at')->limit(4)->get(),
        ]);
    }

    /** Short summary for cards: the excerpt, or the start of the content. */
    public static function summary(Blog $post, int $limit = 150): string
    {
        $text = trim((string) $post->excerpt) ?: trim(html_entity_decode(strip_tags((string) $post->content), ENT_QUOTES));

        return Str::limit(preg_replace('/\s+/', ' ', $text), $limit);
    }

    private function published(): Builder
    {
        return Blog::query()
            ->where('is_active', true)
            ->where('status', 'published')
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Active categories that have at least one published post, with the post count. */
    private function categories()
    {
        if (! $this->content->on('blog_categories')) {
            return collect();
        }

        return BlogCategory::query()
            ->where('is_active', true)
            ->withCount(['blogs as posts_count' => fn ($q) => $q->where('is_active', true)->where('status', 'published')
                ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))])
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->filter(fn ($c) => $c->posts_count > 0)
            ->values();
    }
}
