<?php

namespace App\Services\Website;

/**
 * Content of the About Us page, gathered from the services that own it.
 */
class AboutService
{
    public function __construct(
        private MissionVisionService $missionVision,
        private GoalService $goals,
        private CoreValueService $coreValues,
    ) {
    }

    public function pageData(): array
    {
        return [
            'missionVision' => $this->missionVision->get(),
            'goal' => $this->goals->latest(),
            'coreValues' => $this->coreValues->active(),
        ];
    }
}
