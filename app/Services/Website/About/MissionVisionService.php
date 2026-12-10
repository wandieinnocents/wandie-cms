<?php

namespace App\Services\Website\About;

use App\Services\Website\Configuration\WebsiteSettingsService;
use Illuminate\Support\Fluent;

/**
 * Mission, vision and purpose statement (Organization > Mission & Vision).
 * They are saved together as the 'mission_vision' settings group.
 */
class MissionVisionService
{
    public function __construct(private WebsiteSettingsService $settings) {}

    /**
     * Everything on the Mission & Vision screen: mission, vision, purpose_statement,
     * plus each one's _icon and _image. Read as $mv->vision or $mv['vision'].
     */
    public function get(): Fluent
    {
        return new Fluent($this->settings->group('mission_vision'));
    }

    public function mission(): ?string
    {
        return $this->get()->mission;
    }

    public function vision(): ?string
    {
        return $this->get()->vision;
    }

    public function purposeStatement(): ?string
    {
        return $this->get()->purpose_statement;
    }
}
