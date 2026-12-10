<?php

namespace App\Services\Website\Testimonials;

use App\Http\Requests\Cms\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\Website\Content\ContentService;

/** Testimonials. */
class TestimonialService extends ContentService
{
    protected string $key = 'testimonials';

    protected string $model = Testimonial::class;

    protected string $module = 'testimonials';

    protected array $filters = ['featured' => 'is_featured'];

    protected array $search = ['author_name', 'organization', 'quote'];

    protected ?string $request = TestimonialRequest::class;

    protected array $uploads = ['photo'];

    protected string $folder = 'testimonials';

    protected array $booleans = ['is_featured', 'is_active'];
}
