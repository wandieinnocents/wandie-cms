<?php

namespace App\Services\Admin\Configuration;

use App\Models\SeoMeta;
use App\Models\User;
use App\Rules\WebAddress;
use App\Services\Admin\AdminRecordService;
use App\Services\Uploads\UploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * SEO details of one content record (Website configuration > SEO Management).
 * Shared by the admin screen and /api/v1/admin/seo. A record is linked to its page
 * with target = "<type>:<id>", e.g. "blog:12" (types: SeoMeta::TARGETS); a page has
 * at most one SEO record. The site-wide defaults are the "seo" settings group.
 */
class SeoRecordService extends AdminRecordService
{
    protected string $key = 'seo';

    protected string $model = SeoMeta::class;

    protected string $permission = 'seo';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'seo-restore', 'restore' => 'seo-restore', 'force-delete' => 'seo-force-delete'];

    protected ?int $moduleId = 49;

    protected array $filters = ['type' => 'seoable_type'];

    protected array $search = ['meta_title'];

    protected array $sortable = ['id', 'meta_title', 'created_at'];

    public function rules(?Model $record): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'canonical_url' => ['nullable', new WebAddress, 'max:2048'],
            'robots' => ['nullable', 'in:index-follow,noindex-follow,index-nofollow,noindex-nofollow'],
        ];
    }

    public function store(Request $request, User $user): Model
    {
        $data = $request->validate($this->rules(null) + ['target' => ['required', 'string']]);
        unset($data['target']);
        [$type, $targetId] = $this->resolveTarget($request->input('target'));

        if (! $type) {
            throw ValidationException::withMessages(['target' => 'Choose a valid content record.']);
        }
        if (SeoMeta::withTrashed()->where('seoable_type', $type)->where('seoable_id', $targetId)->exists()) {
            throw ValidationException::withMessages(['target' => 'This record already has SEO details. Edit them, or restore them from trash.']);
        }

        $data = app(UploadService::class)->apply($request, $data, ['og_image'], 'website/seo');

        // A duplicate keeps the social share image of the record it was copied from.
        if (! $request->hasFile('og_image') && $request->filled('copy_from')) {
            $source = SeoMeta::find($request->integer('copy_from'));
            $data['og_image'] = $source ? copy_public_upload($source->og_image, 'website/seo') : null;
        }

        $record = new SeoMeta;
        $record->fill($data);
        $record->seoable_type = $type;
        $record->seoable_id = $targetId;
        $record->created_by = $user->id;
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }

    /** A partial update keeps the other fields; the stored image is not sent back as an upload. */
    public function fillMissing(Model $record, Request $request): void
    {
        $request->merge(array_diff_key(
            $record->only(['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots']),
            $request->all(),
        ));
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $data = app(UploadService::class)->apply($request, $request->validate($this->rules($record)), ['og_image'], 'website/seo', $record->getAttributes());

        if ($request->boolean('remove_og_image') && ! $request->hasFile('og_image') && $record->og_image) {
            app(UploadService::class)->delete($record->og_image);
            $data['og_image'] = null;
        }

        $record->fill($data);
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }

    /** "blog:12" => [Blog::class, 12], or [null, null] when it is not a real record. */
    public function resolveTarget(?string $value): array
    {
        [$key, $id] = array_pad(explode(':', (string) $value, 2), 2, null);
        $target = SeoMeta::TARGETS[$key] ?? null;

        if (! $target || ! ctype_digit((string) $id) || ! $target[0]::whereKey($id)->exists()) {
            return [null, null];
        }

        return [$target[0], (int) $id];
    }

    /** Every content record that can get SEO details: label => ["type:id" => title]. */
    public function targetOptions(): array
    {
        $options = [];
        foreach (SeoMeta::TARGETS as $key => [$class, $column, $label]) {
            $options[$label] = $class::orderBy($column)->get(['id', $column])
                ->mapWithKeys(fn ($row) => [$key.':'.$row->id => $row->{$column}])
                ->all();
        }

        return $options;
    }

    protected function purged(Model $record): void
    {
        app(UploadService::class)->delete($record->og_image);
    }

    /** A page has one SEO record, so a copy would clash with its source: no duplicate in the API. */
    public function duplicable(): ?array
    {
        return null;
    }
}
