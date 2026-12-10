<?php

namespace App\Services\Website\About;

use App\Services\Website\Site\FrontendContent;

/**
 * Content of the About Us page, gathered from the services that own it.
 */
class AboutPageService
{
    public function __construct(
        private MissionVisionService $missionVision,
        private GoalService $goals,
        private CoreValueService $coreValues,
        private FrontendContent $content,
    ) {}

    public function pageData(): array
    {
        return [
            'missionVision' => $this->missionVision->get(),
            'goal' => $this->goals->latest(),
            'coreValues' => $this->coreValues->active(),
        ];
    }

    /** The About Us page for front-ends (GET /api/v1/about). */
    public function summary(): array
    {
        return [
            'background' => $this->content->background() ?: null,
            'mission_vision' => $this->content->missionVision()->all(),
            'goal' => $this->content->on('goals') ? $this->goals->latest() : null,
            'core_values' => $this->content->on('core_values') ? $this->coreValues->active()->all() : [],
        ];
    }
}
