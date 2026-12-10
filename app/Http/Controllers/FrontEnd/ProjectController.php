<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\WebsiteProject;
use App\Models\WebsiteProjectCategory;
use App\Services\Website\FrontendContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Public projects: a card per project (Website Content > Projects) with a details page
 * showing the project's information and its photo gallery. The Photo Gallery albums
 * are shown under the project cards.
 */
class ProjectController extends Controller
{
    /** Tags kept when showing a project's rich-text description. */
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><h2><h3><h4><ul><ol><li><blockquote><a><table><thead><tbody><tr><th><td><hr><span>';

    public function __construct(private FrontendContent $content)
    {
    }

    public function index()
    {
        $projects = $this->content->on('projects')
            ? $this->published()->with('category')->withCount('images')->get()
            : collect();

        return view('frontend.pages_frontend.projects', [
            'projects' => $projects,
            'categories' => $this->categoriesOf($projects),
        ]);
    }

    public function show(string $slug)
    {
        abort_unless($this->content->on('projects'), 404);

        $project = $this->published()->with(['category', 'images'])->where('slug', $slug)->firstOrFail();

        $related = $this->published()->with('category')
            ->where('id', '!=', $project->id)
            ->when($project->website_project_category_id, fn (Builder $q) => $q->orderByRaw('website_project_category_id = ? desc', [$project->website_project_category_id]))
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('frontend.pages_frontend.project', [
            'project' => $project,
            'photos' => self::photos($project),
            'body' => strip_tags((string) $project->description, self::ALLOWED_TAGS),
            'related' => $related,
        ]);
    }

    /** The cover image followed by the gallery images, without duplicates. */
    public static function photos(WebsiteProject $project): array
    {
        return collect([$project->image])
            ->merge($project->images->pluck('file'))
            ->filter()
            ->unique()
            ->values()
            ->map(fn (string $src, int $i) => ['src' => asset($src), 'caption' => $project->title.' · Photo '.($i + 1)])
            ->all();
    }

    /** "Completed", "Ongoing · 80%", or null when no progress is recorded. */
    public static function status(WebsiteProject $project): ?string
    {
        if ($project->progress === null || $project->progress === '') {
            return null;
        }

        return (int) $project->progress >= 100 ? 'Completed' : 'Ongoing · '.(int) $project->progress.'%';
    }

    public static function summary(WebsiteProject $project, int $limit = 130): string
    {
        $text = trim((string) $project->summary) ?: trim(html_entity_decode(strip_tags((string) $project->description), ENT_QUOTES));

        return Str::limit(preg_replace('/\s+/', ' ', $text), $limit);
    }

    private function published(): Builder
    {
        return WebsiteProject::query()->where('is_active', true)
            ->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');
    }

    /** Active categories that have at least one of the given projects, in admin order. */
    private function categoriesOf(Collection $projects): Collection
    {
        $ids = $projects->pluck('website_project_category_id')->filter()->unique();

        return WebsiteProjectCategory::query()->whereIn('id', $ids)->where('is_active', true)
            ->orderBy('sort_order')->orderBy('name')->get()
            ->each(fn ($c) => $c->setAttribute('projects_count', $projects->where('website_project_category_id', $c->id)->count()));
    }
}
