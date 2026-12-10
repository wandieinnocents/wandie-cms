<?php

namespace App\Services\Website\Pages;

use App\Models\PageHero;
use App\Models\User;
use App\Services\Platform\PlanLimits;
use App\Services\Website\Content\ContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Hero sections, one per page. Visitors read them through the content routes
 * (/api/v1/page-heroes); editors change one page's hero with
 * PUT|PATCH /api/v1/admin/page-heroes/{page}, the same save as the admin screen.
 */
class PageHeroService extends ContentService
{
    protected string $key = 'page-heroes';

    protected string $model = PageHero::class;

    protected string $module = 'page_heroes';

    protected ?string $slug = 'page';

    protected array $filters = ['page' => 'page'];

    protected array $search = ['title', 'subtitle'];

    protected array $sort = ['page' => 'asc'];

    protected array $sortable = ['page', 'id'];

    /** Every page that can have a hero: page key => label. */
    public function pages(): array
    {
        return PageHero::pages();
    }

    /** Every page with its hero (null when not set yet), active or not. */
    public function allHeroes(): array
    {
        $this->ensureEnabled();
        $heroes = PageHero::query()->get()->keyBy('page');

        return collect($this->pages())->map(fn ($label, $page) => [
            'page' => $page, 'label' => $label, 'hero' => $heroes->get($page),
        ])->values()->all();
    }

    public function heroRules(string $page): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($page === 'home') {
            $link = ['nullable', 'string', 'max:2048', 'regex:/^(\/|#|https?:\/\/|www\.|tel:|mailto:)/i'];
            $rules += [
                'description' => ['nullable', 'string', 'max:2000'],
                'highlight_words' => ['nullable', 'string', 'max:500'],
                'button1_text' => ['nullable', 'required_with:button1_url', 'string', 'max:60'],
                'button1_url' => array_merge($link, ['required_with:button1_text']),
                'button2_text' => ['nullable', 'required_with:button2_url', 'string', 'max:60'],
                'button2_url' => array_merge($link, ['required_with:button2_text']),
                // Background photo adjustments (shade, brightness, zoom, focus...).
                'image_settings' => ['nullable', 'array'],
            ];
            foreach (PageHero::IMAGE_ADJUSTMENTS as $key => [, $min, $max]) {
                $rules['image_settings.'.$key] = ['nullable', 'integer', 'between:'.$min.','.$max];
            }
        }

        return $rules;
    }

    /**
     * Validates and saves the hero of $page. With $partial, fields left out keep
     * their current value (API PATCH); otherwise the request is the whole form.
     *
     * @throws ValidationException
     */
    public function saveHero(string $page, Request $request, ?int $userId, bool $partial = false): PageHero
    {
        abort_unless(array_key_exists($page, $this->pages()), 404);
        $record = PageHero::firstOrNew(['page' => $page]);

        $input = $request->all();
        if ($partial && $record->exists) {
            $current = collect($record->only(array_keys($this->heroRules($page))))->except('image')->all();
            $input += $current;
            if (! $request->exists('is_active')) {
                $input['is_active'] = $record->is_active;
            }
        }

        $data = Validator::make($input, $this->heroRules($page), [], [
            'button1_text' => 'button 1 title', 'button1_url' => 'button 1 link',
            'button2_text' => 'button 2 title', 'button2_url' => 'button 2 link',
        ])->validate();

        $data['is_active'] = filter_var($input['is_active'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $data = $this->uploader->apply($request, $data, ['image'], 'website/page_heroes', $record->exists ? $record->getAttributes() : []);

        if ($request->boolean('remove_image') && ! $request->hasFile('image') && $record->image) {
            $this->uploader->delete($record->image);
            $data['image'] = null;
        }

        $record->fill($data);
        if (! $record->exists) {
            $record->created_by = $userId;
        }
        $record->updated_by = $userId;
        $record->save();

        return $record->fresh();
    }

    /** API access to change heroes: ability page-heroes:write or content:write, permission page-hero-edit. */
    public function authorizeHeroEdit(User $user, string $action = 'edit'): void
    {
        $this->ensureEnabled();

        $token = $user->currentAccessToken();
        $abilities = $action === 'list'
            ? ['page-heroes:read', 'page-heroes:write', 'content:read', 'content:write']
            : ['page-heroes:write', 'content:write'];
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || collect($abilities)->contains(fn ($ability) => $token->can($ability));
        abort_unless($abilityOk, 403, 'This token may not '.($action === 'list' ? 'read' : 'change').' hero sections.');

        if ($action !== 'list') {
            abort_unless(app(PlanLimits::class)->allowsApiWrites(), 403, 'Changing content through the API is not included in this plan.');
        }
        abort_unless(Gate::forUser($user)->allows('page-hero-'.$action), 403, 'You do not have permission to '.$action.' hero sections.');
    }
}
