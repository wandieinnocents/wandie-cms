<?php

namespace App\Http\Resources\V1;

use App\Services\Api\RecordUsers;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * One record of any content module (App\Services\Website\Content\ContentRegistry).
 *
 * - Bookkeeping columns (deleted_at, seed_key, ...) are left out.
 * - created_by and updated_by are the user's { id, name } (RecordUsers).
 * - Upload paths (/uploads/...) become absolute URLs on the tenant's host, also
 *   inside rich text, so a front-end on another domain can show them as they are.
 * - A feather icon name also comes as ready-to-use SVG (icon_svg).
 * - Loaded relations are included the same way.
 */
class ContentResource extends JsonResource
{
    public const HIDDEN = ['deleted_at', 'seed_key', 'internal_notes', 'pivot', 'seoable_type', 'seoable_id'];

    /** Extra columns to leave out for this type. */
    public array $hidden = [];

    public function withHidden(array $hidden): static
    {
        $this->hidden = $hidden;

        return $this;
    }

    public function toArray($request): array
    {
        return self::record($this->resource, $request->getSchemeAndHttpHost(), $this->hidden);
    }

    public static function record(Model $model, string $base, array $hidden = []): array
    {
        $data = [];
        foreach ($model->attributesToArray() as $key => $value) {
            if (in_array($key, self::HIDDEN, true) || in_array($key, $hidden, true)) {
                continue;
            }
            $data[$key] = in_array($key, RecordUsers::FIELDS, true) ? RecordUsers::present($value) : self::value($value, $base);
        }

        if (! empty($data['icon']) && is_string($data['icon'])) {
            $data['icon_svg'] = feather_icon($data['icon']);
        }

        foreach ($model->getRelations() as $name => $related) {
            $key = Str::snake($name);
            if ($related instanceof Collection) {
                $data[$key] = $related->map(fn (Model $item) => self::record($item, $base))->values()->all();
            } elseif ($related instanceof Model) {
                $data[$key] = self::record($related, $base);
            } else {
                $data[$key] = null;
            }
        }

        return $data;
    }

    /** Makes upload paths absolute, recursively (JSON columns hold arrays); records inside are presented like any other. */
    public static function value(mixed $value, string $base): mixed
    {
        if ($value instanceof Model) {
            return self::record($value, $base);
        }

        if (is_array($value)) {
            return array_map(fn ($item) => self::value($item, $base), $value);
        }

        if (! is_string($value) || ! str_contains($value, '/uploads/')) {
            return $value;
        }

        if (str_starts_with($value, '/uploads/')) {
            return $base.$value;
        }

        // Rich text: src="/uploads/..." and href="/uploads/..."
        return preg_replace('~(\b(?:src|href)\s*=\s*["\'])(/uploads/)~i', '$1'.$base.'$2', $value);
    }
}
