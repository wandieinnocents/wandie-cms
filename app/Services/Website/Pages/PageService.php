<?php

namespace App\Services\Website\Pages;

use App\Models\CallToAction;
use App\Models\PageHero;
use App\Services\Website\Site\FrontendContent;

/** Website pages and their page-level content: hero section and calls to action. */
class PageService
{
    public function __construct(private FrontendContent $content) {}

    /** Pages that are switched on: [['page' => key, 'label' => name], ...]. */
    public function all(): array
    {
        return collect(CallToAction::activePages())
            ->map(fn ($label, $key) => ['page' => $key, 'label' => $label])
            ->values()
            ->all();
    }

    public function exists(string $page): bool
    {
        return array_key_exists($page, CallToAction::activePages());
    }

    /**
     * One page: its label, hero section (null when none) and calls to action.
     * Button links are resolved to full URLs.
     */
    public function find(string $page): ?array
    {
        if (! $this->exists($page)) {
            return null;
        }

        $hero = $this->content->on('page_heroes') ? PageHero::forPage($page) : null;
        $ctas = $this->content->on('call_to_actions')
            ? CallToAction::query()->shownOn($page)->get()
            : collect();

        return [
            'page' => $page,
            'label' => CallToAction::activePages()[$page],
            'hero' => $hero,
            'hero_extra' => $hero ? [
                'image_settings' => $hero->imageSettings(),
                'button1_url' => CallToAction::href($hero->button1_url),
                'button2_url' => CallToAction::href($hero->button2_url),
            ] : null,
            'call_to_actions' => $ctas->map(fn (CallToAction $cta) => [
                'record' => $cta,
                'extra' => [
                    'button1_url' => CallToAction::href($cta->button1_url),
                    'button2_url' => CallToAction::href($cta->button2_url),
                ],
            ])->all(),
        ];
    }
}
