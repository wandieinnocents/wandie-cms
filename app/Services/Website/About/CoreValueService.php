<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\CoreValueRequest;
use App\Models\CoreValue;
use App\Services\Website\Content\ContentService;
use Illuminate\Support\Collection;

/** Core values (Organization > Core Values). */
class CoreValueService extends ContentService
{
    protected string $key = 'core-values';

    protected string $model = CoreValue::class;

    protected string $module = 'core_values';

    protected array $search = ['title', 'description'];

    protected ?string $request = CoreValueRequest::class;

    protected string $folder = 'core_values';

    /** Active core values in display order. */
    public function active(): Collection
    {
        return CoreValue::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }
}
