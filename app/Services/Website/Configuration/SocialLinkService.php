<?php

namespace App\Services\Website\Configuration;

use App\Http\Requests\Cms\SocialLinkRequest;
use App\Models\SocialLink;
use App\Services\Website\Content\ContentService;

/** Social media links. */
class SocialLinkService extends ContentService
{
    protected string $key = 'social-links';

    protected string $model = SocialLink::class;

    protected string $module = 'social_links';

    protected array $search = ['platform'];

    protected ?string $request = SocialLinkRequest::class;

    protected string $folder = 'social_links';
}
