<?php

namespace App\Services\Website;

use App\Models\CoreValue;
use Illuminate\Support\Collection;

/** Core values (Organization > Core Values). */
class CoreValueService
{
    /** Active core values in display order. */
    public function active(): Collection
    {
        return CoreValue::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }
}
