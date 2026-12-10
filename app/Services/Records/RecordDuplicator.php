<?php

namespace App\Services\Records;

use App\Models\Product;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Duplicates a record from an admin list (config/duplicable_records.php): the copy gets
 * " (Copy)" on its name, a fresh code and slug, its own copies of uploaded files, and
 * the starting values the config gives it.
 */
class RecordDuplicator
{
    public function config(string $resource): ?array
    {
        $config = config('duplicable_records.'.$resource);

        return is_array($config) ? $config : null;
    }

    /** The list segments this user may duplicate in. */
    public function allowedFor(?Authenticatable $user): array
    {
        if (! $user) {
            return [];
        }

        return array_keys(array_filter(
            config('duplicable_records', []),
            fn (array $config) => $user->can($config['permission'])
        ));
    }

    public function duplicate(string $resource, int $id): Model
    {
        $config = $this->config($resource);
        /** @var Model $source */
        $source = ($config['model'])::findOrFail($id);
        $table = $source->getTable();
        $columns = Schema::getColumnListing($table);

        $files = [];
        foreach ($config['files'] ?? [] as $field => $folder) {
            $files[$field] = $this->copyFiles($source->getRawOriginal($field), $folder);
        }

        try {
            return DB::transaction(function () use ($source, $config, $columns, $files) {
                $copy = $source->replicate();

                $nameField = $config['name'];
                $copy->{$nameField} = $this->uniqueValue($source, $nameField, Str::limit((string) $source->{$nameField}, 240, '').' (Copy)', ' ');
                if (in_array('slug', $columns, true) && $source->slug !== null) {
                    $copy->slug = $this->uniqueValue($source, 'slug', Str::limit((string) $source->slug, 240, '').'-copy', '-');
                }
                foreach (($config['reset'] ?? []) + $files as $attribute => $value) {
                    $copy->{$attribute} = $value;
                }
                if (in_array('created_by', $columns, true)) {
                    $copy->created_by = Auth::id();
                }
                if (in_array('updated_by', $columns, true)) {
                    $copy->updated_by = Auth::id();
                }
                $copy->save();

                if (isset($config['code'])) {
                    [$codeField, $prefix] = $config['code'];
                    $copy->{$codeField} = $prefix.$copy->getKey();
                    $copy->save();
                }

                if ($source instanceof Product) {
                    $this->copyProductDetails($source, $copy);
                }

                return $copy;
            });
        } catch (\Throwable $e) {
            foreach ($files as $value) {
                foreach ($this->urls($value) as $url) {
                    delete_public_upload($url);
                }
            }

            throw $e;
        }
    }

    /** Variants (with no stock, SKUs moved to the new product code) and per-price-type prices. */
    private function copyProductDetails(Product $source, Product $copy): void
    {
        foreach ($source->product_variants as $variant) {
            $newVariant = $variant->replicate();
            $newVariant->product_id = $copy->id;
            $newVariant->stock_quantity = 0;
            if ($variant->variant_sku && $source->product_code) {
                $newVariant->variant_sku = str_replace($source->product_code, $copy->product_code, $variant->variant_sku);
            }
            $newVariant->save();
        }

        foreach ($source->product_prices as $price) {
            $newPrice = $price->replicate();
            $newPrice->product_id = $copy->id;
            $newPrice->save();
        }
    }

    /** "Name (Copy)", then "Name (Copy) 2", ... until no record (trashed ones included) has it. */
    private function uniqueValue(Model $source, string $field, string $base, string $separator): string
    {
        $query = fn () => in_array(SoftDeletes::class, class_uses_recursive($source), true)
            ? $source->newQuery()->withTrashed()
            : $source->newQuery();

        $candidate = $base;
        $number = 2;
        while ($query()->where($field, $candidate)->exists()) {
            $candidate = $base.$separator.$number++;
        }

        return $candidate;
    }

    /**
     * Copies the uploaded file(s) a field points to and returns the value in the same shape:
     * a JSON-encoded URL, a JSON list of URLs, or a plain URL.
     */
    private function copyFiles(?string $value, string $folder): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return json_encode(array_values(array_filter(array_map(fn ($url) => is_string($url) ? copy_public_upload($url, $folder) : null, $decoded))));
        }
        if (is_string($decoded)) {
            $url = copy_public_upload($decoded, $folder);

            return $url ? json_encode($url) : null;
        }

        return copy_public_upload($value, $folder);
    }

    private function urls(?string $value): array
    {
        if (! $value) {
            return [];
        }
        $decoded = json_decode($value, true);

        return array_filter(is_array($decoded) ? $decoded : [is_string($decoded) ? $decoded : $value], 'is_string');
    }
}
