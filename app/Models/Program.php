<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'programs';

    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'program_category_id',
        'summary',
        'objective',
        'description',
        'image',
        'start_date',
        'end_date',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProgramCategory::class, 'program_category_id');
    }

    public function seo()
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    public function objectives()
    {
        return $this->belongsToMany(Objective::class);
    }

    /** Programmes shown on the public website: active ones, in display order. */
    public function scopePublicList($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** Short line for cards and the page header: the sub title, or the summary when there is none. */
    public function getTaglineAttribute(): string
    {
        return trim((string) ($this->subtitle ?: $this->summary));
    }

    public function areasOfFocus()
    {
        return $this->hasMany(ProgramAreaOfFocus::class)->orderBy('sort_order')->orderBy('id');
    }

    public function expectedOutcomes()
    {
        return $this->hasMany(ProgramExpectedOutcome::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Replaces a list (areasOfFocus / expectedOutcomes) with the given texts, in order.
     * Blank rows are skipped.
     */
    public function syncListItems(string $relation, array $titles): void
    {
        $this->{$relation}()->delete();

        $position = 0;
        foreach ($titles as $title) {
            $title = trim((string) $title);
            if ($title !== '') {
                $this->{$relation}()->create(['title' => $title, 'sort_order' => $position++]);
            }
        }
    }
}
