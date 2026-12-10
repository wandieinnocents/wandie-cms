<?php

namespace App\Services\Website\Programs;

use App\Http\Requests\Cms\ProgramRequest;
use App\Models\Program;
use App\Services\Website\Content\ContentService;
use Illuminate\Support\Collection;

/**
 * Programmes (Website Content > Programs): the API module plus the lists the
 * built-in website uses (active ones only, in display order).
 */
class ProgramService extends ContentService
{
    protected string $key = 'programs';

    protected string $model = Program::class;

    protected string $module = 'programs';

    protected ?string $slug = 'slug';

    protected array $with = ['category:id,name,slug'];

    protected array $detail = ['objectives', 'areasOfFocus', 'expectedOutcomes', 'seo'];

    protected array $filters = ['category' => 'category.slug'];

    protected array $search = ['title', 'summary', 'description'];

    protected array $sortable = ['sort_order', 'title', 'start_date', 'id'];

    protected ?string $request = ProgramRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'programs';

    /** Addresses used by the first static template => the admin slug that replaced them. */
    private const OLD_SLUGS = [
        'women-empowerment' => 'womens-empowerment',
        'wash' => 'water-sanitation-hygiene',
        'food-security' => 'food-security-agriculture',
        'digital-innovation' => 'digital-innovation-ict',
    ];

    private ?Collection $list = null;

    /** All public programmes (title, slug, sub title, summary, icon), loaded once per request. */
    public function list(): Collection
    {
        return $this->list ??= Program::publicList()->get(['id', 'title', 'slug', 'subtitle', 'summary', 'icon']);
    }

    /** One public programme by slug, with its areas of focus and expected outcomes. */
    public function findBySlug(string $slug): ?Program
    {
        return Program::where('is_active', true)->where('slug', $slug)
            ->with(['areasOfFocus', 'expectedOutcomes'])
            ->first();
    }

    /** The slug that replaced an address from the old static template, if any. */
    public function replacementSlug(string $oldSlug): ?string
    {
        return self::OLD_SLUGS[$oldSlug] ?? null;
    }

    /** Other programmes to suggest: the next ones in the public order, wrapping around. */
    public function related(Program $programme, int $limit = 3): Collection
    {
        $all = $this->list();
        $position = $all->search(fn ($p) => $p->id === $programme->id);

        if ($position === false || $all->count() < 2) {
            return collect();
        }

        return collect(range(1, min($limit, $all->count() - 1)))
            ->map(fn ($offset) => $all[($position + $offset) % $all->count()])
            ->values();
    }
}
