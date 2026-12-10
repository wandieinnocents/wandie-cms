<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** The hero banner at the top of one website page (one record per page). */
class PageHero extends Model
{
    protected $table = 'page_heroes';

    protected $fillable = [
        'page', 'title', 'subtitle', 'description', 'highlight_words', 'image', 'image_settings', 'is_active',
        'button1_text', 'button1_url', 'button2_text', 'button2_url',
    ];

    protected $casts = ['is_active' => 'boolean', 'image_settings' => 'array'];

    /** Background photo adjustments: [label, min, max, default, unit]. The defaults match the original look. */
    public const IMAGE_ADJUSTMENTS = [
        'shade' => ['Dark shade', 0, 95, 72, '%'],
        'brightness' => ['Brightness', 40, 160, 100, '%'],
        'contrast' => ['Contrast', 50, 150, 100, '%'],
        'saturation' => ['Colour (saturation)', 0, 200, 100, '%'],
        'blur' => ['Blur', 0, 10, 0, 'px'],
        'zoom' => ['Zoom', 100, 200, 100, '%'],
        'focus_x' => ['Focus left ↔ right', 0, 100, 50, '%'],
        'focus_y' => ['Focus top ↕ bottom', 0, 100, 50, '%'],
    ];

    /** Saved adjustments merged over the defaults and kept within range. */
    public function imageSettings(): array
    {
        $saved = (array) ($this->image_settings ?? []);
        $settings = [];
        foreach (self::IMAGE_ADJUSTMENTS as $key => [, $min, $max, $default]) {
            $value = is_numeric($saved[$key] ?? null) ? (int) $saved[$key] : $default;
            $settings[$key] = max($min, min($max, $value));
        }

        return $settings;
    }

    /** CSS custom properties read by .hero-photo in style.css. */
    public function imageStyle(): string
    {
        $s = $this->imageSettings();
        $shade = $s['shade'] / 100;

        return sprintf(
            '--hp-shade-a:%.3F;--hp-shade-b:%.3F;--hp-shade-c:%.3F;--hp-bright:%.2F;--hp-contrast:%.2F;--hp-sat:%.2F;--hp-blur:%dpx;--hp-zoom:%.2F;--hp-x:%d%%;--hp-y:%d%%',
            $shade, $shade * 0.694, $shade * 0.306,
            $s['brightness'] / 100, $s['contrast'] / 100, $s['saturation'] / 100,
            $s['blur'], $s['zoom'] / 100, $s['focus_x'], $s['focus_y']
        );
    }

    /** Website pages with a hero: the same pages Call To Action covers, without deactivated modules. */
    public static function pages(): array
    {
        return CallToAction::activePages();
    }

    public function getPageLabelAttribute(): string
    {
        return self::pages()[$this->page] ?? ucfirst(str_replace('_', ' ', $this->page));
    }

    /** The active hero for a page, if one is set. */
    public static function forPage(string $page): ?self
    {
        try {
            return static::query()->where('page', $page)->where('is_active', true)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
